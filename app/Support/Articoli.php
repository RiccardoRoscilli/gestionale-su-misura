<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Articoli del blog, uno per file in resources/articoli/<slug>.md.
 *
 * Ogni file inizia con un'intestazione tra due righe "---":
 *   titolo: H1 dell'articolo
 *   title: titolo SEO (max 60 caratteri, diverso dall'H1)
 *   description: meta description (max 155 caratteri)
 *   data: AAAA-MM-GG
 *   settore: slug di una pagina in config/settori.php (facoltativo)
 * Segue il testo in Markdown.
 */
class Articoli
{
    public static function tutti(): array
    {
        $articoli = [];
        foreach (glob(resource_path('articoli/*.md')) ?: [] as $file) {
            $articoli[] = self::leggi($file);
        }
        usort($articoli, fn ($a, $b) => strcmp($b['data'], $a['data']));

        return $articoli;
    }

    public static function trova(string $slug): ?array
    {
        if (! preg_match('/^[a-z0-9-]+$/', $slug)) {
            return null;
        }
        $file = resource_path("articoli/{$slug}.md");

        return is_file($file) ? self::leggi($file) : null;
    }

    private static function leggi(string $file): array
    {
        $raw = file_get_contents($file);
        $meta = [];
        $body = $raw;
        if (preg_match('/\A---\s*\n(.*?)\n---\s*\n(.*)\z/s', $raw, $m)) {
            foreach (explode("\n", $m[1]) as $riga) {
                if (str_contains($riga, ':')) {
                    [$k, $v] = explode(':', $riga, 2);
                    $meta[trim($k)] = trim($v);
                }
            }
            $body = $m[2];
        }

        $parole = str_word_count(strip_tags($body), 0, 'àèéìòùÀÈÉÌÒÙ\'');

        return [
            'slug' => basename($file, '.md'),
            'titolo' => $meta['titolo'] ?? basename($file, '.md'),
            'title' => $meta['title'] ?? ($meta['titolo'] ?? ''),
            'description' => $meta['description'] ?? '',
            'data' => $meta['data'] ?? date('Y-m-d', filemtime($file)),
            'settore' => $meta['settore'] ?? null,
            'minuti' => max(1, (int) round($parole / 200)),
            'html' => Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]),
        ];
    }
}
