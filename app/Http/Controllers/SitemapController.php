<?php

namespace App\Http\Controllers;

use PDO;
use Symfony\Component\HttpFoundation\Response;

class SitemapController
{
    private const BASE = 'https://www.ardsonmaritime.com';

    public function __invoke(): Response
    {
        $urls = [
            ['loc' => '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => '/jobs', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => '/seafarers', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => '/principals', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => '/emergency', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => '/training', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => '/insights', 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => '/about', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => '/contact', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => '/sitemap', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => '/privacy', 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => '/terms', 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => '/mlc-compliance', 'changefreq' => 'yearly', 'priority' => '0.4'],
        ];

        $db = storage_path('api/ardson.sqlite');
        if (is_file($db)) {
            try {
                $pdo = new PDO('sqlite:' . $db, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                foreach ($pdo->query("SELECT id, posted_at FROM jobs WHERE status = 'open' ORDER BY sort_order") as $row) {
                    $urls[] = [
                        'loc' => '/job?id=' . rawurlencode((string) $row['id']),
                        'lastmod' => $this->date($row['posted_at'] ?? ''),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                }
                foreach ($pdo->query("SELECT slug, date, created_at FROM insights WHERE status = 'published' ORDER BY sort_order") as $row) {
                    $urls[] = [
                        'loc' => '/insight?slug=' . rawurlencode((string) $row['slug']),
                        'lastmod' => $this->date($row['date'] ?: ($row['created_at'] ?? '')),
                        'changefreq' => 'monthly',
                        'priority' => '0.6',
                    ];
                }
            } catch (\Throwable $e) {
                // A sitemap of the static pages is still more useful than an error page.
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= "    <url>\n";
            $xml .= '        <loc>' . $this->escape(self::BASE . $url['loc']) . "</loc>\n";
            if (!empty($url['lastmod'])) {
                $xml .= '        <lastmod>' . $this->escape($url['lastmod']) . "</lastmod>\n";
            }
            $xml .= '        <changefreq>' . $url['changefreq'] . "</changefreq>\n";
            $xml .= '        <priority>' . $url['priority'] . "</priority>\n";
            $xml .= "    </url>\n";
        }
        $xml .= "</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    private function date(string $value): string
    {
        $timestamp = strtotime($value);

        return $timestamp === false ? '' : date('Y-m-d', $timestamp);
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
