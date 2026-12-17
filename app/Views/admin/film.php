<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Film — Admin CineMi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --cinemi-bg: #041417;
            --cinemi-glass-bg: rgba(255, 255, 255, 0.06);
            --cinemi-glass-border: rgba(94, 234, 212, 0.22);
            --cinemi-accent: #2DD4BF;
            --cinemi-accent-gradient: linear-gradient(135deg, #008080 0%, #2DD4BF 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--cinemi-bg);
            background-image:
                radial-gradient(circle at 12% 15%, rgba(45, 212, 191, 0.14), transparent 42%),
                radial-gradient(circle at 88% 20%, rgba(0, 128, 128, 0.16), transparent 40%);
            background-attachment: fixed;
            color: #f1f5f9;
            min-height: 100vh;
        }

        .glass-panel {
            background: var(--cinemi-glass-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 1rem;
        }

        .navbar-cinemi {
            background: var(--cinemi-glass-bg);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--cinemi-glass-border);
        }

        .brand-logo {
            font-weight: 800;
            font-size: 1.4rem;
            color: #fff;
        }

        .brand-logo span {
            color: var(--cinemi-accent);
        }

        .btn-accent {
            background: var(--cinemi-accent-gradient);
            border: none;
            color: #fff;
            font-weight: 600;
        }

        .btn-accent:hover {
            filter: brightness(1.08);
            color: #fff;
        }

        .form-control-cinemi {
            background-color: rgba(4, 20, 23, 0.78);
            border: 1px solid rgba(94, 234, 212, 0.22);
            color: #f8fafc;
        }

        .form-control-cinemi:focus {
            background-color: rgba(4, 20, 23, 0.92);
            border-color: var(--cinemi-accent);
            box-shadow: 0 0 0 0.2rem rgba(45, 212, 191, 0.22);
            color: #fff;
        }

        .modal-cinemi .modal-content {
            background: rgba(8, 28, 32, 0.88);
            backdrop-filter: blur(18px);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 1.15rem;
        }

        .genre-check-pill {
            cursor: pointer;
            border: 1px solid rgba(94, 234, 212, 0.22);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #cbd5e1;
            border-radius: 999px;
            padding: 0.32rem 0.85rem;
            font-size: 0.8rem;
            transition: all 0.18s ease;
            user-select: none;
        }

        .genre-check-pill:hover {
            border-color: var(--cinemi-accent);
            color: #5eead4;
            background: rgba(45, 212, 191, 0.14);
        }

        .genre-check-input:checked + .genre-check-pill {
            background: var(--cinemi-accent-gradient);
            border-color: transparent;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(45, 212, 191, 0.32);
        }

        .pagination-cinemi .page-link {
            background: var(--cinemi-glass-bg);
            border-color: var(--cinemi-glass-border);
            color: #cbd5e1;
        }

        .pagination-cinemi .page-item.active .page-link {
            background: var(--cinemi-accent-gradient);
            border-color: transparent;
            color: #fff;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-cinemi sticky-top">
        <div class="container">
            <a class="navbar-brand brand-logo d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <i class="bi bi-film text-info"></i>
                <span>Cine<span>Mi</span></span>
                <span class="badge rounded-pill text-bg-info text-dark fs-6 fw-bold ms-1">Admin</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="<?= site_url('/') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Portal
                </a>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">
                    <i class="bi bi-sliders text-info me-2"></i>Kelola Katalog Film
                </h1>
                <p class="small text-secondary mb-0">
                    Total <strong class="text-white"><?= number_format((int) $totalFilms) ?></strong> film terdaftar di basis data.
                </p>
            </div>
            <button type="button" class="btn btn-accent rounded-pill px-4" id="btnOpenAddFilm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Film Baru
            </button>
        </div>

        <!-- Pencarian -->
        <form action="<?= site_url('admin/film') ?>" method="get" class="glass-panel p-3 mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-9">
                    <input type="text" name="q" class="form-control form-control-cinemi" placeholder="Cari judul atau sinopsis film..." value="<?= esc($searchQuery) ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-accent w-100">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    <?php if ($searchQuery !== ''): ?>
                        <a href="<?= site_url('admin/film') ?>" class="btn btn-outline-secondary" title="Reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Tabel Film -->
        <div class="glass-panel p-3">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: transparent;">
                    <thead>
                        <tr class="text-secondary small text-uppercase">
                            <th>ID</th>
                            <th>Judul Film</th>
                            <th>Rilis</th>
                            <th>Rating</th>
                            <th>Genre</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($films)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">Belum ada data film yang cocok.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($films as $film): ?>
                                <?php
                                    $genreIds   = array_column($film['genres'], 'id_genre');
                                    $genreNames = array_column($film['genres'], 'nama_genre');
                                ?>
                                <tr>
                                    <td class="text-secondary">#<?= esc($film['id_film']) ?></td>
                                    <td>
                                        <div class="fw-semibold text-white"><?= esc($film['judul']) ?></div>
                                        <div class="small text-secondary text-truncate" style="max-width: 340px;">
                                            <?= esc($film['sinopsis'] ?: '-') ?>
                                        </div>
                                    </td>
                                    <td><?= esc($film['tahun_rilis'] ?? '-') ?></td>
                                    <td>
                                        <span class="text-info fw-semibold"><?= esc($film['rating'] ?? '-') ?></span>
                                        <span class="small text-secondary">(<?= number_format((int) ($film['jumlah_rating'] ?? 0)) ?>)</span>
                                    </td>
                                    <td>
                                        <?php if (! empty($genreNames)): ?>
                                            <?php foreach (array_slice($genreNames, 0, 3) as $gName): ?>
                                                <span class="badge bg-dark border border-info border-opacity-25 text-light me-1"><?= esc($gName) ?></span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-secondary small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-info me-1 btn-edit-film"
                                            data-id="<?= esc($film['id_film']) ?>"
                                            data-judul="<?= esc($film['judul']) ?>"
                                            data-tahun="<?= esc($film['tahun_rilis'] ?? '') ?>"
                                            data-rating="<?= esc($film['rating'] ?? '') ?>"
                                            data-votes="<?= esc($film['jumlah_rating'] ?? 0) ?>"
                                            data-sinopsis="<?= esc($film['sinopsis'] ?? '') ?>"
                                            data-genres="<?= esc(implode(',', $genreIds)) ?>"
                                        >
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger btn-delete-film"
                                            data-id="<?= esc($film['id_film']) ?>"
                                            data-judul="<?= esc($film['judul']) ?>"
                                        >
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paginasi -->
        <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
            <?php
                $currentPage = $pager->getCurrentPage();
                $totalPages  = $pager->getPageCount();
                $startPage   = max(1, $currentPage - 2);
                $endPage     = min($totalPages, $currentPage + 2);
            ?>
            <nav aria-label="Paginasi admin film" class="mt-4 d-flex justify-content-center">
                <ul class="pagination pagination-cinemi gap-1 mb-0">
                    <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link rounded-3" href="<?= $currentPage <= 1 ? '#' : esc($pager->getPageURI($currentPage - 1)) ?>">&laquo;</a>
                    </li>
                    <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                        <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                            <a class="page-link rounded-3" href="<?= esc($pager->getPageURI($p)) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link rounded-3" href="<?= $currentPage >= $totalPages ? '#' : esc($pager->getPageURI($currentPage + 1)) ?>">&raquo;</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </main>

    <!-- Modal Tambah / Edit Film -->
    <div class="modal fade modal-cinemi" id="adminFilmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold text-white" id="adminFilmModalTitle">Tambah Film Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="adminFilmForm">
                    <div class="modal-body">
                        <input type="hidden" id="adminFilmId" value="">
                        <div class="alert alert-danger py-2 small d-none" id="adminFilmError"></div>

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="adminFilmJudul" class="form-label small fw-semibold text-light">Judul Film</label>
                                <input type="text" class="form-control form-control-cinemi" id="adminFilmJudul" required placeholder="Contoh: Interstellar">
                            </div>
                            <div class="col-md-4">
                                <label for="adminFilmTahun" class="form-label small fw-semibold text-light">Tanggal Rilis (YYYY-MM-DD)</label>
                                <input type="date" class="form-control form-control-cinemi" id="adminFilmTahun">
                            </div>
                            <div class="col-md-6">
                                <label for="adminFilmRating" class="form-label small fw-semibold text-light">Rating (0 - 10)</label>
                                <input type="number" step="0.1" min="0" max="10" class="form-control form-control-cinemi" id="adminFilmRating" placeholder="8.5">
                            </div>
                            <div class="col-md-6">
                                <label for="adminFilmVotes" class="form-label small fw-semibold text-light">Jumlah Suara</label>
                                <input type="number" min="0" class="form-control form-control-cinemi" id="adminFilmVotes" value="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-light">Genre Film</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($genres as $g): ?>
                                        <div>
                                            <input type="checkbox" name="genres[]" class="btn-check genre-check-input admin-genre-cb" id="adm_g_<?= esc($g['id_genre']) ?>" value="<?= esc($g['id_genre']) ?>" autocomplete="off">
                                            <label class="genre-check-pill" for="adm_g_<?= esc($g['id_genre']) ?>"><?= esc($g['nama_genre']) ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="adminFilmSinopsis" class="form-label small fw-semibold text-light">Sinopsis</label>
                                <textarea class="form-control form-control-cinemi" id="adminFilmSinopsis" rows="4" placeholder="Tulis sinopsis film..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary border-opacity-25">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-accent px-4" id="btnAdminFilmSave">
                            <i class="bi bi-save me-1"></i>Simpan Film
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const modalEl = document.getElementById('adminFilmModal');
            const modal = modalEl ? bootstrap.Modal.getOrCreateInstance(modalEl) : null;
            const form = document.getElementById('adminFilmForm');
            const errorBox = document.getElementById('adminFilmError');
            const simpanUrl = '<?= site_url('admin/film/simpan') ?>';
            const updateBaseUrl = '<?= site_url('admin/film/update') ?>';
            const hapusBaseUrl = '<?= site_url('admin/film/hapus') ?>';

            function resetForm() {
                document.getElementById('adminFilmId').value = '';
                document.getElementById('adminFilmJudul').value = '';
                document.getElementById('adminFilmTahun').value = '';
                document.getElementById('adminFilmRating').value = '';
                document.getElementById('adminFilmVotes').value = '0';
                document.getElementById('adminFilmSinopsis').value = '';
                document.querySelectorAll('.admin-genre-cb').forEach(cb => cb.checked = false);
                errorBox.classList.add('d-none');
            }

            document.getElementById('btnOpenAddFilm')?.addEventListener('click', function () {
                resetForm();
                document.getElementById('adminFilmModalTitle').textContent = 'Tambah Film Baru';
                modal?.show();
            });

            document.querySelectorAll('.btn-edit-film').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    resetForm();
                    document.getElementById('adminFilmModalTitle').textContent = 'Edit Film #' + btn.getAttribute('data-id');
                    document.getElementById('adminFilmId').value = btn.getAttribute('data-id') || '';
                    document.getElementById('adminFilmJudul').value = btn.getAttribute('data-judul') || '';
                    document.getElementById('adminFilmTahun').value = btn.getAttribute('data-tahun') || '';
                    document.getElementById('adminFilmRating').value = btn.getAttribute('data-rating') || '';
                    document.getElementById('adminFilmVotes').value = btn.getAttribute('data-votes') || '0';
                    document.getElementById('adminFilmSinopsis').value = btn.getAttribute('data-sinopsis') || '';

                    const selectedGenres = (btn.getAttribute('data-genres') || '').split(',').filter(Boolean);
                    document.querySelectorAll('.admin-genre-cb').forEach(function (cb) {
                        cb.checked = selectedGenres.includes(cb.value);
                    });

                    modal?.show();
                });
            });

            form?.addEventListener('submit', async function (e) {
                e.preventDefault();
                errorBox.classList.add('d-none');

                const id = document.getElementById('adminFilmId').value.trim();
                const url = id ? (updateBaseUrl + '/' + encodeURIComponent(id)) : simpanUrl;
                const genreIds = Array.from(document.querySelectorAll('.admin-genre-cb:checked')).map(cb => cb.value);

                const btnSave = document.getElementById('btnAdminFilmSave');
                const origHtml = btnSave.innerHTML;
                btnSave.disabled = true;
                btnSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            judul: document.getElementById('adminFilmJudul').value.trim(),
                            tahun_rilis: document.getElementById('adminFilmTahun').value,
                            rating: document.getElementById('adminFilmRating').value,
                            jumlah_rating: document.getElementById('adminFilmVotes').value,
                            sinopsis: document.getElementById('adminFilmSinopsis').value.trim(),
                            genres: genreIds
                        })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        errorBox.textContent = data.message || 'Gagal menyimpan data film.';
                        errorBox.classList.remove('d-none');
                        btnSave.disabled = false;
                        btnSave.innerHTML = origHtml;
                        return;
                    }
                    window.location.reload();
                } catch (_) {
                    errorBox.textContent = 'Terjadi kesalahan koneksi.';
                    errorBox.classList.remove('d-none');
                    btnSave.disabled = false;
                    btnSave.innerHTML = origHtml;
                }
            });

            document.querySelectorAll('.btn-delete-film').forEach(function (btn) {
                btn.addEventListener('click', async function () {
                    const id = btn.getAttribute('data-id');
                    const judul = btn.getAttribute('data-judul');
                    if (!confirm('Hapus film "' + judul + '" beserta seluruh relasinya?')) return;

                    const res = await fetch(hapusBaseUrl + '/' + encodeURIComponent(id), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        window.location.reload();
                    } else {
                        const data = await res.json().catch(() => ({}));
                        alert(data.message || 'Gagal menghapus film.');
                    }
                });
            });
        })();
    </script>
</body>
</html>
