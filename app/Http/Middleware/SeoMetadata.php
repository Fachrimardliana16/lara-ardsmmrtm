<?php

namespace App\Http\Middleware;

use Closure;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Http\Request;
use PDO;
use Symfony\Component\HttpFoundation\Response;

/**
 * Server-renders SEO metadata and JSON-LD for the two client-rendered detail
 * shells (/job and /insight). The browser JS still replaces the visible body,
 * but crawlers and social parsers get real metadata without executing JS.
 */
class SeoMetadata
{
    private const BASE = 'https://www.ardsonmaritime.com';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $path = trim($request->path(), '/');
        if (!in_array($path, ['', 'index.html', 'job', 'job.html', 'insight', 'insight.html'], true)) {
            return $response;
        }
        $contentType = (string) $response->headers->get('Content-Type');
        if (!str_contains($contentType, 'text/html')) {
            return $response;
        }
        $db = storage_path('api/ardson.sqlite');
        if (!is_file($db)) {
            return $response;
        }

        try {
            $pdo = new PDO('sqlite:' . $db, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (\Throwable $e) {
            return $response;
        }

        $html = (string) $response->getContent();
        if ($path === '' || $path === 'index.html') {
            try {
                $row = $pdo->query('SELECT data FROM settings LIMIT 1')->fetch();
            } catch (\Throwable $e) {
                return $response;
            }
            $settings = is_array($row) ? json_decode((string) $row['data'], true) : null;
            $items = is_array($settings) ? ($settings['blocks']['faq']['items'] ?? null) : null;
            $questions = [];
            foreach (is_array($items) ? $items : [] as $item) {
                $question = trim((string) ($item['title'] ?? ''));
                $answer = trim((string) ($item['text'] ?? ''));
                if ($question !== '' && $answer !== '') {
                    $questions[] = [
                        '@type' => 'Question',
                        'name' => $question,
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
                    ];
                }
            }
            if ($questions !== []) {
                $html = $this->schema($html, 'faq-page-schema', [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $questions,
                ]);
                $response->setContent($html);
            }
            return $response;
        }

        if (str_starts_with($path, 'job')) {
            $id = trim((string) $request->query('id', ''));
            $row = null;
            if ($id !== '') {
                try {
                    $stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ? LIMIT 1');
                    $stmt->execute([$id]);
                    $row = $stmt->fetch() ?: null;
                } catch (\Throwable $e) {
                    return $response;
                }
            }
            if ($row === null || (string) ($row['status'] ?? '') === 'pending') {
                $response->setStatusCode(404);
                $html = $this->title($html, 'Vacancy not found — Ardson Maritime');
                $html = $this->meta($html, 'name', 'description', 'The requested maritime vacancy could not be found.');
                $html = $this->meta($html, 'name', 'robots', 'noindex, follow');
                $response->setContent($html);
                return $response;
            }

            $title = (string) ($row['title'] ?? 'Maritime vacancy') . ' — Ardson Maritime Career Center';
            $principal = rtrim(trim((string) ($row['principal'] ?? '')), '.');
            $details = array_filter([
                trim((string) ($row['vessel_type'] ?? '')),
                trim((string) ($row['flag_state'] ?? '')) !== '' ? trim((string) $row['flag_state']) . ' flag' : '',
                trim((string) ($row['contract_duration'] ?? '')) !== '' ? trim((string) $row['contract_duration']) . ' contract' : '',
            ]);
            $description = 'Apply as ' . (string) ($row['title'] ?? 'a seafarer')
                . ($principal !== '' ? ' with ' . $principal : '')
                . ($details !== [] ? '. ' . implode(', ', $details) : '')
                . '. Free application under MLC 2006.';
            $url = self::BASE . '/job?id=' . rawurlencode((string) $row['id']);
            $html = $this->title($html, $title);
            $html = $this->meta($html, 'name', 'description', $description);
            $html = $this->meta($html, 'property', 'og:title', $title);
            $html = $this->meta($html, 'property', 'og:description', $description);
            $html = $this->meta($html, 'property', 'og:url', $url);
            $html = $this->meta($html, 'name', 'twitter:title', $title);
            $html = $this->meta($html, 'name', 'twitter:description', $description);
            $html = $this->canonical($html, $url);

            $schema = [
                '@context' => 'https://schema.org',
                '@type' => 'JobPosting',
                'title' => (string) $row['title'],
                'description' => $description,
                'identifier' => ['@type' => 'PropertyValue', 'name' => 'Ardson Maritime', 'value' => (string) $row['id']],
                'datePosted' => (string) ($row['posted_at'] ?? ''),
                'validThrough' => (string) ($row['joining_date'] ?? ''),
                'employmentType' => 'FULL_TIME',
                'industry' => 'Maritime shipping',
                'hiringOrganization' => [
                    '@type' => 'Organization',
                    'name' => 'Ardson Maritime Career Center',
                    'url' => self::BASE,
                    'sameAs' => self::BASE,
                    'logo' => self::BASE . '/assets/logo-512.png',
                ],
                'jobLocation' => [
                    '@type' => 'Place',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Purbalingga',
                        'addressRegion' => 'Central Java',
                        'addressCountry' => 'ID',
                    ],
                ],
                'directApply' => true,
            ];
            if (!empty($row['salary_min']) || !empty($row['salary_max'])) {
                $schema['baseSalary'] = [
                    '@type' => 'MonetaryAmount',
                    'currency' => (string) ($row['salary_currency'] ?? 'USD'),
                    'value' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => (int) ($row['salary_min'] ?? 0),
                        'maxValue' => (int) ($row['salary_max'] ?? 0),
                        'unitText' => 'MONTH',
                    ],
                ];
            }
            $imagePath = trim((string) ($row['image'] ?? ''));
            if ($imagePath !== '') {
                $schema['image'] = $this->absolute($imagePath);
            }
            $html = $this->schema($html, 'job-posting-schema', $schema);
            $html = $this->schema($html, 'breadcrumb-schema', $this->breadcrumbs([
                ['Home', self::BASE . '/'],
                ['Vacancies', self::BASE . '/jobs'],
                [(string) $row['title'], $url],
            ]));
            $vessel = $this->vesselLabel((string) ($row['vessel_name'] ?? ''));
            $heroLede = $principal !== ''
                ? 'Join ' . $principal . ' as ' . (string) $row['title'] . ' aboard ' . ($vessel !== '' ? $vessel : (string) ($row['vessel_type'] ?? 'the vessel')) . '. Free application under MLC 2006.'
                : 'Open maritime vacancy for ' . (string) $row['title'] . '. Apply free through Ardson Maritime Career Center.';
            $html = preg_replace(
                '#<div id="job-detail">\s*<div class="jobs-skeleton" aria-hidden="true"><div></div><div></div></div>\s*</div>#',
                '<div id="job-detail" data-server-rendered="true">' . $this->renderJob($row) . '</div>',
                $html,
                1
            ) ?? $html;
            $html = preg_replace('#<h1>Vacancy detail</h1>#', '<h1>' . $this->escape((string) $row['title']) . '</h1>', $html, 1) ?? $html;
            $html = preg_replace(
                '#<p class="lede">Loading the vacancy record from the crewing desk\.</p>#',
                '<p class="lede">' . $this->escape($heroLede) . '</p>',
                $html,
                1
            ) ?? $html;
            $html = preg_replace(
                '#(<span aria-current="page" data-crumb-title>)Vacancy detail(</span>)#',
                '$1' . $this->escape((string) $row['title']) . '$2',
                $html,
                1
            ) ?? $html;
            $response->setContent($html);
            return $response;
        }

        $slug = trim((string) $request->query('slug', ''));
        $row = null;
        if ($slug !== '') {
            try {
                $stmt = $pdo->prepare('SELECT * FROM insights WHERE slug = ? LIMIT 1');
                $stmt->execute([$slug]);
                $row = $stmt->fetch() ?: null;
            } catch (\Throwable $e) {
                return $response;
            }
        }
        if ($row === null) {
            $response->setStatusCode(404);
            $html = $this->title($html, 'Article not found — Ardson Maritime Insight');
            $html = $this->meta($html, 'name', 'description', 'The requested maritime article could not be found.');
            $html = $this->meta($html, 'name', 'robots', 'noindex, follow');
            $response->setContent($html);
            return $response;
        }

        $title = (string) ($row['title'] ?? 'Maritime insight') . ' — Ardson Maritime Insight';
        $description = trim((string) ($row['lede'] ?? ''));
        $url = self::BASE . '/insight?slug=' . rawurlencode((string) $row['slug']);
        $html = $this->title($html, $title);
        $html = $this->meta($html, 'name', 'description', $description);
        $html = $this->meta($html, 'property', 'og:title', $title);
        $html = $this->meta($html, 'property', 'og:description', $description);
        $html = $this->meta($html, 'property', 'og:url', $url);
        $html = $this->meta($html, 'name', 'twitter:title', $title);
        $html = $this->meta($html, 'name', 'twitter:description', $description);
        $html = $this->canonical($html, $url);

        $date = strtotime((string) ($row['date'] ?: ($row['created_at'] ?? '')));
        $articleTag = $this->escape((string) ($row['tag'] ?? ''));
        $articleDate = $date !== false ? date('d F Y', $date) : $this->escape((string) ($row['date'] ?? ''));
        $articleRead = $this->escape((string) ($row['read'] ?? ''));
        $imagePath = trim((string) ($row['image'] ?? ''));
        $image = $this->absolute($imagePath);
        $media = '';
        if ($imagePath !== '') {
            $srcset = '';
            $masterPath = preg_replace('#-1200(\.webp)$#', '$1', $imagePath) ?? $imagePath;
            if (preg_match('#^(.*)/hero-([a-z0-9-]+)\.webp$#', $masterPath, $match)) {
                $srcset = ' srcset="' . $this->escape($match[1] . '/hero-' . $match[2] . '-800.webp') . ' 800w, '
                    . $this->escape($match[1] . '/hero-' . $match[2] . '-1200.webp') . ' 1200w, '
                    . $this->escape($match[0]) . ' 1600w"'
                    . ' sizes="(max-width: 900px) 100vw, 60vw"';
            }
            $media = '<div class="article-media"><img src="' . $this->escape($imagePath) . '"' . $srcset . ' alt="" width="1600" height="1067" loading="eager" fetchpriority="high" decoding="async"></div>';
        }
        $articleHtml = '<div class="article-meta"><span class="tag">' . $articleTag . '</span>'
            . '<span>' . $this->escape($articleDate) . ' · ' . $articleRead . '</span></div>'
            . $media
            . '<div class="prose">' . $this->sanitizeArticle((string) ($row['body'] ?? '')) . '</div>';
        $html = preg_replace(
            '#<div id="article-detail"></div>#',
            '<div id="article-detail" data-server-rendered="true">' . $articleHtml . '</div>',
            $html,
            1
        ) ?? $html;
        $html = preg_replace('#<h1>Article</h1>#', '<h1>' . $this->escape((string) $row['title']) . '</h1>', $html, 1) ?? $html;
        $html = preg_replace('#<p class="lede">Loading article\.</p>#', '<p class="lede">' . $this->escape($description) . '</p>', $html, 1) ?? $html;
        $html = preg_replace(
            '#(<span aria-current="page" data-crumb-title>)Article(</span>)#',
            '$1' . $this->escape((string) $row['title']) . '$2',
            $html,
            1
        ) ?? $html;

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => (string) $row['title'],
            'description' => $description,
            'datePublished' => (string) ($row['created_at'] ?? ''),
            'author' => ['@type' => 'Organization', 'name' => 'Ardson Maritime Career Center', 'url' => self::BASE],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Ardson Maritime Career Center',
                'url' => self::BASE,
                'logo' => ['@type' => 'ImageObject', 'url' => self::BASE . '/assets/logo-512.png'],
            ],
            'mainEntityOfPage' => $url,
            'inLanguage' => 'en',
        ];
        if (!empty($row['image'])) {
            $schema['image'] = $this->absolute((string) $row['image']);
        }
        $html = $this->schema($html, 'article-schema', $schema);
        $html = $this->schema($html, 'breadcrumb-schema', $this->breadcrumbs([
            ['Home', self::BASE . '/'],
            ['Maritime Insight', self::BASE . '/insights'],
            [(string) $row['title'], $url],
        ]));
        $response->setContent($html);
        return $response;
    }

    private function title(string $html, string $title): string
    {
        return preg_replace('#<title>.*?</title>#s', '<title>' . $this->escape($title) . '</title>', $html, 1) ?? $html;
    }

    private function meta(string $html, string $attribute, string $key, string $content): string
    {
        $tag = '<meta ' . $attribute . '="' . $this->escape($key) . '" content="' . $this->escape($content) . '">';
        $pattern = '#<meta ' . preg_quote($attribute, '#') . '="' . preg_quote($key, '#') . '" content="[^"]*">#';
        if (preg_match($pattern, $html)) {
            return preg_replace($pattern, $tag, $html, 1) ?? $html;
        }
        return str_replace('</head>', '    ' . $tag . "\n</head>", $html);
    }

    private function canonical(string $html, string $url): string
    {
        $tag = '<link rel="canonical" href="' . $this->escape($url) . '">';
        return preg_replace('#<link rel="canonical" href="[^"]*">#', $tag, $html, 1) ?? $html;
    }

    private function schema(string $html, string $id, array $schema): string
    {
        $json = json_encode(
            $schema,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        $tag = '<script type="application/ld+json" id="' . $id . '">' . (is_string($json) ? $json : '{}') . '</script>';
        $pattern = '#<script type="application/ld\+json" id="' . preg_quote($id, '#') . '">.*?</script>#s';
        if (preg_match($pattern, $html)) {
            return preg_replace($pattern, $tag, $html, 1) ?? $html;
        }
        return str_replace('</head>', '    ' . $tag . "\n</head>", $html);
    }

    private const ALLOWED_TAGS = [
        'p', 'div', 'span', 'br', 'hr', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i',
        'ul', 'ol', 'li', 'a', 'blockquote', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'figure', 'figcaption', 'img',
    ];

    private function breadcrumbs(array $items): array
    {
        $list = [];
        foreach ($items as $index => [$name, $url]) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $name,
                'item' => $url,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    private function renderJob(array $row): string
    {
        $e = fn ($value): string => $this->escape((string) $value);
        $title = $e($row['title'] ?? '');
        $principal = $e(rtrim(trim((string) ($row['principal'] ?? '')), '.'));
        $vesselType = $e($row['vessel_type'] ?? '');
        $flagState = $e(($row['flag_state'] ?? '') !== '' ? $row['flag_state'] : 'international');
        $contract = $e(($row['contract_duration'] ?? '') !== '' ? $row['contract_duration'] : 'the standard rotation');
        $currency = $e(($row['salary_currency'] ?? '') !== '' ? $row['salary_currency'] : 'USD');
        $min = (int) ($row['salary_min'] ?? 0);
        $max = (int) ($row['salary_max'] ?? 0);
        $salaryText = $min > 0 && $max > 0
            ? $currency . ' ' . number_format($min) . ' – ' . number_format($max)
            : 'Negotiable';
        $joining = $this->jobDate((string) ($row['joining_date'] ?? ''));
        $vessel = $e($this->vesselLabel((string) ($row['vessel_name'] ?? '')) ?: '—');
        $category = $e($this->categoryLabel((string) ($row['category'] ?? '')));
        $status = $e(ucfirst((string) ($row['status'] ?? 'open')));
        $reference = $e($row['id'] ?? '');
        $isOpen = ($row['status'] ?? 'open') === 'open';

        $apply = $isOpen
            ? '<div class="apply-card">'
                . '<h2>Apply for this role</h2>'
                . '<p>Register your profile and upload your CV. Our crewing team will contact you within two working days.</p>'
                . '<button type="button" class="btn btn--primary btn--block" data-open-modal="seafarer-modal"'
                . ' data-apply-id="' . $reference . '" data-apply-title="' . $title . '" data-apply-rank="' . $title . '">'
                . 'Apply now</button>'
                . '<p class="note">Free application under MLC 2006. No agency fee to seafarers.</p>'
                . '</div>'
            : '<div class="apply-card">'
                . '<h2>This vacancy is closed</h2>'
                . '<p>The admin console has closed or filled this position. Browse the current openings or register your profile for direct matching.</p>'
                . '<a href="jobs.html" class="btn btn--primary btn--block">Browse vacancies</a>'
                . '</div>';

        $imagePath = trim((string) ($row['image'] ?? ''));
        $jobMedia = '';
        if ($imagePath !== '') {
            $masterPath = preg_replace('#-1200(\.webp)$#', '$1', $imagePath) ?? $imagePath;
            $srcset = '';
            if (preg_match('#^(.*)/hero-([a-z0-9-]+)\.webp$#', $masterPath, $match)) {
                $srcset = ' srcset="' . $this->escape($match[1] . '/hero-' . $match[2] . '-800.webp') . ' 800w, '
                    . $this->escape($match[1] . '/hero-' . $match[2] . '-1200.webp') . ' 1200w, '
                    . $this->escape($match[0]) . ' 1600w"'
                    . ' sizes="(max-width: 900px) 100vw, 60vw"';
            }
            $jobMedia = '<div class="job-media"><img src="' . $this->escape($imagePath) . '"' . $srcset
                . ' alt="' . $this->escape(trim((string) ($row['title'] ?? '')) . ' vacancy') . '"'
                . ' width="1600" height="1067" loading="eager" fetchpriority="high" decoding="async"></div>';
        }

        return '<div class="detail-wrap">'
            . '<div class="detail-main">' . $jobMedia . '<div class="prose">'
            . '<h2>Role overview</h2>'
            . '<p>Ardson Maritime is looking for a ' . $title . ' to join the ' . $vesselType
            . ' fleet operated by ' . $principal . '. You will be part of a multicultural bridge/engine team and are'
            . ' expected to hold valid STCW 2010 certificates with the flag endorsements required for '
            . $flagState . ' registration.</p>'
            . '<p>Contracts run for ' . $contract . ', with joining at ' . $e($joining) . '. Sea service on sister'
            . ' tonnage is an advantage. Successful candidates are screened on document authenticity, medical'
            . ' fitness, and Marlins English proficiency before embarkation.</p>'
            . '<h2>Key responsibilities</h2><ul>'
            . '<li>Hold and maintain every certificate required by STCW 2010 for the rank, including flag-state endorsements.</li>'
            . '<li>Keep a valid, in-date seaman\'s book, passport, and medical fitness certificate throughout the contract.</li>'
            . '<li>Work within the Safety Management System and the principal\'s permit-to-work regime.</li>'
            . '<li>Support MLC 2006 working and rest hour requirements on board.</li>'
            . '<li>Hand over systematically to relief crew at the end of the rotation.</li></ul>'
            . '<h2>What we look for</h2><ul>'
            . '<li>Certificate of Competency (CoC) for ' . $title . ' with STCW endorsements.</li>'
            . '<li>Minimum 24 months in rank on comparable ' . $vesselType . ' tonnage.</li>'
            . '<li>Proficient maritime English (Marlins test pass or equivalent).</li>'
            . '<li>Willing to sign a ' . $contract . ' contract with joining at the stated date.</li></ul>'
            . '<h2>What we offer</h2><ul>'
            . '<li>Salary range ' . $e($salaryText) . ' on a ' . $contract . ' contract.</li>'
            . '<li>Free placement — Ardson Maritime charges no fee to seafarers (MLC 2006).</li>'
            . '<li>Visa, flag-state endorsement, and ticketing support handled by our mobilisation team.</li>'
            . '<li>Direct placement with ' . $principal . ', with re-hire priority for strong reports.</li></ul>'
            . '</div></div>'
            . '<aside class="detail-aside">'
            . '<div class="quickcard"><h2>Vacancy details</h2><dl>'
            . '<div class="spec"><dt>Reference</dt><dd>' . $reference . '</dd></div>'
            . '<div class="spec"><dt>Department</dt><dd class="cap">' . $category . '</dd></div>'
            . '<div class="spec"><dt>Vessel type</dt><dd class="cap">' . $vesselType . '</dd></div>'
            . '<div class="spec"><dt>Vessel</dt><dd>' . $vessel . '</dd></div>'
            . '<div class="spec"><dt>Principal</dt><dd>' . ($principal !== '' ? $principal : '—') . '</dd></div>'
            . '<div class="spec"><dt>Flag state</dt><dd>' . $flagState . '</dd></div>'
            . '<div class="spec"><dt>Salary</dt><dd class="pay">' . $e($salaryText) . '</dd></div>'
            . '<div class="spec"><dt>Contract</dt><dd>' . $contract . '</dd></div>'
            . '<div class="spec"><dt>Joining</dt><dd>' . $e($joining) . '</dd></div>'
            . '<div class="spec"><dt>Status</dt><dd>' . $status . '</dd></div>'
            . '</dl></div>' . $apply
            . '</aside></div>';
    }

    private function vesselLabel(string $name): string
    {
        $name = trim($name);

        return $name === '' ? '' : (preg_match('#^(MV|MT|M/V|M/T)\s#i', $name) ? $name : 'MV ' . $name);
    }

    private function categoryLabel(string $category): string
    {
        return match ($category) {
            'deck' => 'Deck Department',
            'engine' => 'Engine Department',
            default => $category !== '' ? ucfirst($category) : 'Deck',
        };
    }

    private function jobDate(string $value): string
    {
        if ($value === '') {
            return 'Immediate';
        }
        $timestamp = strtotime($value);

        return $timestamp === false ? $value : date('d M Y', $timestamp);
    }

    private function sanitizeArticle(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="utf-8" ?><div id="__article_root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $root = $document->getElementById('__article_root');
        if (!$root instanceof DOMElement) {
            return '';
        }
        $this->cleanArticleNode($root);
        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }
        return $output;
    }

    private function cleanArticleNode(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }
            if (!in_array(strtolower($child->tagName), self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $moved = $child->firstChild;
                    $node->insertBefore($moved, $child);
                    if ($moved instanceof DOMElement) {
                        $this->cleanArticleNode($moved);
                    }
                }
                $node->removeChild($child);
                continue;
            }
            foreach (iterator_to_array($child->attributes) as $attribute) {
                $name = strtolower($attribute->name);
                if (str_starts_with($name, 'on') || in_array($name, ['style', 'id', 'srcdoc'], true)) {
                    $child->removeAttribute($attribute->name);
                } elseif (in_array($name, ['href', 'src', 'xlink:href'], true) && !$this->safeUrl($attribute->value)) {
                    $child->removeAttribute($attribute->name);
                }
            }
            if (strtolower($child->tagName) === 'a' && strtolower($child->getAttribute('target')) === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            }
            $this->cleanArticleNode($child);
        }
    }

    private function safeUrl(string $url): bool
    {
        $value = strtolower(preg_replace('#[\x00-\x20\x7f]+#', '', trim($url)) ?? '');
        if ($value === '') {
            return true;
        }
        if (str_starts_with($value, '#')) {
            return true;
        }
        return !preg_match('#^(javascript|data|vbscript):#', $value)
            && (!preg_match('#^[a-z][a-z0-9+.-]*:#', $value) || preg_match('#^(https?:|mailto:|tel:)#', $value));
    }

    private function absolute(string $url): string
    {
        return str_starts_with($url, 'http') ? $url : self::BASE . '/' . ltrim($url, '/');
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
