<?php

declare(strict_types=1);

use Ardson\Clock;
use Ardson\Db;
use Ardson\FileSignature;
use Ardson\FormRules;
use Ardson\Logger;
use Ardson\Media;
use Ardson\Notifier;
use Ardson\Response;
use Ardson\Storage;
use Ardson\Store;
use Ardson\Validator;
use Ardson\VirusScan;

/** @var \Ardson\Router $router */
return static function ($router): void {
    $publicLimit = ['max' => 20, 'window' => 600, 'bucket' => 'public-forms'];

    $router->get('/v1/health', static function (): void {
        try {
            Db::value('SELECT 1');
        } catch (\Throwable $e) {
            Response::fail('Database unavailable.', 503);
        }
        Response::ok([
            'service' => 'ardson-maritime-api',
            'database' => 'ok',
            'time' => Clock::isoNow(),
        ]);
    });

    /* ---------------------------------------------------------------- */
    /* Vacancies                                                        */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/jobs', static function ($params, $request): void {
        $category = strtolower((string) $request->query('category', ''));
        if (!in_array($category, ['deck', 'engine', 'hotel'], true)) {
            $category = '';
        }
        $jobs = Store::listJobs($category !== '' ? $category : null);
        $jobs = array_values(array_filter(
            $jobs,
            static fn(array $job): bool => (string) ($job['status'] ?? 'open') === 'open'
        ));
        Response::ok(['count' => count($jobs), 'data' => $jobs]);
    });

    $router->get('/v1/jobs/{id}', static function (array $params): void {
        $job = Store::getJob($params['id']);
        if ($job === null || (string) ($job['status'] ?? '') === 'pending') {
            Response::fail('Vacancy not found', 404);
        }
        Response::ok(['data' => $job]);
    });

    /* ---------------------------------------------------------------- */
    /* Insights                                                         */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/insights', static function ($params, $request): void {
        $tag = $request->query('tag');
        $opts = ['status' => 'published'];
        if (is_string($tag) && $tag !== '') {
            $opts['tag'] = $tag;
        }
        $articles = Store::listInsights($opts);
        Response::ok(['count' => count($articles), 'data' => $articles]);
    });

    $router->get('/v1/insights/{slug}', static function (array $params): void {
        $article = Store::getInsightBySlug($params['slug']);
        if ($article === null || $article['status'] !== 'published') {
            Response::fail('Article not found', 404);
        }
        Response::ok(['data' => $article]);
    });

    /* ---------------------------------------------------------------- */
    /* Settings                                                         */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/settings', static function (): void {
        Response::ok(['data' => \Ardson\Settings::get()], 200, [
            'Cache-Control' => 'public, max-age=60, stale-while-revalidate=300',
        ]);
    });

    /* ---------------------------------------------------------------- */
    /* Seafarer registration                                            */
    /* ---------------------------------------------------------------- */

    $router->post('/v1/seafarers/register', static function ($params, $request) use ($publicLimit): void {
        $body = $request->body();
        $file = $request->file('cv_file');

        $savedName = null;
        $savedPath = null;
        $keep = false;
        register_shutdown_function(static function () use (&$savedPath, &$keep): void {
            if (!$keep && $savedPath !== null && is_file($savedPath)) {
                @unlink($savedPath);
            }
        });

        if ($file !== null) {
            try {
                $savedName = Storage::saveUploaded(
                    $file,
                    Storage::cvDir(),
                    'cv-',
                    ['pdf', 'doc', 'docx'],
                    5 * 1024 * 1024
                );
            } catch (\RuntimeException $e) {
                Response::fail($e->getMessage(), 400);
            }

            $savedPath = Storage::cvDir() . '/' . $savedName;
            $extension = strtolower((string) pathinfo($savedName, PATHINFO_EXTENSION));
            if (!FileSignature::isExpected($savedPath, $extension)) {
                Response::fail('The uploaded file is not a valid PDF, DOC, or DOCX document.', 400);
            }
        }

        $rules = FormRules::seafarerRegistration();

        $errors = Validator::validate($rules, $body);
        if ($errors !== []) {
            Response::fail($errors[0], 422, ['errors' => $errors]);
        }
        $consent = strtolower(trim((string) ($body['consent'] ?? '')));
        if (!in_array($consent, ['yes', 'on', '1'], true)) {
            Response::fail('Consent to personal data processing is required.', 422);
        }

        $certs = [];
        $rawCerts = $body['certifications'] ?? [];
        if (is_string($rawCerts)) {
            $decoded = json_decode($rawCerts, true);
            $rawCerts = is_array($decoded) ? $decoded : [];
        }
        if (is_array($rawCerts)) {
            foreach ($rawCerts as $cert) {
                if (!is_string($cert)) {
                    continue;
                }
                $cert = trim($cert);
                if ($cert === '') {
                    continue;
                }
                $certs[] = mb_substr($cert, 0, 80, 'UTF-8');
                if (count($certs) >= 20) {
                    break;
                }
            }
        }

        if ($savedPath !== null) {
            try {
                $scan = VirusScan::scan($savedPath);
                if (($scan['scanned'] ?? false) && !($scan['clean'] ?? true)) {
                    Response::fail('The uploaded file failed the virus scan and was rejected.', 400);
                }
                \Ardson\Cipher::encryptFile($savedPath);
            } catch (\RuntimeException $e) {
                Response::fail($e->getMessage() !== '' ? $e->getMessage() : 'Virus scan failed.', 500);
            }
        }

        $jobId = trim((string) ($body['job_id'] ?? ''));
        if ($jobId !== '' && Store::getJob($jobId) === null) {
            $jobId = '';
        }

        $record = Store::createSeafarer([
            'name' => (string) ($body['name'] ?? ''),
            'email' => (string) ($body['email'] ?? ''),
            'phone' => (string) ($body['phone'] ?? ''),
            'applied_rank' => (string) ($body['applied_rank'] ?? ''),
            'vessel_experience' => (string) ($body['vessel_experience'] ?? ''),
            'certifications' => $certs,
            'cv_file' => $savedName,
            'applied_job_id' => $jobId,
            'consent_at' => \Ardson\Clock::isoNow(),
            'consent_version' => '2026-12-04',
        ]);
        $keep = true;

        Notifier::send('New seafarer registration', [
            'Name: ' . $record['name'],
            'Email: ' . $record['email'],
            'Rank: ' . $record['applied_rank'],
            'Vessel: ' . $record['vessel_experience'],
            'Certificates: ' . implode(', ', $certs),
        ]);

        Response::ok([
            'message' => 'Registration received. Our crewing team will verify your documents within 2 working days.',
            'data' => ['reference' => $record['reference']],
        ], 201);
    }, ['limit' => $publicLimit]);

    /* ---------------------------------------------------------------- */
    /* Principal vacancy submission                                     */
    /* ---------------------------------------------------------------- */

    $router->post('/v1/principals/vacancy', static function ($params, $request) use ($publicLimit): void {
        $body = $request->body();

        // Silent bot trap. Real principals never fill the hidden field.
        if (trim((string) ($body['website'] ?? '')) !== '') {
            Response::fail('Submission rejected.', 422);
        }

        Validator::check(FormRules::principalVacancy(), $body);

        $imageUrl = '';
        $photo = $request->file('photo');
        if ($photo !== null) {
            $ext = strtolower((string) pathinfo((string) ($photo['name'] ?? ''), PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tif', 'tiff', 'gif'], true)) {
                Response::fail('Photo must be a JPG, PNG, WebP, AVIF, TIFF, or GIF image.', 422);
            }
            if ((int) ($photo['size'] ?? 0) > 15 * 1024 * 1024) {
                Response::fail('Photo must be 15 MB or smaller.', 422);
            }
            try {
                $media = Media::processUpload($photo);
            } catch (\RuntimeException $e) {
                Logger::file('[principal-vacancy] ' . $e->getMessage());
                Response::fail('Could not process that photo. Try a different image.', 500);
            }
            if (($media['type'] ?? '') !== 'image') {
                Response::fail('Photo must be an image.', 422);
            }
            $imageUrl = (string) ($media['url'] ?? '');
        }

        $contactEmail = strtolower(trim((string) ($body['email'] ?? '')));
        $record = Store::createJob([
            'title' => (string) ($body['title'] ?? ''),
            'category' => (string) ($body['category'] ?? 'deck'),
            'vessel_type' => (string) ($body['vessel_type'] ?? 'Other Vessel'),
            'vessel_name' => (string) ($body['vessel_name'] ?? ''),
            'principal' => (string) ($body['company_name'] ?? ''),
            'flag_state' => (string) ($body['flag_state'] ?? ''),
            'salary_min' => $body['salary_min'] ?? null,
            'salary_max' => $body['salary_max'] ?? null,
            'contract_duration' => (string) ($body['contract_duration'] ?? ''),
            'joining_date' => (string) ($body['joining_date'] ?? ''),
            'image' => $imageUrl,
            'status' => 'pending',
            'extra' => [
                'contact_name' => trim((string) ($body['contact_name'] ?? '')),
                'contact_email' => $contactEmail,
                'contact_phone' => trim((string) ($body['phone'] ?? '')),
                'notes' => trim((string) ($body['notes'] ?? '')),
                'submission' => 'principal',
            ],
        ]);

        Notifier::send('New vacancy submitted by principal', [
            'Company: ' . $record['principal'],
            'Contact: ' . trim((string) ($body['contact_name'] ?? '')) . ' <' . $contactEmail . '>',
            'Position: ' . $record['title'],
            'Vessel: ' . $record['vessel_type'] . ($record['vessel_name'] !== '' ? ' · ' . $record['vessel_name'] : ''),
            'Joining: ' . $record['joining_date'],
            'Photo: ' . ($imageUrl !== '' ? $imageUrl : 'not supplied'),
            'Review: admin → Vacancies → Pending review',
        ]);
        Logger::record('info', 'Principal submitted vacancy', (string) $record['id'], $record['principal'] . ' · ' . $record['title']);

        Response::ok([
            'message' => 'Vacancy submitted for review. Our crewing desk will verify it before publication.',
            'data' => ['id' => $record['id']],
        ], 201);
    }, ['limit' => ['max' => 5, 'window' => 3600, 'bucket' => 'principal-vacancy']]);

    /* ---------------------------------------------------------------- */
    /* Principal crew requests                                          */
    /* ---------------------------------------------------------------- */

    $principalRules = FormRules::crewRequest();

    $router->post('/v1/principals/crew-request', static function ($params, $request) use ($principalRules): void {
        $body = $request->body();
        Validator::check($principalRules, $body);

        $record = Store::createCrewRequest($body);

        Notifier::send('New principal crew request', [
            'Company: ' . $record['company_name'],
            'Email: ' . $record['email'],
            'Vessel: ' . $record['vessel_type'],
            'Joining: ' . $record['joining_date'],
            'Ranks: ' . $record['required_ranks'],
        ]);

        Response::ok([
            'message' => 'Crew request received. Candidate proposals will be sent within 24 hours.',
            'data' => ['reference' => $record['reference']],
        ], 201);
    }, ['limit' => $publicLimit]);

    $router->post('/v1/principals/emergency', static function ($params, $request) use ($principalRules): void {
        $body = $request->body();
        Validator::check($principalRules, $body);

        $record = Store::createCrewRequest($body);
        $record = Store::markCrewEmergency($record['id'], [
            'port' => is_string($body['port'] ?? null) ? mb_substr($body['port'], 0, 120) : '',
            'reason' => is_string($body['reason'] ?? null) ? mb_substr($body['reason'], 0, 120) : '',
            'notes' => is_string($body['notes'] ?? null) ? mb_substr($body['notes'], 0, 2000) : '',
        ]) ?? $record;

        Notifier::send('EMERGENCY replacement request', [
            'Company: ' . $record['company_name'],
            'Email: ' . $record['email'],
            'Vessel: ' . $record['vessel_type'],
            'Joining: ' . $record['joining_date'],
            'Ranks: ' . $record['required_ranks'],
            'Port: ' . ($record['port'] ?? ''),
            'Reason: ' . ($record['reason'] ?? ''),
        ]);

        Response::ok([
            'message' => 'Emergency request received. Duty desk will respond within 30 minutes.',
            'data' => ['reference' => $record['reference']],
        ], 201);
    }, ['limit' => $publicLimit]);

    /* ---------------------------------------------------------------- */
    /* Contact + newsletter                                             */
    /* ---------------------------------------------------------------- */

    $router->post('/v1/contact', static function ($params, $request): void {
        $body = $request->body();
        $rules = [
            'name' => ['label' => 'Full name', 'required' => true, 'minLength' => 2, 'maxLength' => 120],
            'email' => ['label' => 'Email', 'required' => true, 'type' => 'email', 'maxLength' => 160],
            'message' => ['label' => 'Message', 'required' => true, 'minLength' => 10, 'maxLength' => 4000],
        ];
        Validator::check($rules, $body);

        $record = Store::createContact($body);

        Notifier::send('New contact message', [
            'From: ' . $record['name'] . ' <' . $record['email'] . '>',
            $record['message'],
        ]);

        Response::ok([
            'message' => 'Message sent. We will reply during working hours (Mon–Sat, 08:00–17:00 WIB).',
        ], 201);
    }, ['limit' => $publicLimit]);

    $router->post('/v1/newsletter', static function ($params, $request) use ($publicLimit): void {
        $body = $request->body();
        $rules = [
            'email' => ['label' => 'Email', 'required' => true, 'type' => 'email', 'maxLength' => 160],
        ];
        Validator::check($rules, $body);

        Store::createSubscriber((string) ($body['email'] ?? ''));

        Response::ok([
            'message' => 'Subscribed. New vacancy alerts will arrive in your inbox.',
        ], 201);
    }, ['limit' => $publicLimit]);
};
