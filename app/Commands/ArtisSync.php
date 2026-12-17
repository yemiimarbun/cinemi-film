<?php

namespace App\Commands;

use App\Libraries\ArtisSyncService;
use App\Models\FilmModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ArtisSync extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'artis:sync';
    protected $description = 'Sinkronisasi Daftar Artis Populer & Cast film dari ARTIS_API_URL ke cache permanen di writable/cache/artis_sync/.';
    protected $usage       = 'artis:sync [--limit <jumlah_film>]';
    protected $options     = [
        '--limit' => 'Batasi jumlah film yang di-sync cast-nya (opsional).',
    ];

    public function run(array $params)
    {
        $service = new ArtisSyncService();
        $baseUrl = $service->getBaseUrl();

        if ($baseUrl === '') {
            CLI::error('ARTIS_API_URL belum dikonfigurasi di .env atau environment variable.');
            return EXIT_ERROR;
        }

        CLI::write('Memulai sinkronisasi dari ARTIS_API_URL: ' . $baseUrl, 'cyan');
        CLI::write('Direktori cache permanen: ' . $service->getPermanentCacheDir(), 'dark_gray');
        CLI::newLine();

        // 1. Sinkronisasi Daftar Artis Populer
        CLI::write('[1/2] Menarik Daftar Artis Populer...', 'yellow');
        $topResult = $service->getTopArtists(true);
        if ($topResult['api_online'] && ! empty($topResult['artists'])) {
            CLI::write('  -> Berhasil menyimpan ' . count($topResult['artists']) . ' artis populer.', 'green');
        } elseif ($topResult['from_cache']) {
            CLI::write('  -> API offline. Menggunakan cache permanen yang sudah ada (' . count($topResult['artists']) . ' artis).', 'yellow');
        } else {
            CLI::write('  -> Gagal menarik Daftar Artis Populer (API offline dan belum ada cache).', 'red');
        }

        // 2. Sinkronisasi Cast per Film
        CLI::write('[2/2] Menarik data Cast per Film...', 'yellow');
        try {
            $filmModel = new FilmModel();
            $builder   = $filmModel->select('id_film, judul')->orderBy('id_film', 'ASC');

            $limitOpt = CLI::getOption('limit');
            if ($limitOpt !== null && (int) $limitOpt > 0) {
                $builder->limit((int) $limitOpt);
            }

            $films = $builder->findAll();
        } catch (\Throwable $e) {
            CLI::error('  -> Gagal membaca tabel film dari database: ' . $e->getMessage());
            return EXIT_ERROR;
        }

        $totalFilms = count($films);
        if ($totalFilms === 0) {
            CLI::write('  -> Tidak ada data film di database.', 'yellow');
            return EXIT_SUCCESS;
        }

        $synced = 0;
        $cached = 0;
        $failed = 0;

        foreach ($films as $index => $film) {
            $idFilm = (int) ($film['id_film'] ?? 0);
            if ($idFilm <= 0) {
                continue;
            }

            $castResult = $service->getFilmCast($idFilm, true);
            if ($castResult['api_online'] && ! $castResult['from_cache']) {
                $synced++;
            } elseif ($castResult['from_cache']) {
                $cached++;
            } else {
                $failed++;
            }

            if (($index + 1) % 25 === 0 || ($index + 1) === $totalFilms) {
                CLI::write(sprintf('  -> Progres: %d/%d film (live: %d, fallback: %d, gagal: %d)', $index + 1, $totalFilms, $synced, $cached, $failed));
            }
        }

        CLI::newLine();
        CLI::write('Sinkronisasi selesai!', 'green');
        CLI::write(sprintf('Ringkasan: %d artis populer | %d/%d cast film tersinkronisasi live.', count($topResult['artists']), $synced, $totalFilms), 'cyan');

        return EXIT_SUCCESS;
    }
}
