<?php

namespace App\Libraries;

use Config\Services;

/**
 * Mengelola sinkronisasi data dari ARTIS_API_URL dan mekanisme fallback cache permanen
 * di writable/cache/artis_sync/ agar Daftar Artis Populer & Cast tetap tampil saat API offline.
 */
class ArtisSyncService
{
    private const DEFAULT_BASE_URL      = 'https://playbill-api-production.up.railway.app';
    private const TOP_ARTISTS_CACHE_KEY = 'portal_top_artists_v1';
    private const HOT_CACHE_TTL         = 300;
    private const ARTISTS_LIMIT         = 36;

    /**
     * @var array<int, string>
     */
    private array $palette = [
        '#0ea5e9',
        '#ec4899',
        '#f59e0b',
        '#8b5cf6',
        '#10b981',
        '#ef4444',
        '#6366f1',
        '#14b8a6',
    ];

    public function getBaseUrl(): string
    {
        $configured = trim((string) env('ARTIS_API_URL', ''));
        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        return self::DEFAULT_BASE_URL;
    }

    public function getPermanentCacheDir(): string
    {
        return rtrim(WRITEPATH, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . 'cache'
            . DIRECTORY_SEPARATOR . 'artis_sync';
    }

    public function createHttpClient(int $timeout = 5)
    {
        return Services::curlrequest([
            'timeout'     => $timeout,
            'http_errors' => false,
            'verify'      => true,
            'headers'     => [
                'User-Agent' => 'CineMiApp/1.0',
                'Accept'     => 'application/json',
            ],
        ]);
    }

    /**
     * Ambil Daftar Artis Populer dari API (hot cache -> live API -> permanent fallback cache).
     *
     * @return array{artists: array<int, array<string, mixed>>, api_online: bool, from_cache: bool}
     */
    public function getTopArtists(bool $forceRefresh = false): array
    {
        $cache = Services::cache();

        if (! $forceRefresh) {
            $hotCached = $cache->get(self::TOP_ARTISTS_CACHE_KEY);
            if (is_array($hotCached) && ! empty($hotCached)) {
                return [
                    'artists'    => $hotCached,
                    'api_online' => true,
                    'from_cache' => false,
                ];
            }
        }

        $baseUrl = $this->getBaseUrl();
        if ($baseUrl !== '') {
            $client    = $this->createHttpClient();
            $endpoints = [
                ['path' => '/api/stats/top-aktor?limit=' . self::ARTISTS_LIMIT, 'key' => 'top_aktor'],
                ['path' => '/api/aktor?limit=' . self::ARTISTS_LIMIT, 'key' => 'data'],
            ];

            foreach ($endpoints as $endpoint) {
                try {
                    $res = $client->get($baseUrl . $endpoint['path']);
                    if ($res->getStatusCode() !== 200) {
                        continue;
                    }

                    $body = json_decode($res->getBody(), true);
                    $rows = $body[$endpoint['key']] ?? [];
                    if (! is_array($rows) || empty($rows)) {
                        continue;
                    }

                    $artists = $this->formatArtists($rows);
                    if (! empty($artists)) {
                        $cache->save(self::TOP_ARTISTS_CACHE_KEY, $artists, self::HOT_CACHE_TTL);
                        $this->writePermanentCache('top_artists.json', [
                            'updated_at' => date('c'),
                            'artists'    => $artists,
                        ]);

                        return [
                            'artists'    => $artists,
                            'api_online' => true,
                            'from_cache' => false,
                        ];
                    }
                } catch (\Throwable $e) {
                    // Coba endpoint berikutnya atau fallback cache permanen
                }
            }
        }

        $fallback = $this->readPermanentCache('top_artists.json');
        if (is_array($fallback) && ! empty($fallback['artists']) && is_array($fallback['artists'])) {
            return [
                'artists'    => $fallback['artists'],
                'api_online' => false,
                'from_cache' => true,
            ];
        }

        return [
            'artists'    => [],
            'api_online' => false,
            'from_cache' => false,
        ];
    }

    /**
     * Ambil daftar cast untuk sebuah film (hot cache -> live API -> permanent fallback cache).
     *
     * @return array{cast: array<int, mixed>, total_cast: int, api_online: bool, from_cache: bool, status_message: string}
     */
    public function getFilmCast(int $idFilm, bool $forceRefresh = false): array
    {
        if ($idFilm <= 0) {
            return [
                'cast'           => [],
                'total_cast'     => 0,
                'api_online'     => false,
                'from_cache'     => false,
                'status_message' => 'ID film tidak valid.',
            ];
        }

        $cache    = Services::cache();
        $cacheKey = 'portal_film_cast_' . $idFilm;

        if (! $forceRefresh) {
            $hotCached = $cache->get($cacheKey);
            if (is_array($hotCached) && isset($hotCached['cast']) && is_array($hotCached['cast'])) {
                return [
                    'cast'           => $hotCached['cast'],
                    'total_cast'     => (int) ($hotCached['total_cast'] ?? count($hotCached['cast'])),
                    'api_online'     => true,
                    'from_cache'     => false,
                    'status_message' => 'OK',
                ];
            }
        }

        $baseUrl       = $this->getBaseUrl();
        $statusMessage = 'ERROR: ARTIS_API_URL belum dikonfigurasi';

        if ($baseUrl !== '') {
            try {
                $client   = $this->createHttpClient();
                $response = $client->get($baseUrl . '/api/film/' . rawurlencode((string) $idFilm) . '/cast');
                $code     = $response->getStatusCode();

                if ($code === 200) {
                    $data      = json_decode($response->getBody(), true);
                    $cast      = $data['cast'] ?? $data['data'] ?? [];
                    $cast      = is_array($cast) ? $cast : [];
                    $totalCast = (int) ($data['total_cast'] ?? count($cast));

                    $cache->save($cacheKey, [
                        'cast'       => $cast,
                        'total_cast' => $totalCast,
                    ], self::HOT_CACHE_TTL);

                    $this->writePermanentCache('cast_' . $idFilm . '.json', [
                        'updated_at' => date('c'),
                        'id_film'    => $idFilm,
                        'total_cast' => $totalCast,
                        'cast'       => $cast,
                    ]);

                    return [
                        'cast'           => $cast,
                        'total_cast'     => $totalCast,
                        'api_online'     => true,
                        'from_cache'     => false,
                        'status_message' => 'OK',
                    ];
                }

                if ($code === 404) {
                    return [
                        'cast'           => [],
                        'total_cast'     => 0,
                        'api_online'     => true,
                        'from_cache'     => false,
                        'status_message' => 'OK',
                    ];
                }

                $statusMessage = 'ERROR: HTTP ' . $code;
            } catch (\Throwable $e) {
                $statusMessage = 'ERROR: ' . $e->getMessage();
            }
        }

        $fallback = $this->readPermanentCache('cast_' . $idFilm . '.json');
        if (is_array($fallback) && isset($fallback['cast']) && is_array($fallback['cast'])) {
            return [
                'cast'           => $fallback['cast'],
                'total_cast'     => (int) ($fallback['total_cast'] ?? count($fallback['cast'])),
                'api_online'     => true,
                'from_cache'     => true,
                'status_message' => 'OK (fallback cache)',
            ];
        }

        return [
            'cast'           => [],
            'total_cast'     => 0,
            'api_online'     => false,
            'from_cache'     => false,
            'status_message' => $statusMessage,
        ];
    }

    /**
     * Ambil daftar film mentah milik seorang aktor (live API -> permanent fallback cache).
     *
     * @return array{rows: array<int, mixed>, api_online: bool, from_cache: bool}
     */
    public function getArtisFilmsRaw(int $idAktor): array
    {
        if ($idAktor <= 0) {
            return ['rows' => [], 'api_online' => false, 'from_cache' => false];
        }

        $cache    = Services::cache();
        $cacheKey = 'portal_aktor_films_' . $idAktor;
        $hot      = $cache->get($cacheKey);
        if (is_array($hot)) {
            return ['rows' => $hot, 'api_online' => true, 'from_cache' => false];
        }

        $baseUrl = $this->getBaseUrl();
        if ($baseUrl !== '') {
            try {
                $client   = $this->createHttpClient();
                $response = $client->get($baseUrl . '/api/aktor/' . rawurlencode((string) $idAktor) . '/films');
                $code     = $response->getStatusCode();

                if ($code === 200) {
                    $body    = json_decode($response->getBody(), true);
                    $apiRows = $body['films'] ?? $body['data'] ?? [];
                    $apiRows = is_array($apiRows) ? $apiRows : [];

                    $cache->save($cacheKey, $apiRows, self::HOT_CACHE_TTL);
                    $this->writePermanentCache('aktor_films_' . $idAktor . '.json', [
                        'updated_at' => date('c'),
                        'id_aktor'   => $idAktor,
                        'films'      => $apiRows,
                    ]);

                    return ['rows' => $apiRows, 'api_online' => true, 'from_cache' => false];
                }

                if ($code === 404) {
                    return ['rows' => [], 'api_online' => true, 'from_cache' => false];
                }
            } catch (\Throwable $e) {
                // Fallback ke cache permanen
            }
        }

        $fallback = $this->readPermanentCache('aktor_films_' . $idAktor . '.json');
        if (is_array($fallback) && isset($fallback['films']) && is_array($fallback['films'])) {
            return ['rows' => $fallback['films'], 'api_online' => true, 'from_cache' => true];
        }

        return ['rows' => [], 'api_online' => false, 'from_cache' => false];
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return array<int, array<string, mixed>>
     */
    private function formatArtists(array $rows): array
    {
        $artists = [];
        foreach (array_slice($rows, 0, self::ARTISTS_LIMIT) as $idx => $row) {
            $artists[] = [
                'id_tmdb'     => $row['id_tmdb'] ?? null,
                'nama_aktor'  => (string) ($row['nama_aktor'] ?? 'Tanpa Nama'),
                'jumlah_film' => (int) ($row['jumlah_film'] ?? 0),
                'warna'       => $this->palette[$idx % count($this->palette)],
            ];
        }

        return $artists;
    }

    private function writePermanentCache(string $filename, array $payload): void
    {
        $dir = $this->getPermanentCacheDir();
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $path = $dir . DIRECTORY_SEPARATOR . $filename;
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        if ($json !== false) {
            @file_put_contents($path, $json, LOCK_EX);
        }
    }

    private function readPermanentCache(string $filename): ?array
    {
        $path = $this->getPermanentCacheDir() . DIRECTORY_SEPARATOR . $filename;
        if (! is_file($path)) {
            return null;
        }

        $raw = @file_get_contents($path);
        if ($raw === false || $raw === '') {
            return null;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }
}
