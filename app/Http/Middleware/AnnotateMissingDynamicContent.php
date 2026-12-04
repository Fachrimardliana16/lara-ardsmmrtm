<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AnnotateMissingDynamicContent
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$this->shouldAnnotate($request, $response)) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || $content === '') {
            return $response;
        }

        // Audit mode: semua konten dinamis dianggap kosong dan ditandai
        // "Data belum ada" oleh site.js. Aktif lewat ?audit=empty atau
        // ARD_AUDIT_EMPTY=true di .env (dipakai instance demo 8001).
        $audit = $request->query('audit') === 'empty'
            || (bool) config('app.audit_empty', false);

        if ($audit) {
            $injection = '<script>window.ARDSON_AUDIT_EMPTY = true;</script>';
            $updated = str_ireplace('</body>', $injection . '</body>', $content, $replacements);
            $response->setContent($replacements > 0 ? $updated : ($content . $injection));

            return $response;
        }

        $payload = $this->buildHomePayload();
        if ($payload === null) {
            return $response;
        }

        $payloadJson = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
        if (!is_string($payloadJson)) {
            return $response;
        }

        $injection = str_replace('__PAYLOAD__', $payloadJson, <<<'HTML'
<style id="dynamic-home-hydrate-style">
    .dynamic-home-banner{
        position:fixed;right:14px;bottom:14px;z-index:9999;background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;
        border-radius:10px;padding:8px 10px;font:600 12px/1.35 system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
        box-shadow:0 10px 24px rgba(0,0,0,.12)
    }
</style>
<script id="dynamic-home-hydrate-script">
(() => {
    if (document.getElementById('dynamic-home-banner-mounted')) return;
    const payload = __PAYLOAD__;
    if (!payload || !payload.sections) return;

    const setText = (selector, value) => {
        if (!selector || typeof value !== 'string' || value.trim() === '') return;
        const el = document.querySelector(selector);
        if (el) el.textContent = value;
    };

    const applySection = (key, selectors) => {
        const section = payload.sections[key];
        if (!section) return;
        setText(selectors.eyebrow, section.eyebrow);
        setText(selectors.title, section.title);
        setText(selectors.subtitle, section.subtitle);
        setText(selectors.body, section.body);
        setText(selectors.note, section.note);
    };

    applySection('hero', {
        eyebrow: '[data-hero-eyebrow]',
        title: '[data-hero-title]',
        subtitle: '[data-hero-accent]',
        body: '[data-hero-lede]',
    });

    applySection('pathways', {
        eyebrow: '[data-blockhead="audience"] .eyebrow',
        title: '[data-blockhead="audience"] h2',
        body: '[data-blockhead="audience"] p',
    });

    applySection('compliance', {
        eyebrow: '[data-blockhead="trust"] .eyebrow',
        title: '[data-blockhead="trust"] h2',
    });

    applySection('vacancies', {
        eyebrow: '[data-jobs-eyebrow]',
        title: '[data-jobs-title]',
    });

    applySection('training', {
        eyebrow: '[data-blockhead="training"] .eyebrow',
        title: '[data-blockhead="training"] h2',
        body: '[data-blockhead="training"] p',
    });

    applySection('insights', {
        eyebrow: '[data-insights-eyebrow]',
        title: '[data-insights-title]',
        body: '#insights .section-head p',
    });

    applySection('contact', {
        eyebrow: '[data-about-eyebrow]',
        title: '[data-about-title]',
        body: '[data-about-lede]',
        note: '.footer-newsletter p',
    });

    if (payload.mode === 'fallback') {
        const banner = document.createElement('div');
        banner.id = 'dynamic-home-banner-mounted';
        banner.className = 'dynamic-home-banner';
        banner.textContent = 'Audit mode: homepage content is waiting for data from the database.';
        document.body.appendChild(banner);
    }
})();
</script>
HTML
        );

        $updated = str_ireplace('</body>', $injection . '</body>', $content, $replacements);
        $response->setContent($replacements > 0 ? $updated : ($content . $injection));

        return $response;
    }

    private function shouldAnnotate(Request $request, Response $response): bool
    {
        if (!$request->isMethod('GET')) {
            return false;
        }

        if ($request->is('api/*') || $request->is('v1/*') || $request->is('admin*')) {
            return false;
        }

        $path = trim($request->path(), '/');
        if (!in_array($path, ['', 'index.html'], true)) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type');
        return str_contains($contentType, 'text/html');
    }

    private function buildHomePayload(): ?array
    {
        if (!Schema::hasTable('front_pages') || !Schema::hasTable('front_page_sections')) {
            return null;
        }

        $rows = DB::table('front_page_sections')
            ->where('page_slug', 'home')
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');

        // Tidak ada data section: biarkan situs menampilkan penanda
        // "No data yet" dari JS, tanpa teks fallback.
        if ($rows->isEmpty()) {
            return null;
        }

        $fallback = [
            'hero' => [
                'eyebrow' => 'Welcome aboard',
                'title' => 'Welcome to',
                'subtitle' => 'Ardson Maritime.',
                'body' => 'Our homepage content is being prepared and will be published shortly.',
            ],
            'pathways' => [
                'eyebrow' => 'Get started',
                'title' => 'Journey details are being prepared',
                'body' => 'Service pathways for seafarers and principals will be completed as soon as the content is available.',
            ],
            'compliance' => [
                'eyebrow' => 'Compliance',
                'title' => 'Compliance data is being prepared',
            ],
            'vacancies' => [
                'eyebrow' => 'Live openings',
                'title' => 'Vacancy data is loading',
            ],
            'training' => [
                'eyebrow' => 'Professional development',
                'title' => 'Training information will be published soon',
                'body' => 'We are preparing the latest development and certification guidance.',
            ],
            'insights' => [
                'eyebrow' => 'Maritime Insight',
                'title' => 'Insight articles are coming soon',
                'body' => 'Fresh maritime notes and practical updates are being curated.',
            ],
            'contact' => [
                'eyebrow' => 'About us',
                'title' => 'Company profile is being prepared',
                'body' => 'Our team and office details will be updated shortly.',
                'note' => 'Newsletter content and updates will be available soon.',
            ],
        ];

        $sections = [];
        foreach ($fallback as $key => $defaults) {
            $row = $rows->get($key);
            if ($row === null) {
                $sections[$key] = $defaults;
                continue;
            }

            $sections[$key] = [
                'eyebrow' => $this->valueOrDefault($row->section_subtitle ?? null, $defaults['eyebrow'] ?? ''),
                'title' => $this->valueOrDefault($row->section_title ?? null, $defaults['title'] ?? ''),
                'subtitle' => $defaults['subtitle'] ?? '',
                'body' => $this->valueOrDefault($row->body ?? null, $defaults['body'] ?? ''),
                'note' => $this->valueOrDefault($row->cta_label ?? null, $defaults['note'] ?? ''),
            ];
        }

        return [
            'mode' => $rows->isEmpty() ? 'fallback' : 'database',
            'sections' => $sections,
        ];
    }

    private function valueOrDefault(?string $value, string $default): string
    {
        if ($value === null) {
            return $default;
        }

        $trimmed = trim($value);
        return $trimmed !== '' ? Str::of($trimmed)->squish()->toString() : $default;
    }
}
