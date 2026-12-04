<?php

declare(strict_types=1);

use Ardson\Auth;
use Ardson\Backups;
use Ardson\Cipher;
use Ardson\Clock;
use Ardson\Db;
use Ardson\FormRules;
use Ardson\Logger;
use Ardson\Media;
use Ardson\RateLimiter;
use Ardson\Response;
use Ardson\Settings;
use Ardson\Storage;
use Ardson\Store;
use Ardson\Validator;

/** @var \Ardson\Router $router */
return static function ($router): void {
    $auth = ['auth' => true];

    $permissions = [
        ['key' => 'jobs.manage', 'label' => 'Manage vacancies'],
        ['key' => 'seafarers.view', 'label' => 'View seafarers'],
        ['key' => 'seafarers.manage', 'label' => 'Manage seafarers'],
        ['key' => 'requests.view', 'label' => 'View crew requests'],
        ['key' => 'requests.manage', 'label' => 'Manage crew requests'],
        ['key' => 'contacts.view', 'label' => 'View messages'],
        ['key' => 'contacts.manage', 'label' => 'Manage messages'],
        ['key' => 'newsletter.manage', 'label' => 'Manage newsletter'],
        ['key' => 'insights.manage', 'label' => 'Manage articles'],
        ['key' => 'settings.manage', 'label' => 'Edit website settings'],
        ['key' => 'users.manage', 'label' => 'Manage users & roles'],
        ['key' => 'backup.manage', 'label' => 'Create and restore backups'],
        ['key' => 'logs.view', 'label' => 'View activity and error logs'],
    ];

    /* ---------------------------------------------------------------- */
    /* Session                                                           */
    /* ---------------------------------------------------------------- */

    $router->post('/v1/admin/login', static function ($params, $request): void {
        $window = 900;
        $ip = $request->ip();
        $body = $request->body();
        $email = strtolower(trim((string) ($body['user'] ?? '')));
        $accountKey = $email !== '' ? hash('sha256', $email) : 'unknown';

        // Atomic counters for both IP and account, consumed before authentication.
        if (!RateLimiter::hit('admin-login', $ip, 8, $window)
            || !RateLimiter::hit('admin-login-account', $accountKey, 5, $window)
        ) {
            Logger::record('warning', 'Sign-in rate limited', $email, 'IP ' . $ip);
            Response::fail('Too many sign-in attempts. Try again in 15 minutes.', 429);
        }

        $rules = [
            'user' => ['label' => 'Email address', 'required' => true, 'maxLength' => 200],
            'password' => ['label' => 'Password', 'required' => true, 'maxLength' => 200],
        ];
        $errors = Validator::validate($rules, $body);
        if ($errors !== []) {
            Logger::record('warning', 'Failed sign-in validation', $email, 'IP ' . $ip);
            Response::fail($errors[0], 422, ['errors' => $errors]);
        }

        $token = Auth::login(
            \Ardson\App::config(),
            (string) ($body['user'] ?? ''),
            (string) ($body['password'] ?? '')
        );
        if ($token === null) {
            $agent = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 200);
            Logger::record('warning', 'Failed sign-in', $email, 'IP ' . $ip . ($agent !== '' ? ' · ' . $agent : ''));
            Response::fail('Invalid email or password.', 401);
        }

        RateLimiter::clear('admin-login', $ip);
        RateLimiter::clear('admin-login-account', $accountKey);
        Logger::record('info', 'Signed in', $email, 'Session token issued');

        Response::ok([
            'message' => 'Signed in. Welcome back.',
            'data' => [
                'token' => $token,
                'user' => Auth::user(),
                'profile' => Auth::userRecord(),
                'expiresIn' => '12h',
            ],
        ]);
    });

    $router->post('/v1/admin/password/reset', static function ($params, $request): void {
        $body = $request->body();
        $token = trim((string) ($body['token'] ?? ''));
        $password = (string) ($body['password'] ?? '');
        $confirm = (string) ($body['confirm_password'] ?? '');
        if ($token === '' || $password === '' || $password !== $confirm) {
            Response::fail('Enter the reset token and matching passwords.', 422);
        }
        $problem = Auth::passwordProblem($password);
        if ($problem !== null) {
            Response::fail($problem, 422);
        }

        $reset = Store::consumePasswordReset($token);
        if ($reset === null) {
            Response::fail('That reset link is invalid or has expired.', 422);
        }
        $user = Store::getUser((string) $reset['user_id']);
        if ($user === null) {
            Response::fail('The account no longer exists.', 422);
        }

        Store::updateUserPassword((string) $user['id'], Auth::hashPassword($password));
        Store::updateUser((string) $user['id'], ['status' => 'active']);
        Auth::revokeUserSessions((string) $user['id'], (string) $user['email']);
        Logger::record('warning', 'Password reset completed', (string) $user['email'], 'one-time token consumed');
        Response::ok(['message' => 'Password set. You can sign in now.']);
    }, ['limit' => ['max' => 10, 'window' => 3600, 'bucket' => 'admin-password-reset']]);

    $router->post('/v1/admin/users/{id}/reset-link', static function (array $params): void {
        $user = Store::getUser($params['id']);
        if ($user === null) {
            Response::fail('User not found.', 404);
        }
        $token = Store::createPasswordReset((string) $user['id'], (string) $user['email']);
        Logger::record('warning', 'Created password reset link', (string) $user['email'], 'expires in 60 minutes');
        Response::ok([
            'message' => 'One-time reset link created. Deliver it securely; it expires in 60 minutes.',
            'data' => [
                'token' => $token,
                'path' => '/admin/reset?token=' . rawurlencode($token),
                'expires_in' => 3600,
            ],
        ], 201);
    }, $auth);

    $router->post('/v1/admin/logout', static function (): void {
        Auth::logout();
        Response::ok(['message' => 'Signed out.']);
    }, $auth);

    $router->get('/v1/admin/profile', static function (): void {
        $profile = Auth::userRecord();
        if ($profile === null) {
            Response::fail('Profile not found.', 404);
        }
        Response::ok(['data' => $profile]);
    }, $auth);

    $router->patch('/v1/admin/profile', static function ($params, $request): void {
        $body = $request->body();
        $profile = Auth::userRecord();
        if ($profile === null) {
            Response::fail('Profile not found.', 404);
        }
        $raw = Store::getUserAuthByEmail((string) $profile['email']);
        if ($raw === null) {
            Response::fail('Profile not found.', 404);
        }

        $name = array_key_exists('name', $body) ? trim((string) $body['name']) : null;
        $email = array_key_exists('email', $body) ? strtolower(trim((string) $body['email'])) : null;
        $currentPassword = array_key_exists('current_password', $body) ? (string) $body['current_password'] : '';
        $newPassword = array_key_exists('new_password', $body) ? (string) $body['new_password'] : '';
        $confirmPassword = array_key_exists('confirm_password', $body) ? (string) $body['confirm_password'] : null;

        if ($name !== null && ($name === '' || strlen($name) < 2 || strlen($name) > 120)) {
            Response::fail('Enter a name between 2 and 120 characters.', 422);
        }
        if ($email !== null && !preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) {
            Response::fail('Enter a valid email address.', 422);
        }
        if ($email !== null && $email !== strtolower((string) $profile['email'])) {
            $other = Store::getUserByEmail($email);
            if ($other !== null && $other['id'] !== $profile['id']) {
                Response::fail('Another user already uses that email.', 409);
            }
        }

        $passwordChanged = false;
        if ($newPassword !== '' || $confirmPassword !== null) {
            $problem = Auth::passwordProblem($newPassword);
            if ($problem !== null) {
                Response::fail($problem, 422);
            }
            if ($confirmPassword !== null && $newPassword !== $confirmPassword) {
                Response::fail('The new password confirmation does not match.', 422);
            }
            if ($currentPassword === '' || !Auth::verifyPasswordForUser($raw, $currentPassword, \Ardson\App::config())) {
                Response::fail('Current password is incorrect.', 422);
            }
            $passwordChanged = true;
        }

        if ($name !== null || $email !== null) {
            $patch = [];
            if ($name !== null) $patch['name'] = $name;
            if ($email !== null) $patch['email'] = $email;
            $updated = Store::updateUser((string) $profile['id'], $patch);
            if ($updated === null) {
                Response::fail('Profile not found.', 404);
            }
            if ($email !== null && $email !== strtolower((string) $profile['email'])) {
                Auth::updateSessionEmail((string) $profile['id'], (string) $profile['email'], $email);
            }
        }

        if ($passwordChanged) {
            Store::updateUserPassword((string) $profile['id'], Auth::hashPassword($newPassword));
            Auth::revokeOtherSessions((string) $profile['id'], $email ?? (string) $profile['email']);
        }

        Logger::record(
            'info',
            $passwordChanged ? 'Changed password' : 'Updated profile',
            (string) $profile['email'],
            implode(', ', array_keys($body))
        );

        Response::ok([
            'message' => $passwordChanged ? 'Profile and password updated.' : 'Profile updated.',
            'data' => Auth::userRecord(),
        ]);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Dashboard                                                         */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/admin/stats', static function (): void {
        $stats = [
            'openJobs' => (int) Db::value("SELECT COUNT(*) FROM `jobs` WHERE `status` = 'open'"),
            'totalJobs' => (int) Db::value('SELECT COUNT(*) FROM `jobs`'),
            'seafarers' => (int) Db::value('SELECT COUNT(*) FROM `seafarers`'),
            'crewRequests' => (int) Db::value('SELECT COUNT(*) FROM `crew_requests`'),
            'openRequests' => (int) Db::value("SELECT COUNT(*) FROM `crew_requests` WHERE `status` NOT IN ('fulfilled','closed')"),
            'unreadContacts' => (int) Db::value("SELECT COUNT(*) FROM `contacts` WHERE `status` = 'unread'"),
            'subscribers' => (int) Db::value('SELECT COUNT(*) FROM `subscribers`'),
            'users' => (int) Db::value('SELECT COUNT(*) FROM `admin_users`'),
            'errors' => (int) Db::value("SELECT COUNT(*) FROM `logs` WHERE `level` = 'error'"),
            'insights' => (int) Db::value("SELECT COUNT(*) FROM `insights` WHERE `status` = 'published'"),
            'newSeafarers' => (int) Db::value("SELECT COUNT(*) FROM `seafarers` WHERE `status` = 'new'"),
            'newRequests' => (int) Db::value("SELECT COUNT(*) FROM `crew_requests` WHERE `status` IN ('new','emergency')"),
            'pendingJobs' => (int) Db::value("SELECT COUNT(*) FROM `jobs` WHERE `status` = 'pending'"),
        ];

        $recentSeafarers = [];
        foreach (Store::listSeafarersNewest(5) as $record) {
            $recentSeafarers[] = [
                'reference' => $record['reference'],
                'name' => $record['name'],
                'rank' => $record['applied_rank'],
                'created_at' => $record['created_at'],
            ];
        }

        $recentRequests = [];
        foreach (Store::listCrewRequestsNewest(5) as $record) {
            $recentRequests[] = [
                'reference' => $record['reference'],
                'company' => $record['company_name'],
                'vessel' => $record['vessel_type'],
                'status' => $record['status'],
                'created_at' => $record['created_at'],
            ];
        }

        $recentJobs = [];
        foreach (Store::listAllJobsNewest(5) as $job) {
            $recentJobs[] = [
                'id' => $job['id'],
                'title' => $job['title'],
                'principal' => $job['principal'],
                'status' => $job['status'],
            ];
        }

        $newSeafarerItems = [];
        foreach (Db::all(
            "SELECT `id`, `reference`, `name`, `applied_rank`, `created_at`
             FROM `seafarers` WHERE `status` = 'new'
             ORDER BY `created_at` DESC, `sort_order` DESC LIMIT 5"
        ) as $row) {
            $newSeafarerItems[] = [
                'id' => (string) $row['id'],
                'reference' => (string) $row['reference'],
                'name' => (string) $row['name'],
                'rank' => (string) $row['applied_rank'],
                'created_at' => (string) $row['created_at'],
            ];
        }

        $newRequestItems = [];
        foreach (Db::all(
            "SELECT `id`, `reference`, `company_name`, `vessel_type`, `status`, `created_at`
             FROM `crew_requests` WHERE `status` IN ('new','emergency')
             ORDER BY `created_at` DESC, `sort_order` DESC LIMIT 5"
        ) as $row) {
            $newRequestItems[] = [
                'id' => (string) $row['id'],
                'reference' => (string) $row['reference'],
                'company' => (string) $row['company_name'],
                'vessel' => (string) $row['vessel_type'],
                'status' => (string) $row['status'],
                'created_at' => (string) $row['created_at'],
            ];
        }

        $userId = (string) (Auth::userId() ?? '');
        $unseenSeafarers = (int) Db::value(
            "SELECT COUNT(*) FROM `seafarers` WHERE `status` = 'new' AND (`id` NOT IN ("
            . "SELECT `item_id` FROM `notification_seen` WHERE `user_id` = ? AND `item_type` = 'seafarer'))",
            [$userId]
        );
        $unseenRequests = (int) Db::value(
            "SELECT COUNT(*) FROM `crew_requests` WHERE `status` IN ('new','emergency') AND (`id` NOT IN ("
            . "SELECT `item_id` FROM `notification_seen` WHERE `user_id` = ? AND `item_type` = 'request'))",
            [$userId]
        );

        Response::ok(['data' => [
            'stats' => $stats,
            'recentSeafarers' => $recentSeafarers,
            'recentRequests' => $recentRequests,
            'recentJobs' => $recentJobs,
            'newSeafarerItems' => $newSeafarerItems,
            'newRequestItems' => $newRequestItems,
            'unseenSeafarers' => $unseenSeafarers,
            'unseenRequests' => $unseenRequests,
        ]]);
    }, $auth);

    $router->post('/v1/admin/notifications/seen', static function ($params, $request): void {
        $userId = (string) (Auth::userId() ?? '');
        if ($userId === '') {
            Response::fail('Authentication required.', 401);
        }
        $body = $request->body();
        $groups = [
            'seafarer' => array_values(array_filter((array) ($body['seafarers'] ?? []), 'is_string')),
            'request' => array_values(array_filter((array) ($body['requests'] ?? []), 'is_string')),
        ];
        foreach ($groups as $type => $ids) {
            foreach (array_slice($ids, 0, 200) as $id) {
                $exists = (int) Db::value(
                    'SELECT COUNT(*) FROM `notification_seen` WHERE `user_id` = ? AND `item_type` = ? AND `item_id` = ?',
                    [$userId, $type, $id]
                );
                if ($exists === 0) {
                    Db::insert('notification_seen', [
                        'user_id' => $userId,
                        'item_type' => $type,
                        'item_id' => $id,
                        'seen_at' => \Ardson\Clock::isoNow(),
                    ]);
                }
            }
        }
        Response::ok(['message' => 'Notifications marked as seen.']);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Jobs                                                              */
    /* ---------------------------------------------------------------- */

    $jobRules = [
        'title' => ['label' => 'Position title', 'required' => true, 'minLength' => 3, 'maxLength' => 120],
        'category' => ['label' => 'Department', 'required' => true, 'enum' => ['deck', 'engine', 'hotel']],
        'vessel_type' => [
            'label' => 'Vessel type',
            'required' => true,
            'enum' => [
                'Container Vessel', 'Bulk Carrier', 'General Cargo',
                'Oil / Product Tanker', 'Chemical Tanker', 'LNG / LPG Carrier',
                'Offshore Vessel', 'Tugboat', 'Supply Vessel (PSV / AHTS)',
                'Passenger / Cruise Ship', 'Ferry / Ro-Ro', 'Yacht',
                'Fishing Vessel', 'Other Vessel',
                'Container', 'Tanker', 'Bulk', 'LNG', 'Offshore', 'Cruise',
            ],
        ],
        'principal' => ['label' => 'Principal', 'required' => true, 'minLength' => 3, 'maxLength' => 140],
        'vessel_name' => ['label' => 'Vessel name', 'maxLength' => 80],
        'flag_state' => ['label' => 'Flag state', 'maxLength' => 60],
        'joining_date' => ['label' => 'Joining date', 'type' => 'date'],
        'contract_duration' => ['label' => 'Contract duration', 'maxLength' => 60],
        'salary_min' => ['label' => 'Minimum salary', 'type' => 'number', 'min' => 0],
        'salary_max' => ['label' => 'Maximum salary', 'type' => 'number', 'min' => 0],
        'salary_currency' => ['label' => 'Salary currency', 'maxLength' => 8],
        'image' => ['label' => 'Vacancy photo', 'maxLength' => 255],
        'status' => ['label' => 'Status', 'enum' => ['open', 'closed', 'filled', 'pending']],
    ];

    $jobPatchRules = array_map(static function (array $rule): array {
        unset($rule['required']);
        return $rule;
    }, $jobRules);

    $router->get('/v1/admin/jobs', static function ($params, $request): void {
        $jobs = Store::listAllJobsNewest();
        $status = strtolower((string) $request->query('status', ''));
        $category = strtolower((string) $request->query('category', ''));
        if (in_array($status, ['open', 'closed', 'filled', 'pending'], true)) {
            $jobs = array_values(array_filter($jobs, static fn(array $job): bool => $job['status'] === $status));
        }
        if (in_array($category, ['deck', 'engine', 'hotel'], true)) {
            $jobs = array_values(array_filter($jobs, static fn(array $job): bool => $job['category'] === $category));
        }
        $page = \Ardson\Paginate::rows($jobs, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    $router->get('/v1/admin/jobs/{id}', static function (array $params): void {
        $job = Store::getJob($params['id']);
        if ($job === null) {
            Response::fail('Vacancy not found.', 404);
        }
        Response::ok(['data' => $job]);
    }, $auth);

    $router->post('/v1/admin/jobs', static function ($params, $request) use ($jobRules): void {
        $body = $request->body();
        Validator::check($jobRules, $body);
        $job = Store::createJob($body);
        Logger::record('info', 'Created vacancy', (string) $job['id'], (string) $job['title']);
        Response::ok([
            'message' => 'Vacancy "' . $job['title'] . '" published.',
            'data' => $job,
        ], 201);
    }, $auth);

    $router->patch('/v1/admin/jobs/{id}', static function (array $params, $request) use ($jobPatchRules): void {
        $body = $request->body();
        $before = Store::getJob($params['id']);
        if ($before === null) {
            Response::fail('Vacancy not found.', 404);
        }
        Validator::check($jobPatchRules, $body);
        if (($body['status'] ?? '') === 'open' && $before['status'] === 'pending') {
            $body['posted_at'] = Clock::isoNow();
        }
        $job = Store::updateJob($params['id'], $body);
        if ($job === null) {
            Response::fail('Vacancy not found.', 404);
        }
        Logger::change('Updated vacancy', (string) $job['id'], $before, $job);
        Response::ok(['message' => 'Vacancy updated.', 'data' => $job]);
    }, $auth);

    $router->delete('/v1/admin/jobs/{id}', static function (array $params): void {
        $before = Store::getJob($params['id']);
        if ($before === null || !Store::deleteJob($params['id'])) {
            Response::fail('Vacancy not found.', 404);
        }
        Logger::record('warning', 'Deleted vacancy', (string) $before['id'], (string) $before['title']);
        Response::ok(['message' => 'Vacancy removed.']);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Insights                                                          */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/admin/insights', static function ($params, $request): void {
        $status = strtolower((string) $request->query('status', ''));
        $opts = [];
        if (in_array($status, ['published', 'draft'], true)) {
            $opts['status'] = $status;
        }
        $articles = Store::listInsights($opts);
        $page = \Ardson\Paginate::rows($articles, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    $router->get('/v1/admin/insights/{id}', static function (array $params): void {
        $article = Store::getInsight($params['id']);
        if ($article === null) {
            Response::fail('Article not found.', 404);
        }
        Response::ok(['data' => $article]);
    }, $auth);

    $router->post('/v1/admin/insights', static function ($params, $request): void {
        $body = $request->body();
        if (!isset($body['title']) || trim((string) $body['title']) === '') {
            Response::fail('Title is required.', 400);
        }
        if (strlen((string) $body['title']) > 200) {
            Response::fail('Title must be at most 200 characters.', 422);
        }
        if (array_key_exists('status', $body) && !in_array((string) $body['status'], ['draft', 'published'], true)) {
            Response::fail('Status must be draft or published.', 422);
        }
        if (array_key_exists('slug', $body) && Store::slugify((string) $body['slug']) === '') {
            Response::fail('Enter a valid slug.', 422);
        }
        $article = Store::createInsight($body);
        if ($article === null) {
            Response::fail('An article with that slug already exists.', 409);
        }
        Logger::record('info', 'Created article', (string) $article['slug'], (string) $article['title']);
        Response::ok([
            'message' => 'Article "' . $article['title'] . '" created.',
            'data' => $article,
        ], 201);
    }, $auth);

    $router->patch('/v1/admin/insights/{id}', static function (array $params, $request): void {
        $body = $request->body();
        $before = Store::getInsight($params['id']);
        if ($before === null) {
            Response::fail('Article not found.', 404);
        }
        if (array_key_exists('status', $body) && !in_array((string) $body['status'], ['draft', 'published'], true)) {
            Response::fail('Status must be draft or published.', 422);
        }
        if (array_key_exists('title', $body) && (trim((string) $body['title']) === '' || strlen((string) $body['title']) > 200)) {
            Response::fail('Enter a title between 1 and 200 characters.', 422);
        }
        try {
            $article = Store::updateInsight($params['id'], $body);
        } catch (\DomainException $e) {
            $message = $e->getMessage() === 'slug-empty'
                ? 'Enter a slug for this article.'
                : 'Another article already uses that slug.';
            Response::fail($message, $e->getMessage() === 'slug-empty' ? 422 : 409);
        }
        if ($article === null) {
            Response::fail('Article not found.', 404);
        }
        Logger::change('Updated article', (string) $article['slug'], $before, $article);
        Response::ok(['message' => 'Article updated.', 'data' => $article]);
    }, $auth);

    $router->delete('/v1/admin/insights/{id}', static function (array $params): void {
        $article = Store::getInsight($params['id']);
        if ($article === null) {
            Response::fail('Article not found.', 404);
        }
        Store::deleteInsight($params['id']);
        Logger::record('warning', 'Deleted article', (string) $article['slug'], (string) $article['title']);
        Response::ok(['message' => 'Article removed.']);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Seafarers                                                         */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/admin/seafarers', static function ($params, $request): void {
        $records = Store::listSeafarersNewest();
        $rank = strtolower((string) $request->query('rank', ''));
        if ($rank !== '') {
            $records = array_values(array_filter(
                $records,
                static fn(array $record): bool => strpos(strtolower($record['applied_rank']), $rank) !== false
            ));
        }
        $page = \Ardson\Paginate::rows($records, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    $router->post('/v1/admin/seafarers', static function ($params, $request): void {
        $body = $request->body();
        $rules = FormRules::seafarerRegistration();
        $rules['status'] = ['label' => 'Status', 'enum' => ['new', 'screening', 'verified', 'rejected', 'proposed']];
        $rules['notes'] = ['label' => 'Notes', 'maxLength' => 2000];
        Validator::check($rules, $body);

        $record = Store::createSeafarer($body);
        $status = (string) (($body['status'] ?? '') ?: 'new');
        $notes = array_key_exists('notes', $body) && is_string($body['notes']) ? trim($body['notes']) : null;
        if ($notes === '') {
            $notes = null;
        }
        if ($status !== 'new') {
            $record = Store::updateSeafarerStatus(
                (string) $record['id'],
                $status,
                $notes,
                Auth::user() ?? 'system'
            ) ?? $record;
        } elseif ($notes !== null) {
            $record = Store::updateSeafarerNotes((string) $record['id'], $notes) ?? $record;
        }

        Logger::record('info', 'Created seafarer', (string) $record['reference'], (string) $record['name']);
        Response::ok(['message' => 'Seafarer created.', 'data' => $record], 201);
    }, $auth);

    $router->patch('/v1/admin/seafarers/{id}', static function (array $params, $request): void {
        $body = $request->body();
        $rules = [
            'status' => [
                'label' => 'Status',
                'required' => true,
                'enum' => ['new', 'screening', 'verified', 'rejected', 'proposed'],
            ],
            'notes' => ['label' => 'Notes', 'maxLength' => 2000],
        ];
        Validator::check($rules, $body);

        $before = Store::getSeafarer($params['id']);
        if ($before === null) {
            Response::fail('Seafarer not found.', 404);
        }
        $notes = array_key_exists('notes', $body) && is_string($body['notes']) ? $body['notes'] : null;
        $record = Store::updateSeafarerStatus(
            $params['id'],
            (string) $body['status'],
            $notes,
            Auth::user() ?? 'system'
        );
        if ($record === null) {
            Response::fail('Seafarer not found.', 404);
        }

        Logger::change('Seafarer status → ' . $record['status'], (string) $record['reference'], $before, $record);

        Response::ok(['message' => 'Seafarer updated.', 'data' => $record]);
    }, $auth);

    $router->get('/v1/admin/seafarers/{id}/cv', static function (array $params): void {
        $record = Store::getSeafarer($params['id']);
        if ($record === null || empty($record['cv_file'])) {
            Response::fail('CV not found.', 404);
        }

        $dir = Storage::cvDir();
        $path = Storage::safeJoin($dir, (string) $record['cv_file']);
        if ($path === null) {
            Response::fail('Invalid CV path.', 400);
        }
        if (!is_file($path)) {
            Response::fail('CV file missing on disk.', 404);
        }

        $extension = strtolower((string) pathinfo((string) $record['cv_file'], PATHINFO_EXTENSION));
        $base = preg_replace('/[^A-Za-z0-9_.-]/', '_', (string) ($record['name'] ?: $record['id'])) ?? 'CV';
        $filename = 'CV-' . $base . ($extension !== '' ? '.' . $extension : '');

        Logger::record('info', 'Downloaded CV', (string) ($record['reference'] ?: $record['id']), '');

        if (Cipher::enabled()) {
            try {
                $bytes = Cipher::decryptFile($path);
            } catch (\RuntimeException $e) {
                Response::fail('Could not decrypt the CV.', 500);
            }
            Response::raw(200, $bytes, [
                'Content-Type' => 'application/octet-stream',
                'Content-Disposition' => 'attachment; filename="' . str_replace('"', '', $filename) . '"',
            ]);
        }

        $mime = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ][$extension] ?? 'application/octet-stream';

        header('Content-Type: ' . $mime);
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $filename) . '"');
        header('Content-Length: ' . (string) filesize($path));
        header('Cache-Control: no-store');
        readfile($path);
        exit;
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Crew requests                                                     */
    /* ---------------------------------------------------------------- */

    $crewStatuses = ['new', 'emergency', 'contacted', 'shortlisting', 'proposed', 'fulfilled', 'closed'];

    $router->get('/v1/admin/crew-requests', static function ($params, $request): void {
        $records = Store::listCrewRequestsNewest();
        $page = \Ardson\Paginate::rows($records, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    $router->post('/v1/admin/crew-requests', static function ($params, $request) use ($crewStatuses): void {
        $body = $request->body();
        $rules = FormRules::crewRequest();
        $rules['status'] = [
            'label' => 'Status',
            'enum' => ['new', 'contacted', 'shortlisting', 'proposed', 'fulfilled', 'closed'],
        ];
        $rules['notes'] = ['label' => 'Notes', 'maxLength' => 2000];
        Validator::check($rules, $body);

        $record = Store::createCrewRequest($body);
        $status = (string) (($body['status'] ?? '') ?: 'new');
        $notes = array_key_exists('notes', $body) && is_string($body['notes']) ? $body['notes'] : null;
        if ($status !== 'new' || $notes !== null) {
            $record = Store::updateCrewRequest((string) $record['id'], [
                'status' => $status,
                'notes' => $notes,
            ]) ?? $record;
        }

        Logger::record('info', 'Created crew request', (string) $record['reference'], (string) $record['company_name']);
        Response::ok(['message' => 'Crew request created.', 'data' => $record], 201);
    }, $auth);

    $router->patch('/v1/admin/crew-requests/{id}', static function (array $params, $request) use ($crewStatuses): void {
        $body = $request->body();
        if (array_key_exists('status', $body) && !in_array((string) $body['status'], $crewStatuses, true)) {
            Response::fail('Unknown crew request status.', 400);
        }
        $before = Store::getCrewRequest($params['id']);
        if ($before === null) {
            Response::fail('Crew request not found.', 404);
        }
        $record = Store::updateCrewRequest($params['id'], $body);
        if ($record === null) {
            Response::fail('Crew request not found.', 404);
        }
        Logger::change('Updated crew request', (string) $record['reference'], $before, $record);
        Response::ok(['data' => $record]);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Contacts                                                          */
    /* ---------------------------------------------------------------- */

    $contactStatuses = ['unread', 'read', 'replied', 'archived'];

    $router->get('/v1/admin/contacts', static function ($params, $request): void {
        $records = Store::listContacts();
        $page = \Ardson\Paginate::rows($records, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    $router->patch('/v1/admin/contacts/{id}/read', static function (array $params): void {
        $record = Store::markContactRead($params['id']);
        if ($record === null) {
            Response::fail('Message not found.', 404);
        }
        Response::ok(['data' => $record]);
    }, $auth);

    $router->patch('/v1/admin/contacts/{id}', static function (array $params, $request) use ($contactStatuses): void {
        $body = $request->body();
        if (array_key_exists('status', $body) && !in_array((string) $body['status'], $contactStatuses, true)) {
            Response::fail('Unknown message status.', 400);
        }
        $before = Db::one('SELECT * FROM `contacts` WHERE `id` = ?', [$params['id']]);
        if ($before === null) {
            Response::fail('Message not found.', 404);
        }
        $record = Store::updateContact($params['id'], $body);
        if ($record === null) {
            Response::fail('Message not found.', 404);
        }
        Logger::change('Updated message', (string) $record['email'], $before, $record);
        Response::ok(['data' => $record]);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Newsletter                                                        */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/admin/subscribers', static function ($params, $request): void {
        $subscribers = Store::listSubscribers();
        $page = \Ardson\Paginate::rows($subscribers, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Settings                                                          */
    /* ---------------------------------------------------------------- */

    $settingsSections = ['site', 'hero', 'help', 'profile_button', 'help_button', 'pages', 'blocks'];

    $router->get('/v1/admin/settings', static function (): void {
        Response::ok(['data' => Settings::get()]);
    }, $auth);

    $router->patch('/v1/admin/settings/{section}', static function (array $params, $request) use ($settingsSections): void {
        $section = $params['section'];
        if (!in_array($section, $settingsSections, true)) {
            Response::fail('Unknown settings section.', 400);
        }
        $body = $request->body();
        $before = Settings::get();
        $settings = Settings::update($section, $body);
        if ($settings === null) {
            Response::fail('Unknown settings section.', 400);
        }

        Logger::change(
            'Updated ' . $section . ' settings',
            'website settings',
            $before[$section] ?? null,
            $settings[$section] ?? null
        );

        $message = $section === 'site'
            ? 'Website settings saved.'
            : preg_replace('/_/', ' ', $section, 1) . ' settings saved.';

        Response::ok(['message' => $message, 'data' => $settings]);
    }, $auth);

    $router->post('/v1/admin/settings/blocks/{key}/reset', static function (array $params): void {
        $settings = Settings::resetBlock($params['key']);
        Logger::record('warning', 'Reset content block', (string) $params['key'], '');
        Response::ok(['message' => 'Section restored.', 'data' => $settings]);
    }, $auth);

    $router->post('/v1/admin/settings/{section}/reset', static function (array $params) use ($settingsSections): void {
        $section = $params['section'];
        if ($section !== 'all' && !in_array($section, $settingsSections, true)) {
            Response::fail('Unknown settings section.', 400);
        }
        $settings = Settings::reset($section);
        Logger::record('warning', 'Reset settings', $section, '');
        Response::ok(['message' => 'Defaults restored.', 'data' => $settings]);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Hero slides                                                       */
    /* ---------------------------------------------------------------- */

    $slideKeys = [
        'type', 'image', 'video', 'video_fallback', 'poster', 'duration',
        'eyebrow', 'title', 'title_accent', 'lede', 'badge_title', 'badge_text',
    ];

    $router->get('/v1/admin/hero-slides', static function (): void {
        $slides = Settings::slides();
        Response::ok(['count' => count($slides), 'data' => $slides]);
    }, $auth);

    $router->post('/v1/admin/hero-slides', static function ($params, $request): void {
        $body = $request->body();
        $slides = Settings::slides();
        if (count($slides) >= 5) {
            Response::fail('The hero supports at most five slides.', 422);
        }

        $existing = [];
        foreach ($slides as $slide) {
            $existing[(string) ($slide['id'] ?? '')] = true;
        }
        do {
            $id = 'slide-' . str_pad((string) Db::nextCounter('heroSlideSeq'), 3, '0', STR_PAD_LEFT);
        } while (isset($existing[$id]));

        $type = in_array((string) ($body['type'] ?? ''), ['image', 'video', 'text'], true)
            ? (string) $body['type']
            : 'image';

        $slide = ['id' => $id, 'type' => $type];
        foreach (['image', 'video', 'video_fallback', 'poster', 'eyebrow', 'title', 'title_accent', 'lede', 'badge_title', 'badge_text'] as $key) {
            $slide[$key] = is_string($body[$key] ?? null) ? $body[$key] : '';
        }
        $slide['duration'] = is_numeric($body['duration'] ?? null) ? $body['duration'] + 0 : 7000;

        $slides[] = $slide;
        Settings::saveSlides($slides);

        Logger::record('info', 'Created hero slide', $id, (string) ($slide['title'] ?? ''));
        Response::ok(['message' => 'Slide added.', 'data' => $slide], 201);
    }, $auth);

    $router->patch('/v1/admin/hero-slides/{id}', static function (array $params, $request) use ($slideKeys): void {
        $body = $request->body();
        $slides = Settings::slides();
        $found = false;

        foreach ($slides as $index => $slide) {
            if ((string) ($slide['id'] ?? '') !== $params['id']) {
                continue;
            }
            $found = true;
            foreach ($slideKeys as $key) {
                if (!array_key_exists($key, $body)) {
                    continue;
                }
                if ($key === 'type') {
                    $slide['type'] = in_array((string) $body['type'], ['image', 'video', 'text'], true)
                        ? (string) $body['type']
                        : 'image';
                } else {
                    $slide[$key] = $body[$key];
                }
            }
            $slides[$index] = $slide;
            break;
        }

        if (!$found) {
            Response::fail('Slide not found.', 404);
        }

        Settings::saveSlides($slides);
        Logger::record('info', 'Updated hero slide', (string) $params['id'], implode(', ', array_keys($body)));
        Response::ok(['message' => 'Slide updated.', 'data' => $slides[$index]]);
    }, $auth);

    $router->delete('/v1/admin/hero-slides/{id}', static function (array $params): void {
        $slides = Settings::slides();
        $kept = array_values(array_filter(
            $slides,
            static fn(array $slide): bool => (string) ($slide['id'] ?? '') !== $params['id']
        ));
        if (count($kept) === count($slides)) {
            Response::fail('Slide not found.', 404);
        }
        Settings::saveSlides($kept);
        Logger::record('warning', 'Deleted hero slide', (string) $params['id'], '');
        Response::ok(['message' => 'Slide removed.']);
    }, $auth);

    $router->post('/v1/admin/hero-slides/reorder', static function ($params, $request): void {
        $body = $request->body();
        $order = $body['order'] ?? null;
        $slides = Settings::slides();

        if (!is_array($order)) {
            Response::fail('Order must list every slide id once.', 400);
        }

        $byId = [];
        foreach ($slides as $slide) {
            $byId[(string) ($slide['id'] ?? '')] = $slide;
        }
        $reordered = [];
        foreach ($order as $id) {
            $key = (string) $id;
            if (!isset($byId[$key])) {
                Response::fail('Order must list every slide id once.', 400);
            }
            $reordered[] = $byId[$key];
            unset($byId[$key]);
        }
        if (count($reordered) !== count($slides)) {
            Response::fail('Order must list every slide id once.', 400);
        }

        Settings::saveSlides($reordered);
        Logger::record('info', 'Reordered hero slides', '', '');
        Response::ok(['message' => 'Slide order saved.', 'data' => $reordered]);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Admin users                                                       */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/admin/users', static function ($params, $request): void {
        $users = Store::listUsers();
        $page = \Ardson\Paginate::rows($users, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    $router->post('/v1/admin/users', static function ($params, $request): void {
        $body = $request->body();
        $name = trim((string) ($body['name'] ?? ''));
        $email = strtolower(trim((string) ($body['email'] ?? '')));

        if ($name === '' || $email === '') {
            Response::fail('Name and email are required.', 400);
        }
        if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) {
            Response::fail('Enter a valid email address.', 400);
        }
        if (Store::getUserByEmail($email) !== null) {
            Response::fail('A user with that email already exists.', 409);
        }
        $role = (string) ($body['role'] ?? 'viewer');
        if (Store::getRoleBySlug($role) === null) {
            Response::fail('Unknown role.', 400);
        }

        $password = array_key_exists('password', $body) ? (string) $body['password'] : '';
        $statusInput = array_key_exists('status', $body) ? (string) $body['status'] : '';
        $statuses = ['invited', 'active', 'suspended'];
        if ($statusInput !== '' && !in_array($statusInput, $statuses, true)) {
            Response::fail('Unknown user status.', 400);
        }
        if ($password !== '') {
            $problem = Auth::passwordProblem($password);
            if ($problem !== null) {
                Response::fail($problem, 422);
            }
        }
        $status = $statusInput !== '' ? $statusInput : ($password !== '' ? 'active' : 'invited');
        if ($status === 'active' && $password === '') {
            Response::fail('Set a password before activating this user.', 422);
        }

        $user = Store::createUser([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'status' => $status,
            'password_hash' => $password !== '' ? Auth::hashPassword($password) : null,
        ]);
        Logger::record('info', 'Added user', $email, $password !== '' ? 'with password' : 'without password');
        Response::ok(['message' => 'User added.', 'data' => $user], 201);
    }, $auth);

    $router->patch('/v1/admin/users/{id}', static function (array $params, $request): void {
        $body = $request->body();
        $target = Store::getUser($params['id']);
        if ($target === null) {
            Response::fail('User not found.', 404);
        }

        if (array_key_exists('name', $body) && trim((string) $body['name']) === '') {
            Response::fail('Name cannot be empty.', 422);
        }
        $email = null;
        if (array_key_exists('email', $body)) {
            $email = strtolower(trim((string) $body['email']));
            if ($email === '' || !preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) {
                Response::fail('Enter a valid email address.', 422);
            }
            $other = Store::getUserByEmail($email);
            if ($other !== null && $other['id'] !== $params['id']) {
                Response::fail('Another user already uses that email.', 409);
            }
        }
        if (array_key_exists('role', $body) && Store::getRoleBySlug((string) $body['role']) === null) {
            Response::fail('Unknown role.', 400);
        }
        $statusInput = array_key_exists('status', $body) ? (string) $body['status'] : '';
        if ($statusInput !== '' && !in_array($statusInput, ['invited', 'active', 'suspended'], true)) {
            Response::fail('Unknown user status.', 400);
        }

        $newRole = array_key_exists('role', $body) ? (string) $body['role'] : (string) $target['role'];
        $newStatus = $statusInput !== '' ? $statusInput : (string) $target['status'];
        $losesSuperAdmin = $target['status'] === 'active'
            && $target['role'] === 'super_admin'
            && ($newStatus !== 'active' || $newRole !== 'super_admin');
        $isSelf = Auth::userId() === $params['id'];
        if ($isSelf && $newStatus !== 'active') {
            Response::fail('You cannot deactivate your own account.', 400);
        }

        $password = array_key_exists('password', $body) ? (string) $body['password'] : '';
        if ($password !== '') {
            $problem = Auth::passwordProblem($password);
            if ($problem !== null) {
                Response::fail($problem, 422);
            }
        }
        if ($statusInput === 'active' && $password === '' && empty($target['has_password'])) {
            Response::fail('Set a password before activating this user.', 422);
        }

        $patch = [];
        if (array_key_exists('name', $body)) $patch['name'] = (string) $body['name'];
        if ($email !== null) $patch['email'] = $email;
        if (array_key_exists('role', $body)) $patch['role'] = $newRole;
        if ($statusInput !== '') $patch['status'] = $statusInput;

        try {
            $user = Db::transaction(static function () use ($params, $patch, $losesSuperAdmin, $password): array {
                $updated = Store::updateUser($params['id'], $patch);
                if ($updated === null) {
                    throw new \RuntimeException('User not found.');
                }
                if ($losesSuperAdmin) {
                    $usable = (int) Db::value(
                        "SELECT COUNT(*) FROM `admin_users` WHERE `role` = 'super_admin' AND `status` = 'active'"
                        . " AND `password_hash` IS NOT NULL AND `password_hash` <> ''"
                    );
                    if ($usable === 0) {
                        throw new \RuntimeException('At least one active super admin with a password must remain.');
                    }
                }
                return $updated;
            });
        } catch (\RuntimeException $e) {
            Response::fail($e->getMessage(), 400);
        }

        if ($email !== null && $email !== strtolower((string) $target['email'])) {
            Auth::updateSessionEmail($params['id'], (string) $target['email'], $email);
        }
        if ($password !== '') {
            Store::updateUserPassword($params['id'], Auth::hashPassword($password));
        }
        if ($password !== '' || $newStatus !== 'active') {
            if ($isSelf && $password !== '') {
                Auth::revokeOtherSessions($params['id'], (string) $user['email']);
            } else {
                Auth::revokeUserSessions($params['id'], (string) $user['email']);
            }
        }

        Logger::change('Updated user', (string) $user['email'], $target, $user);
        Response::ok(['message' => 'User updated.', 'data' => $user]);
    }, $auth);

    $router->delete('/v1/admin/users/{id}', static function (array $params): void {
        $user = Store::getUser($params['id']);
        if ($user === null) {
            Response::fail('User not found.', 404);
        }
        if (Auth::userId() === $params['id']) {
            Response::fail('You cannot remove your own account.', 400);
        }
        $adminUser = (string) (\Ardson\App::cfg('admin.user', 'admin@ardsonmaritime.com'));
        if ($user['email'] === $adminUser) {
            Response::fail('The primary administrator cannot be removed.', 400);
        }
        $deleted = false;
        try {
            Db::transaction(static function () use ($params, $user, &$deleted): void {
                if (!Store::deleteUser($params['id'])) {
                    throw new \RuntimeException('User not found.');
                }
                $deleted = true;
                if ($user['status'] === 'active' && $user['role'] === 'super_admin') {
                    $usable = (int) Db::value(
                        "SELECT COUNT(*) FROM `admin_users` WHERE `role` = 'super_admin' AND `status` = 'active'"
                        . " AND `password_hash` IS NOT NULL AND `password_hash` <> ''"
                    );
                    if ($usable === 0) {
                        throw new \RuntimeException('At least one active super admin with a password must remain.');
                    }
                }
            });
        } catch (\RuntimeException $e) {
            Response::fail($e->getMessage(), 400);
        }
        if (!$deleted) {
            Response::fail('User not found.', 404);
        }
        Auth::revokeUserSessions($params['id'], (string) $user['email']);
        Logger::record('warning', 'Removed user', $user['email'], '');
        Response::ok(['message' => 'User removed.']);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Roles                                                             */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/admin/roles', static function ($params, $request) use ($permissions): void {
        $roles = Store::listRoles();
        $page = \Ardson\Paginate::rows($roles, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows'], 'permissions' => $permissions]);
    }, $auth);

    $router->post('/v1/admin/roles', static function ($params, $request): void {
        $body = $request->body();
        $name = trim((string) ($body['name'] ?? ''));
        if ($name === '') {
            Response::fail('Role name is required.', 400);
        }
        $slug = Store::roleSlug($name);
        foreach (Store::listRoles() as $role) {
            if (strcasecmp($role['name'], $name) === 0 || $role['slug'] === $slug) {
                Response::fail('A role with that name already exists.', 409);
            }
        }
        $role = Store::createRole($body);
        Logger::record('info', 'Created role', $role['name'], '');
        Response::ok(['message' => 'Role "' . $role['name'] . '" created.', 'data' => $role], 201);
    }, $auth);

    $router->patch('/v1/admin/roles/{id}', static function (array $params, $request): void {
        $existing = Store::getRole($params['id']);
        if ($existing === null) {
            Response::fail('Role not found.', 404);
        }
        if (!empty($existing['locked'])) {
            Response::fail('The Super Admin role is locked and cannot be edited.', 400);
        }
        $body = $request->body();
        if (array_key_exists('name', $body)) {
            $name = trim((string) $body['name']);
            if ($name === '') {
                Response::fail('Role name is required.', 422);
            }
            foreach (Store::listRoles() as $role) {
                if ($role['id'] !== $params['id'] && strcasecmp($role['name'], $name) === 0) {
                    Response::fail('A role with that name already exists.', 409);
                }
            }
        }
        $role = Store::updateRole($params['id'], $body);
        Logger::change('Updated role', (string) $role['name'], $existing, $role);
        Response::ok(['message' => 'Role updated.', 'data' => $role]);
    }, $auth);

    $router->delete('/v1/admin/roles/{id}', static function (array $params): void {
        $role = Store::getRole($params['id']);
        if ($role === null) {
            Response::fail('Role not found.', 404);
        }
        if (!empty($role['locked'])) {
            Response::fail('The Super Admin role cannot be deleted.', 400);
        }
        $inUse = (int) Db::value('SELECT COUNT(*) FROM `admin_users` WHERE `role` = ?', [$role['slug']]);
        if ($inUse > 0) {
            Response::fail('Reassign users on this role before deleting it.', 409);
        }
        Store::deleteRole($params['id']);
        Response::ok(['message' => 'Role removed.']);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Logs                                                              */
    /* ---------------------------------------------------------------- */

    $logLevels = ['all', 'info', 'warning', 'error'];

    $router->get('/v1/admin/logs', static function ($params, $request) use ($logLevels): void {
        $level = strtolower((string) $request->query('level', 'all'));
        if (!in_array($level, $logLevels, true)) {
            Response::fail('Unknown log level.', 400);
        }
        $sql = 'SELECT * FROM `logs` ORDER BY `seq` DESC';
        $paramsSql = [];
        if ($level !== 'all') {
            $sql = 'SELECT * FROM `logs` WHERE `level` = ? ORDER BY `seq` DESC';
            $paramsSql = [$level];
        }
        $rows = Db::all($sql, $paramsSql);
        $data = array_map(static function (array $row): array {
            return [
                'id' => (string) $row['id'],
                'level' => (string) $row['level'],
                'actor' => (string) $row['actor'],
                'action' => (string) $row['action'],
                'target' => (string) $row['target'],
                'detail' => (string) $row['detail'],
                'created_at' => (string) $row['created_at'],
            ];
        }, $rows);

        $summary = [
            'info' => (int) Db::value("SELECT COUNT(*) FROM `logs` WHERE `level` = 'info'"),
            'warning' => (int) Db::value("SELECT COUNT(*) FROM `logs` WHERE `level` = 'warning'"),
            'error' => (int) Db::value("SELECT COUNT(*) FROM `logs` WHERE `level` = 'error'"),
        ];

        $page = \Ardson\Paginate::rows($data, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows'], 'summary' => $summary]);
    }, $auth);

    $router->delete('/v1/admin/logs', static function ($params, $request) use ($logLevels): void {
        $level = strtolower((string) $request->query('level', 'all'));
        if (!in_array($level, $logLevels, true)) {
            Response::fail('Unknown log level.', 400);
        }
        if ($level === 'all') {
            $removed = Db::delete('logs', '1 = 1');
        } else {
            $removed = Db::delete('logs', '`level` = ?', [$level]);
        }
        Logger::clearFile();
        Logger::record('warning', 'Cleared logs', $level, $removed . ' entries removed');

        $noun = $removed === 1 ? 'entry' : 'entries';
        Response::ok([
            'message' => 'Cleared ' . $removed . ' log ' . $noun . '.',
            'data' => ['removed' => $removed],
        ]);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Backups                                                           */
    /* ---------------------------------------------------------------- */

    $router->get('/v1/admin/backups', static function ($params, $request): void {
        $backups = Backups::list();
        $page = \Ardson\Paginate::rows($backups, $request);
        Response::ok(['count' => count($page['rows']), 'total' => $page['total'], 'data' => $page['rows']]);
    }, $auth);

    $router->post('/v1/admin/backups', static function (): void {
        $meta = Backups::create(Auth::user() ?? 'system');
        Response::ok([
            'message' => 'Backup ' . $meta['filename'] . ' created.',
            'data' => $meta,
        ], 201);
    }, $auth);

    $router->get('/v1/admin/backups/{id}/download', static function (array $params): void {
        $payload = Backups::payload($params['id']);
        if ($payload === null) {
            Response::fail('Backup not found.', 404);
        }
        if (is_array($payload['adminUsers'] ?? null)) {
            foreach ($payload['adminUsers'] as &$backupUser) {
                unset($backupUser['password_hash']);
            }
            unset($backupUser);
        }
        $meta = Backups::meta($params['id']);
        $filename = $meta['filename'] ?? 'ardson-backup.json';
        Logger::record('warning', 'Downloaded backup', $filename, 'password hashes stripped');
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        Response::raw(200, is_string($json) ? $json : '{}', [
            'Content-Type' => 'application/json; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . str_replace('"', '', $filename) . '"',
        ]);
    }, $auth);

    $router->post('/v1/admin/backups/{id}/restore', static function (array $params, $request): void {
        $meta = Backups::meta($params['id']);
        if ($meta === null) {
            Response::fail('Backup not found.', 404);
        }

        $body = $request->body();
        $confirm = (string) ($body['confirm_filename'] ?? '');
        if ($confirm === '' || !hash_equals((string) $meta['filename'], $confirm)) {
            Response::fail('Type the backup filename exactly to confirm the restore.', 422);
        }

        $raw = Store::getUserAuthByEmail(Auth::user() ?? '');
        $password = (string) ($body['password'] ?? '');
        if ($raw === null || $password === '' || !Auth::verifyPasswordForUser($raw, $password, \Ardson\App::config())) {
            Response::fail('Re-enter your current password to restore a backup.', 422);
        }

        try {
            $meta = Backups::restore($params['id'], Auth::user() ?? 'system');
        } catch (\RuntimeException $e) {
            Response::fail($e->getMessage(), 422);
        }
        if ($meta === null) {
            Response::fail('Backup not found.', 404);
        }
        Response::ok([
            'message' => 'Backup restored. All sessions were revoked; sign in again.',
            'data' => $meta,
        ]);
    }, $auth);

    $router->delete('/v1/admin/backups/{id}', static function (array $params): void {
        if (!Backups::delete($params['id'])) {
            Response::fail('Backup not found.', 404);
        }
        Logger::record('warning', 'Deleted backup', (string) $params['id'], '');
        Response::ok(['message' => 'Backup deleted.']);
    }, $auth);

    /* ---------------------------------------------------------------- */
    /* Hero media upload                                                 */
    /* ---------------------------------------------------------------- */

    $router->post('/v1/admin/uploads/job-photo', static function ($params, $request): void {
        $file = $request->file('file');
        if ($file === null) {
            Response::fail('Choose a photo for the vacancy.', 400);
        }

        $ext = strtolower((string) pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tif', 'tiff', 'gif'];
        if (!in_array($ext, $allowed, true)) {
            Response::fail('Upload a JPG, PNG, WebP, AVIF, TIFF, or GIF image.', 400);
        }

        $max = (int) \Ardson\App::cfg('uploads.max_image_bytes', 15 * 1024 * 1024);
        if ((int) ($file['size'] ?? 0) > $max) {
            Response::fail('Upload failed: Image too large.', 400);
        }

        try {
            $media = Media::processUpload($file);
        } catch (\RuntimeException $e) {
            Logger::file('[job-photo] ' . $e->getMessage());
            Response::fail('Could not process that photo. Try a different image.', 500);
        }
        if (($media['type'] ?? '') !== 'image') {
            Response::fail('That file is not a supported image.', 400);
        }

        Logger::record(
            'info',
            'Uploaded vacancy photo',
            (string) ($media['url'] ?? ''),
            round(((int) ($media['bytes'] ?? 0)) / 1024) . ' KB'
        );

        Response::ok(['message' => 'Photo uploaded and compressed to WebP.', 'data' => $media], 201);
    }, $auth);

    $router->post('/v1/admin/uploads/hero-url', static function ($params, $request): void {
        $body = $request->body();
        $url = trim((string) ($body['url'] ?? ''));
        if ($url === '') {
            Response::fail('Paste an image URL to optimize.', 422);
        }
        try {
            $media = Media::importFromUrl($url);
        } catch (\RuntimeException $e) {
            Logger::file('[media-url] ' . $e->getMessage());
            Response::fail($e->getMessage() !== '' ? $e->getMessage() : 'Could not optimize that image.', 400);
        }
        Logger::record('info', 'Imported hero image URL', (string) ($media['url'] ?? ''), (string) $url);
        Response::ok(['message' => 'Image downloaded and compressed to WebP.', 'data' => $media], 201);
    }, $auth);

    $router->post('/v1/admin/uploads/hero', static function ($params, $request): void {
        $file = $request->file('file');
        if ($file === null) {
            Response::fail('Choose an image or video to upload.', 400);
        }

        $ext = strtolower((string) pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'tif', 'tiff', 'gif', 'mp4', 'mov', 'm4v', 'webm', 'mkv', 'avi'];
        if (!in_array($ext, $allowed, true)) {
            Response::fail('Upload a JPG, PNG, WebP, MP4, MOV, or WebM file.', 400);
        }

        $max = (int) \Ardson\App::cfg('uploads.max_media_bytes', 100 * 1024 * 1024);
        if ((int) ($file['size'] ?? 0) > $max) {
            Response::fail('Upload failed: File too large', 400);
        }

        try {
            $media = Media::processUpload($file);
        } catch (\RuntimeException $e) {
            Logger::file('[media] ' . $e->getMessage());
            Response::fail('Could not process that file. Try a different image or video.', 500);
        }

        Logger::record(
            'info',
            'Uploaded hero media',
            (string) ($media['url'] ?? ''),
            (string) ($media['type'] ?? '') . ' · ' . round(((int) ($media['bytes'] ?? 0)) / 1024) . ' KB'
        );

        Response::ok(['message' => 'Media uploaded and compressed.', 'data' => $media], 201);
    }, $auth);
};
