<?php
/**
 * Helper pemetaan tema cover berdasarkan genre film (digunakan sebagai latar/fallback jika poster belum tersedia).
 */
function getGenreCoverTheme(array $genres): array
{
    $firstGenre = mb_strtolower(trim((string) ($genres[0]['nama_genre'] ?? '')));

    $themes = [
        'action'          => ['gradient' => 'linear-gradient(135deg, #450a0a 0%, #991b1b 55%, #e07a5f 100%)', 'icon' => 'bi-fire'],
        'laga'            => ['gradient' => 'linear-gradient(135deg, #450a0a 0%, #991b1b 55%, #e07a5f 100%)', 'icon' => 'bi-fire'],
        'adventure'       => ['gradient' => 'linear-gradient(135deg, #064e3b 0%, #0f766e 55%, #0284c7 100%)', 'icon' => 'bi-compass'],
        'petualangan'     => ['gradient' => 'linear-gradient(135deg, #064e3b 0%, #0f766e 55%, #0284c7 100%)', 'icon' => 'bi-compass'],
        'animation'       => ['gradient' => 'linear-gradient(135deg, #1e3a8a 0%, #0284c7 55%, #06b6d4 100%)', 'icon' => 'bi-palette'],
        'animasi'         => ['gradient' => 'linear-gradient(135deg, #1e3a8a 0%, #0284c7 55%, #06b6d4 100%)', 'icon' => 'bi-palette'],
        'comedy'          => ['gradient' => 'linear-gradient(135deg, #4c1d95 0%, #7c3aed 55%, #ec4899 100%)', 'icon' => 'bi-emoji-laughing'],
        'komedi'          => ['gradient' => 'linear-gradient(135deg, #4c1d95 0%, #7c3aed 55%, #ec4899 100%)', 'icon' => 'bi-emoji-laughing'],
        'crime'           => ['gradient' => 'linear-gradient(135deg, #0f172a 0%, #334155 55%, #9f1239 100%)', 'icon' => 'bi-shield-exclamation'],
        'kriminal'        => ['gradient' => 'linear-gradient(135deg, #0f172a 0%, #334155 55%, #9f1239 100%)', 'icon' => 'bi-shield-exclamation'],
        'documentary'     => ['gradient' => 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #0d9488 100%)', 'icon' => 'bi-camera-video'],
        'dokumenter'      => ['gradient' => 'linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #0d9488 100%)', 'icon' => 'bi-camera-video'],
        'drama'           => ['gradient' => 'linear-gradient(135deg, #1e1b4b 0%, #4338ca 55%, #6d28d9 100%)', 'icon' => 'bi-heart-half'],
        'family'          => ['gradient' => 'linear-gradient(135deg, #0c4a6e 0%, #0369a1 55%, #10b981 100%)', 'icon' => 'bi-house-heart'],
        'keluarga'        => ['gradient' => 'linear-gradient(135deg, #0c4a6e 0%, #0369a1 55%, #10b981 100%)', 'icon' => 'bi-house-heart'],
        'fantasy'         => ['gradient' => 'linear-gradient(135deg, #3b0764 0%, #7e22ce 55%, #db2777 100%)', 'icon' => 'bi-magic'],
        'fantasi'         => ['gradient' => 'linear-gradient(135deg, #3b0764 0%, #7e22ce 55%, #db2777 100%)', 'icon' => 'bi-magic'],
        'history'         => ['gradient' => 'linear-gradient(135deg, #1e293b 0%, #475569 55%, #9f1239 100%)', 'icon' => 'bi-hourglass-split'],
        'sejarah'         => ['gradient' => 'linear-gradient(135deg, #1e293b 0%, #475569 55%, #9f1239 100%)', 'icon' => 'bi-hourglass-split'],
        'horror'          => ['gradient' => 'linear-gradient(135deg, #09090b 0%, #450a0a 55%, #881337 100%)', 'icon' => 'bi-moon-stars'],
        'horor'           => ['gradient' => 'linear-gradient(135deg, #09090b 0%, #450a0a 55%, #881337 100%)', 'icon' => 'bi-moon-stars'],
        'music'           => ['gradient' => 'linear-gradient(135deg, #500724 0%, #be185d 55%, #7c3aed 100%)', 'icon' => 'bi-music-note-beamed'],
        'musik'           => ['gradient' => 'linear-gradient(135deg, #500724 0%, #be185d 55%, #7c3aed 100%)', 'icon' => 'bi-music-note-beamed'],
        'mystery'         => ['gradient' => 'linear-gradient(135deg, #172554 0%, #312e81 55%, #4c1d95 100%)', 'icon' => 'bi-search'],
        'misteri'         => ['gradient' => 'linear-gradient(135deg, #172554 0%, #312e81 55%, #4c1d95 100%)', 'icon' => 'bi-search'],
        'romance'         => ['gradient' => 'linear-gradient(135deg, #4c0519 0%, #be123c 55%, #f43f5e 100%)', 'icon' => 'bi-heart-fill'],
        'romansa'         => ['gradient' => 'linear-gradient(135deg, #4c0519 0%, #be123c 55%, #f43f5e 100%)', 'icon' => 'bi-heart-fill'],
        'science fiction' => ['gradient' => 'linear-gradient(135deg, #082f49 0%, #0369a1 55%, #22d3ee 100%)', 'icon' => 'bi-rocket-takeoff'],
        'sci-fi'          => ['gradient' => 'linear-gradient(135deg, #082f49 0%, #0369a1 55%, #22d3ee 100%)', 'icon' => 'bi-rocket-takeoff'],
        'fiksi ilmiah'    => ['gradient' => 'linear-gradient(135deg, #082f49 0%, #0369a1 55%, #22d3ee 100%)', 'icon' => 'bi-rocket-takeoff'],
        'thriller'        => ['gradient' => 'linear-gradient(135deg, #111827 0%, #374151 55%, #be123c 100%)', 'icon' => 'bi-lightning-charge'],
        'war'             => ['gradient' => 'linear-gradient(135deg, #1e293b 0%, #334155 55%, #7f1d1d 100%)', 'icon' => 'bi-crosshair'],
        'perang'          => ['gradient' => 'linear-gradient(135deg, #1e293b 0%, #334155 55%, #7f1d1d 100%)', 'icon' => 'bi-crosshair'],
        'western'         => ['gradient' => 'linear-gradient(135deg, #27272a 0%, #52525b 55%, #be123c 100%)', 'icon' => 'bi-star-fill'],
    ];

    foreach ($themes as $key => $theme) {
        if ($firstGenre !== '' && str_contains($firstGenre, $key)) {
            return $theme;
        }
    }

    return [
        'gradient' => 'linear-gradient(135deg, #131a2a 0%, #1e293b 60%, #4c0519 100%)',
        'icon'     => 'bi-film',
    ];
}

/**
 * Helper URL poster TMDB jika kolom poster_path atau image tersedia di data film.
 */
function getFilmPosterUrl(array $film): ?string
{
    $raw = trim((string) ($film['poster_path'] ?? $film['image'] ?? ''));
    if ($raw === '') {
        return null;
    }
    if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
        return $raw;
    }

    return 'https://image.tmdb.org/t/p/w500/' . ltrim($raw, '/');
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMi — Portal Film &amp; Artis</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --cinemi-bg: #041417;
            --cinemi-glass-bg: rgba(255, 255, 255, 0.06);
            --cinemi-glass-hover: rgba(255, 255, 255, 0.09);
            --cinemi-glass-border: rgba(94, 234, 212, 0.22);
            --cinemi-accent: #2DD4BF;
            --cinemi-accent-deep: #008080;
            --cinemi-accent-gradient: linear-gradient(135deg, #008080 0%, #2DD4BF 100%);
            --cinemi-accent-soft: rgba(45, 212, 191, 0.16);
            --cinemi-text-muted: #94a3b8;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--cinemi-bg);
            background-image:
                radial-gradient(circle at 12% 15%, rgba(45, 212, 191, 0.14), transparent 42%),
                radial-gradient(circle at 88% 20%, rgba(0, 128, 128, 0.16), transparent 40%),
                radial-gradient(circle at 50% 90%, rgba(45, 212, 191, 0.08), transparent 45%);
            background-attachment: fixed;
            color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Bilah Navigasi (Liquid Glass) */
        .navbar-cinemi {
            background: var(--cinemi-glass-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--cinemi-glass-border);
        }

        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.03em;
            font-size: 1.45rem;
            color: #fff;
        }

        .brand-logo span {
            color: var(--cinemi-accent);
        }

        .text-accent {
            color: var(--cinemi-accent) !important;
        }

        .text-accent-gradient {
            background: var(--cinemi-accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 14px rgba(45, 212, 191, 0.35));
        }

        .btn-accent {
            background: var(--cinemi-accent-gradient);
            border: none;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 6px 20px rgba(45, 212, 191, 0.25);
            transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-accent:hover,
        .btn-accent:focus {
            background: var(--cinemi-accent-gradient);
            filter: brightness(1.08);
            box-shadow: 0 8px 26px rgba(45, 212, 191, 0.42);
            color: #fff;
        }

        .btn-outline-accent {
            border-color: rgba(94, 234, 212, 0.45);
            color: #5eead4;
            font-weight: 600;
        }

        .btn-outline-accent:hover {
            background: var(--cinemi-accent-gradient);
            border-color: transparent;
            box-shadow: 0 4px 16px rgba(45, 212, 191, 0.3);
            color: #fff;
        }

        /* Hero Ringkas & Pencarian */
        .hero-cinemi {
            background: linear-gradient(180deg, rgba(0, 128, 128, 0.12) 0%, transparent 100%);
            border-bottom: 1px solid var(--cinemi-glass-border);
            padding: 2rem 0 1.75rem;
        }

        .search-panel {
            background: var(--cinemi-glass-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 1rem;
            padding: 1rem 1.15rem;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.35);
        }

        .form-control-cinemi {
            background-color: rgba(4, 20, 23, 0.72);
            border: 1px solid rgba(94, 234, 212, 0.2);
            color: #f8fafc;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control-cinemi:focus {
            background-color: rgba(4, 20, 23, 0.88);
            border-color: var(--cinemi-accent);
            box-shadow: 0 0 0 0.22rem rgba(45, 212, 191, 0.24);
            color: #fff;
        }

        .form-select-cinemi {
            background-color: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(94, 234, 212, 0.22);
            color: #f8fafc;
            border-radius: 0.65rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-select-cinemi:focus {
            background-color: rgba(4, 20, 23, 0.88);
            border-color: var(--cinemi-accent);
            box-shadow: 0 0 0 0.22rem rgba(45, 212, 191, 0.24);
            color: #fff;
        }

        .form-select-cinemi option {
            background-color: #062126;
            color: #f8fafc;
        }

        .genre-pill {
            border: 1px solid rgba(94, 234, 212, 0.18);
            background: rgba(255, 255, 255, 0.04);
            color: #cbd5e1;
            font-size: 0.8rem;
            font-weight: 500;
            padding: 0.36rem 0.85rem;
            border-radius: 999px;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .genre-pill:hover {
            border-color: var(--cinemi-accent);
            color: #5eead4;
            background: var(--cinemi-accent-soft);
        }

        .genre-pill.active {
            background: var(--cinemi-accent-gradient);
            color: #fff;
            border-color: transparent;
            font-weight: 700;
            box-shadow: 0 4px 16px rgba(45, 212, 191, 0.32);
        }

        /* Kartu Film (Liquid Glass) */
        .film-card {
            background: var(--cinemi-glass-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .film-card:hover {
            transform: translateY(-4px);
            background: var(--cinemi-glass-hover);
            border-color: rgba(45, 212, 191, 0.55);
            box-shadow: 0 18px 34px rgba(0, 0, 0, 0.45);
        }

        .film-poster {
            position: relative;
            height: 210px;
            display: flex;
            align-items: flex-end;
            padding: 1rem;
            border-bottom: 1px solid var(--cinemi-glass-border);
            overflow: hidden;
        }

        .film-poster-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: 0.22;
            pointer-events: none;
        }

        .film-poster-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(4, 20, 23, 0.12) 0%, rgba(4, 20, 23, 0.9) 100%);
            pointer-events: none;
        }

        .film-poster-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .film-poster-icon {
            position: absolute;
            top: 46%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3.5rem;
            color: rgba(255, 255, 255, 0.18);
            pointer-events: none;
        }

        .rating-badge {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: rgba(4, 20, 23, 0.85);
            border: 1px solid rgba(94, 234, 212, 0.28);
            color: #f8fafc;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 0.25rem 0.55rem;
            border-radius: 0.5rem;
            z-index: 2;
        }

        .year-badge {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            background: rgba(0, 128, 128, 0.92);
            border: 1px solid rgba(94, 234, 212, 0.35);
            color: #fff;
            font-weight: 700;
            font-size: 0.74rem;
            padding: 0.22rem 0.52rem;
            border-radius: 0.45rem;
            z-index: 2;
        }

        .genre-tag {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(94, 234, 212, 0.16);
            color: #cbd5e1;
            font-size: 0.72rem;
            padding: 0.18rem 0.55rem;
            border-radius: 0.4rem;
        }

        .btn-favorit-card {
            border: 1px solid rgba(94, 234, 212, 0.2);
            background: rgba(255, 255, 255, 0.04);
            color: #cbd5e1;
            transition: all 0.2s ease;
        }

        .btn-favorit-card:hover {
            border-color: var(--cinemi-accent);
            color: #5eead4;
            background: var(--cinemi-accent-soft);
        }

        .btn-favorit-card.is-favorited {
            border-color: rgba(45, 212, 191, 0.65);
            background: var(--cinemi-accent-soft);
            color: #2DD4BF;
        }

        /* Bagian Artis */
        .artist-section {
            background: linear-gradient(180deg, rgba(0, 128, 128, 0.08) 0%, var(--cinemi-bg) 100%);
            border-top: 1px solid var(--cinemi-glass-border);
        }

        .artist-card {
            background: var(--cinemi-glass-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 1rem;
            padding: 1.25rem;
            height: 100%;
            transition: transform 0.22s ease, border-color 0.22s ease, background-color 0.22s ease;
        }

        .artist-card:hover {
            transform: translateY(-4px);
            border-color: rgba(45, 212, 191, 0.45);
            background: var(--cinemi-glass-hover);
        }

        .artist-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.05rem;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.35);
        }

        /* Modal (Liquid Glass) */
        .modal-cinemi .modal-content {
            background: rgba(8, 28, 32, 0.78);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 1.15rem;
            box-shadow: 0 26px 56px rgba(0, 0, 0, 0.6);
        }

        .modal-auth-glass .modal-content {
            background: rgba(8, 28, 32, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(94, 234, 212, 0.25);
            box-shadow: 0 26px 56px rgba(0, 0, 0, 0.62), 0 0 0 1px rgba(255, 255, 255, 0.04) inset;
            border-radius: 1.25rem;
            overflow: hidden;
        }

        .auth-showcase-panel {
            background:
                radial-gradient(circle at 20% 20%, rgba(45, 212, 191, 0.28), transparent 55%),
                radial-gradient(circle at 85% 85%, rgba(0, 128, 128, 0.32), transparent 50%),
                linear-gradient(160deg, rgba(4, 20, 23, 0.92) 0%, rgba(6, 36, 41, 0.88) 100%);
            border-right: 1px solid var(--cinemi-glass-border);
            position: relative;
        }

        .auth-showcase-badge {
            background: rgba(45, 212, 191, 0.14);
            border: 1px solid rgba(94, 234, 212, 0.35);
            color: #5eead4;
            font-size: 0.78rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .auth-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 0.85rem;
            background: var(--cinemi-accent-soft);
            border: 1px solid rgba(94, 234, 212, 0.38);
            color: var(--cinemi-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .input-group-cinemi .input-group-text {
            background-color: rgba(4, 20, 23, 0.85);
            border-color: rgba(94, 234, 212, 0.2);
            color: #94a3b8;
        }

        .input-group-cinemi .btn-toggle-pw {
            background-color: rgba(4, 20, 23, 0.85);
            border: 1px solid rgba(94, 234, 212, 0.2);
            border-left: 0;
            color: #94a3b8;
        }

        .input-group-cinemi .btn-toggle-pw:hover {
            color: var(--cinemi-accent);
        }

        .input-group-cinemi:focus-within .input-group-text,
        .input-group-cinemi:focus-within .btn-toggle-pw {
            border-color: var(--cinemi-accent);
            color: #5eead4;
        }

        .forgot-pw-link {
            color: #5eead4;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-pw-link:hover {
            color: #99f6e4;
            text-decoration: underline;
        }

        .badge-teal-date {
            background: rgba(0, 128, 128, 0.92);
            border: 1px solid rgba(94, 234, 212, 0.35);
            color: #fff;
            font-weight: 700;
        }

        /* Ulasan Pengguna di Modal Detail */
        .reviews-section {
            border-top: 1px solid var(--cinemi-glass-border);
            margin-top: 1.5rem;
            padding-top: 1.25rem;
        }

        .review-form-box {
            background: rgba(4, 20, 23, 0.55);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 0.85rem;
            padding: 1rem;
        }

        .star-rating-group {
            display: inline-flex;
            gap: 0.25rem;
        }

        .star-rating-btn {
            background: transparent;
            border: none;
            padding: 0.15rem 0.25rem;
            font-size: 1.35rem;
            color: #475569;
            cursor: pointer;
            transition: transform 0.15s ease, color 0.15s ease;
            line-height: 1;
        }

        .star-rating-btn:hover,
        .star-rating-btn.active {
            color: var(--cinemi-accent);
            transform: scale(1.08);
        }

        .review-item {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(94, 234, 212, 0.14);
            border-radius: 0.75rem;
            padding: 0.85rem 1rem;
        }

        .modal-cinemi .modal-header,
        .modal-cinemi .modal-footer {
            border-color: var(--cinemi-glass-border);
        }

        .modal-poster-box {
            position: relative;
            width: 100%;
            min-height: 290px;
            border-radius: 0.85rem;
            overflow: hidden;
            border: 1px solid var(--cinemi-glass-border);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-poster-box img {
            width: 100%;
            height: 100%;
            min-height: 290px;
            max-height: 360px;
            object-fit: cover;
            display: block;
        }

        .nav-pills-cinemi .nav-link {
            color: #94a3b8;
            border-radius: 0.55rem;
        }

        .nav-pills-cinemi .nav-link.active {
            background: var(--cinemi-accent-gradient);
            color: #fff;
            box-shadow: 0 4px 14px rgba(45, 212, 191, 0.3);
        }

        /* Paginasi */
        .pagination-cinemi .page-link {
            background: var(--cinemi-glass-bg);
            border-color: var(--cinemi-glass-border);
            color: #cbd5e1;
        }

        .pagination-cinemi .page-link:hover {
            background: var(--cinemi-glass-hover);
            border-color: var(--cinemi-accent);
            color: #5eead4;
        }

        .pagination-cinemi .page-item.active .page-link {
            background: var(--cinemi-accent-gradient);
            border-color: transparent;
            color: #fff;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(45, 212, 191, 0.3);
        }

        .pagination-cinemi .page-item.disabled .page-link {
            background-color: rgba(255, 255, 255, 0.02);
            border-color: rgba(94, 234, 212, 0.1);
            color: #475569;
        }

        .section-title {
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        footer {
            margin-top: auto;
            border-top: 1px solid var(--cinemi-glass-border);
            background-color: rgba(2, 12, 14, 0.9);
        }
    </style>
</head>
<body>

    <!-- Bilah Navigasi -->
    <nav class="navbar navbar-expand-lg navbar-cinemi sticky-top">
        <div class="container">
            <a class="navbar-brand brand-logo d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <i class="bi bi-film text-accent"></i>
                <span>Cine<span>Mi</span></span>
            </a>
            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCinema" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCinema">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-light fw-medium" href="#katalog-film">
                            <i class="bi bi-collection-play me-1 text-accent"></i>Film
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light fw-medium" href="#daftar-artis">
                            <i class="bi bi-people me-1 text-accent"></i>Artis
                        </a>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn btn-link text-light fw-medium text-decoration-none px-2" id="btnNavFavorit">
                            <i class="bi bi-heart-fill me-1 text-accent"></i>Favorit Saya
                            <span class="badge rounded-pill text-bg-danger ms-1" id="navFavoritCount"><?= count($favoriteIds ?? []) ?></span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-accent rounded-pill px-3" href="<?= site_url('api/film') ?>" target="_blank">
                            <i class="bi bi-braces me-1"></i>API JSON
                        </a>
                    </li>
                    <?php $isAdmin = ! empty($isLoggedIn) && (($currentUser['role'] ?? '') === 'admin'); ?>
                    <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-outline-info rounded-pill px-3" href="<?= site_url('admin/film') ?>">
                                <i class="bi bi-sliders me-1"></i>Kelola Film
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (! empty($isLoggedIn) && ! empty($currentUser)): ?>
                        <li class="nav-item d-flex align-items-center gap-2 ms-lg-1">
                            <span class="badge rounded-pill bg-dark border border-secondary border-opacity-50 text-light px-3 py-2">
                                <i class="bi bi-person-circle me-1 text-accent"></i><?= esc($currentUser['username']) ?>
                            </span>
                            <a class="btn btn-sm btn-outline-danger rounded-pill px-3" href="<?= site_url('auth/logout') ?>">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-1">
                            <button type="button" class="btn btn-sm btn-accent rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#authModal">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk / Daftar
                            </button>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Bagian Utama Ringkas & Pencarian + Pill Genre -->
    <header class="hero-cinemi">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <h1 class="h3 fw-bold mb-1">
                        Katalog Film &amp; <span class="text-accent-gradient">Bintang Layar Lebar</span>
                    </h1>
                    <p class="text-secondary small mb-0">
                        Temukan film favorit, jelajahi genre, dan simpan koleksi tontonan Anda di CineMi.
                    </p>
                </div>
                <span class="small text-secondary">
                    <strong class="text-light"><?= number_format((int) ($totalFilms ?? count($films))) ?></strong> film tersedia
                </span>
            </div>

            <!-- Formulir Pencarian & Barisan Pill Genre -->
            <div class="search-panel">
                <form action="<?= site_url('/') ?>" method="get" id="filterForm" class="row g-2 align-items-center">
                    <input type="hidden" name="genre" id="genreInput" value="<?= esc($selectedGenre) ?>">
                    <input type="hidden" name="urut" id="urutHiddenInput" value="<?= esc($selectedSort ?? 'terbaru') ?>">
                    <div class="col-md-9 col-lg-10">
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary border-opacity-25 text-accent">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                name="q"
                                id="searchInput"
                                class="form-control form-control-cinemi"
                                placeholder="Cari judul film atau kata kunci sinopsis..."
                                value="<?= esc($searchQuery) ?>"
                            >
                        </div>
                    </div>
                    <div class="col-md-3 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-accent w-100">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>
                        <?php if ($searchQuery !== '' || $selectedGenre !== ''): ?>
                            <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary" title="Atur Ulang Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- Barisan Pill Genre -->
                <?php if (! empty($genres)): ?>
                    <div class="d-flex flex-wrap gap-2 mt-3 pt-2 border-top border-secondary border-opacity-25">
                        <button
                            type="button"
                            class="genre-pill <?= $selectedGenre === '' ? 'active' : '' ?>"
                            data-genre-id=""
                        >
                            Semua
                        </button>
                        <?php foreach ($genres as $g): ?>
                            <button
                                type="button"
                                class="genre-pill <?= ($selectedGenre === (string) $g['id_genre']) ? 'active' : '' ?>"
                                data-genre-id="<?= esc($g['id_genre']) ?>"
                            >
                                <?= esc($g['nama_genre']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Bagian: Grid Kartu Film -->
    <main class="py-4 py-md-5" id="katalog-film">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="h4 section-title mb-1">
                        <i class="bi bi-camera-reels text-accent me-2"></i>Katalog Film
                    </h2>
                    <?php
                        $currentPage = isset($pager) ? $pager->getCurrentPage() : 1;
                        $pageCount   = isset($pager) ? $pager->getPageCount() : 1;
                        $totalCount  = (int) ($totalFilms ?? count($films));
                    ?>
                    <span class="text-secondary small" id="filmVisibleLabel">
                        Menampilkan <strong class="text-light"><?= count($films) ?></strong> dari <strong class="text-light"><?= number_format($totalCount) ?></strong> film
                        <?php if ($pageCount > 1): ?>
                            (Halaman <?= $currentPage ?> / <?= $pageCount ?>)
                        <?php endif; ?>
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label for="sortSelect" class="small text-secondary text-nowrap mb-0">
                        <i class="bi bi-sort-down text-accent me-1"></i>Urutkan:
                    </label>
                    <select id="sortSelect" class="form-select form-select-sm form-select-cinemi" style="min-width: 175px;" aria-label="Urutkan film">
                        <option value="terbaru" <?= ($selectedSort ?? 'terbaru') === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="rating_tinggi" <?= ($selectedSort ?? '') === 'rating_tinggi' ? 'selected' : '' ?>>Rating Tertinggi</option>
                        <option value="rating_rendah" <?= ($selectedSort ?? '') === 'rating_rendah' ? 'selected' : '' ?>>Rating Terendah</option>
                        <option value="populer" <?= ($selectedSort ?? '') === 'populer' ? 'selected' : '' ?>>Terpopuler</option>
                        <option value="judul" <?= ($selectedSort ?? '') === 'judul' ? 'selected' : '' ?>>Judul (A-Z)</option>
                    </select>
                </div>
            </div>

            <?php if (empty($films)): ?>
                <div class="text-center py-5 rounded-4 border border-secondary border-opacity-25 bg-dark bg-opacity-25">
                    <i class="bi bi-film fs-1 text-secondary d-block mb-2"></i>
                    <h3 class="h5 text-light">Film tidak ditemukan</h3>
                    <p class="text-secondary small mb-3">
                        Coba ubah kata kunci pencarian atau pilih genre lain.
                    </p>
                    <a href="<?= site_url('/') ?>" class="btn btn-sm btn-accent">Tampilkan Semua Film</a>
                </div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="filmGrid">
                    <?php foreach ($films as $film): ?>
                        <?php
                            $genreIds         = array_column($film['genres'], 'id_genre');
                            $genreNames       = array_column($film['genres'], 'nama_genre');
                            $visibleGenres    = array_slice($genreNames, 0, 2);
                            $ratingVal        = isset($film['rating']) ? number_format((float) $film['rating'], 1) : '-';
                            $votesVal         = isset($film['jumlah_rating']) ? number_format((int) $film['jumlah_rating']) : '0';
                            $posterUrl        = getFilmPosterUrl($film);
                            $coverTheme       = getGenreCoverTheme($film['genres']);
                            $isFav            = in_array((int) $film['id_film'], $favoriteIds ?? [], true);
                        ?>
                        <div
                            class="col film-item"
                            data-title="<?= esc(mb_strtolower((string) ($film['judul'] ?? ''))) ?>"
                            data-synopsis="<?= esc(mb_strtolower((string) ($film['sinopsis'] ?? ''))) ?>"
                            data-genres="<?= esc(implode(',', $genreIds)) ?>"
                        >
                            <div class="film-card">
                                <div class="film-poster" style="background: <?= esc($coverTheme['gradient']) ?>;" data-poster-title="<?= esc($film['judul'] ?? '') ?>">
                                    <?php if ($posterUrl !== null): ?>
                                        <img
                                            src="<?= esc($posterUrl) ?>"
                                            alt="Poster <?= esc($film['judul'] ?? 'Film') ?>"
                                            class="film-poster-img"
                                            loading="lazy"
                                            onerror="this.remove();"
                                        >
                                    <?php else: ?>
                                        <div class="film-poster-pattern"></div>
                                        <i class="bi <?= esc($coverTheme['icon']) ?> film-poster-icon"></i>
                                    <?php endif; ?>
                                    <div class="film-poster-overlay"></div>

                                    <span class="year-badge"><?= esc($film['tahun_rilis'] ?? '-') ?></span>
                                    <span class="rating-badge">
                                        <i class="bi bi-star-fill text-accent me-1"></i><?= esc($ratingVal) ?>
                                    </span>
                                    <h3 class="h6 fw-bold text-white mb-0 position-relative" style="z-index: 2;">
                                        <?= esc($film['judul'] ?? 'Tanpa Judul') ?>
                                    </h3>
                                </div>

                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        <?php if (! empty($visibleGenres)): ?>
                                            <?php foreach ($visibleGenres as $gName): ?>
                                                <span class="genre-tag"><?= esc($gName) ?></span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="genre-tag">Umum</span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top border-secondary border-opacity-25 gap-2">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-favorit-card btn-toggle-favorit <?= $isFav ? 'is-favorited' : '' ?>"
                                            data-film-id="<?= esc($film['id_film']) ?>"
                                            title="<?= $isFav ? 'Hapus dari Favorit' : 'Simpan ke Favorit' ?>"
                                            aria-label="Favorit"
                                        >
                                            <i class="bi <?= $isFav ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-accent flex-grow-1 btn-detail-film"
                                            data-bs-toggle="modal"
                                            data-bs-target="#filmDetailModal"
                                            data-id="<?= esc($film['id_film']) ?>"
                                            data-judul="<?= esc($film['judul']) ?>"
                                            data-tahun="<?= esc($film['tahun_rilis'] ?? '-') ?>"
                                            data-rating="<?= esc($ratingVal) ?>"
                                            data-jumlah-rating="<?= esc($votesVal) ?>"
                                            data-raw-votes="<?= esc($film['jumlah_rating'] ?? 0) ?>"
                                            data-genres="<?= esc(implode(', ', $genreNames)) ?>"
                                            data-genre-ids="<?= esc(implode(',', $genreIds)) ?>"
                                            data-gradient="<?= esc($coverTheme['gradient']) ?>"
                                            data-icon="<?= esc($coverTheme['icon']) ?>"
                                            data-sinopsis="<?= esc($film['sinopsis'] ?: 'Sinopsis belum tersedia.') ?>"
                                        >
                                            Detail
                                        </button>
                                        <?php if ($isAdmin): ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-info btn-admin-edit"
                                                title="Edit Film"
                                                data-id="<?= esc($film['id_film']) ?>"
                                                data-judul="<?= esc($film['judul']) ?>"
                                                data-tahun="<?= esc($film['tahun_rilis'] ?? '') ?>"
                                                data-rating="<?= esc($film['rating'] ?? '') ?>"
                                                data-votes="<?= esc($film['jumlah_rating'] ?? 0) ?>"
                                                data-genres="<?= esc(implode(',', $genreIds)) ?>"
                                                data-sinopsis="<?= esc($film['sinopsis'] ?? '') ?>"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger btn-admin-delete"
                                                title="Hapus Film"
                                                data-id="<?= esc($film['id_film']) ?>"
                                                data-judul="<?= esc($film['judul']) ?>"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div id="emptyFilterState" class="text-center py-5 rounded-4 border border-secondary border-opacity-25 bg-dark bg-opacity-25 d-none">
                    <i class="bi bi-search fs-1 text-secondary d-block mb-2"></i>
                    <h3 class="h5 text-light">Tidak ada film yang cocok</h3>
                    <p class="text-secondary small mb-0">Ubah kata kunci pencarian atau pilih pill genre di atas.</p>
                </div>

                <!-- Paginasi -->
                <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
                    <?php
                        $currentPage = $pager->getCurrentPage();
                        $totalPages  = $pager->getPageCount();
                        $startPage   = max(1, $currentPage - 2);
                        $endPage     = min($totalPages, $currentPage + 2);
                    ?>
                    <nav aria-label="Navigasi halaman film" class="mt-5 d-flex justify-content-center">
                        <ul class="pagination pagination-cinemi flex-wrap justify-content-center gap-1 mb-0">
                            <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link rounded-3" href="<?= $currentPage <= 1 ? '#' : esc($pager->getPageURI(1)) ?>" aria-label="Halaman Pertama">
                                    <i class="bi bi-chevron-double-left"></i>
                                </a>
                            </li>
                            <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link rounded-3" href="<?= $currentPage <= 1 ? '#' : esc($pager->getPageURI($currentPage - 1)) ?>" aria-label="Sebelumnya">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>

                            <?php if ($startPage > 1): ?>
                                <li class="page-item disabled"><span class="page-link rounded-3">...</span></li>
                            <?php endif; ?>

                            <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                                <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                                    <a class="page-link rounded-3" href="<?= esc($pager->getPageURI($p)) ?>">
                                        <?= $p ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($endPage < $totalPages): ?>
                                <li class="page-item disabled"><span class="page-link rounded-3">...</span></li>
                            <?php endif; ?>

                            <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link rounded-3" href="<?= $currentPage >= $totalPages ? '#' : esc($pager->getPageURI($currentPage + 1)) ?>" aria-label="Berikutnya">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                            <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link rounded-3" href="<?= $currentPage >= $totalPages ? '#' : esc($pager->getPageURI($totalPages)) ?>" aria-label="Halaman Terakhir">
                                    <i class="bi bi-chevron-double-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Bagian: Grid Kartu Artis (Data Dummy Sementara) -->
    <section class="artist-section py-5" id="daftar-artis">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="h4 section-title mb-0">
                            <i class="bi bi-person-badge text-accent me-2"></i>Daftar Artis
                        </h2>
                        <span class="badge rounded-pill bg-dark border border-secondary border-opacity-50 text-secondary">
                            Data Dummy Sementara
                        </span>
                    </div>
                    <p class="text-secondary small mb-0">
                        Menampilkan data artis sementara sebelum terhubung ke API Artis eksternal.
                    </p>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php foreach ($artists as $artist): ?>
                    <?php
                        $parts = preg_split('/\s+/', trim($artist['nama']));
                        $initials = '';
                        foreach (array_slice($parts, 0, 2) as $part) {
                            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
                        }
                    ?>
                    <div class="col">
                        <div class="artist-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="artist-avatar" style="background-color: <?= esc($artist['warna']) ?>;">
                                    <?= esc($initials) ?>
                                </div>
                                <div>
                                    <h3 class="h6 fw-bold text-white mb-1"><?= esc($artist['nama']) ?></h3>
                                    <span class="badge bg-dark border border-secondary border-opacity-50 text-light fw-normal">
                                        <?= esc($artist['peran']) ?>
                                    </span>
                                </div>
                            </div>

                            <p class="small text-secondary mb-3 flex-grow-1">
                                <?= esc($artist['bio']) ?>
                            </p>

                            <div class="pt-2 border-top border-secondary border-opacity-25 small">
                                <div class="d-flex justify-content-between text-secondary mb-1">
                                    <span><i class="bi bi-geo-alt me-1 text-accent"></i><?= esc($artist['negara']) ?></span>
                                    <span><i class="bi bi-film me-1 text-accent"></i><?= esc($artist['jumlah_film']) ?> film</span>
                                </div>
                                <div class="text-truncate text-light-emphasis" title="<?= esc($artist['film_populer']) ?>">
                                    <span class="text-secondary">Populer:</span> <?= esc($artist['film_populer']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Kaki Halaman -->
    <footer class="py-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-secondary">
            <div>
                <strong class="text-light">Cine<span class="text-accent">Mi</span></strong> &mdash; Portal Film CodeIgniter 4
            </div>
            <div>
                API Film aktif di <code>/api/film</code> &bull; Portal Web di <code>/</code>
            </div>
        </div>
    </footer>

    <!-- Modal Detail Film -->
    <div class="modal fade modal-cinemi" id="filmDetailModal" tabindex="-1" aria-labelledby="filmDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <span class="badge badge-teal-date me-2" id="modalTahun">-</span>
                        <span class="badge bg-dark border border-secondary border-opacity-50 text-light" id="modalIdFilm">ID</span>
                        <h5 class="modal-title fw-bold text-white mt-2" id="filmDetailModalLabel">Judul Film</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="modal-poster-box" id="modalPosterBox">
                                <div class="film-poster-pattern"></div>
                                <i class="bi bi-film film-poster-icon"></i>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <div class="px-3 py-2 rounded-3 bg-dark border border-secondary border-opacity-25">
                                    <span class="text-white fw-bold fs-5">
                                        <i class="bi bi-star-fill text-accent me-1"></i><span id="modalRating">-</span>
                                    </span>
                                    <span class="text-secondary small ms-1">
                                        (<span id="modalJumlahRating">0</span> suara)
                                    </span>
                                </div>
                                <div id="modalGenres" class="d-flex flex-wrap gap-1"></div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <h6 class="text-uppercase text-secondary small fw-bold mb-0">Sinopsis</h6>
                                <button type="button" class="btn btn-sm btn-outline-accent" id="btnTranslateSynopsis">
                                    <i class="bi bi-translate me-1"></i>Terjemahkan ke Indonesia
                                </button>
                            </div>
                            <p class="text-light mb-2" style="line-height: 1.7;" id="modalSinopsis">-</p>
                            <div class="small text-secondary d-none" id="translateStatus"></div>
                        </div>
                    </div>

                    <!-- Bagian Ulasan Pengguna -->
                    <div class="reviews-section">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h6 class="fw-bold text-white mb-0">
                                <i class="bi bi-chat-square-quote text-accent me-2"></i>Ulasan Pengguna
                            </h6>
                            <div class="small text-secondary" id="userReviewSummary">
                                <i class="bi bi-star-fill text-accent me-1"></i><strong class="text-white" id="userReviewAvg">0.0</strong>
                                (<span id="userReviewCount">0</span> ulasan)
                            </div>
                        </div>

                        <form id="reviewForm" class="review-form-box mb-3">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <label class="small fw-semibold text-light mb-0">Beri Rating Anda:</label>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="star-rating-group" id="reviewStarGroup" role="radiogroup" aria-label="Pilih rating 1 sampai 5 bintang">
                                        <button type="button" class="star-rating-btn" data-star="1" aria-label="1 bintang"><i class="bi bi-star-fill"></i></button>
                                        <button type="button" class="star-rating-btn" data-star="2" aria-label="2 bintang"><i class="bi bi-star-fill"></i></button>
                                        <button type="button" class="star-rating-btn" data-star="3" aria-label="3 bintang"><i class="bi bi-star-fill"></i></button>
                                        <button type="button" class="star-rating-btn" data-star="4" aria-label="4 bintang"><i class="bi bi-star-fill"></i></button>
                                        <button type="button" class="star-rating-btn" data-star="5" aria-label="5 bintang"><i class="bi bi-star-fill"></i></button>
                                    </div>
                                    <span class="small text-accent fw-semibold" id="reviewStarLabel">Pilih bintang</span>
                                </div>
                            </div>

                            <div class="mb-2">
                                <textarea
                                    id="reviewCommentInput"
                                    class="form-control form-control-cinemi"
                                    rows="2"
                                    placeholder="Tulis pendapat Anda tentang film ini..."
                                ></textarea>
                            </div>

                            <div class="alert py-2 px-3 small d-none mb-2" id="reviewFeedbackBox"></div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-sm btn-accent px-3" id="btnSubmitReview">
                                    <i class="bi bi-send me-1"></i>Kirim Ulasan
                                </button>
                            </div>
                        </form>

                        <div id="reviewListContainer" class="d-flex flex-column gap-2">
                            <div class="text-center py-3 small text-secondary">Memuat ulasan...</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-favorit-card" id="modalBtnFavorit" data-film-id="">
                            <i class="bi bi-heart me-1"></i><span>Simpan ke Favorit</span>
                        </button>
                        <?php if ($isAdmin): ?>
                            <button type="button" class="btn btn-outline-info btn-sm" id="modalBtnAdminEdit">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm" id="modalBtnAdminDelete">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </button>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Login / Daftar (Desain 2 Kolom) -->
    <div class="modal fade modal-cinemi modal-auth-glass" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="row g-0">
                    <!-- Kolom Kiri: Panel Visual Sinema -->
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-4 auth-showcase-panel">
                        <div>
                            <div class="d-flex align-items-center gap-2 brand-logo mb-3">
                                <i class="bi bi-film text-accent"></i>
                                <span>Cine<span>Mi</span></span>
                            </div>
                            <span class="auth-showcase-badge mb-3">
                                <i class="bi bi-camera-reels"></i> Portal Sinema
                            </span>
                            <h4 class="fw-bold text-white mb-2">Selamat Datang Kembali</h4>
                            <p class="small text-secondary mb-0" style="line-height: 1.65;">
                                Simpan film &amp; artis favoritmu, jelajahi ribuan judul sinema, dan nikmati pengalaman menonton yang terorganisir.
                            </p>
                        </div>

                        <div class="pt-4 border-top border-secondary border-opacity-25">
                            <div class="d-flex align-items-center gap-2 small text-secondary mb-2">
                                <i class="bi bi-heart-fill text-accent"></i>
                                <span>Koleksi favorit tersinkronisasi ke akunmu</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <i class="bi bi-translate text-accent"></i>
                                <span>Terjemahan sinopsis instan Bahasa Indonesia</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Form Masuk / Daftar -->
                    <div class="col-lg-7 p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="auth-header-icon">
                                    <i class="bi bi-film"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title fw-bold text-white mb-0" id="authModalLabel">Akun CineMi</h5>
                                    <p class="small text-secondary mb-0">Simpan film &amp; artis favoritmu</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <ul class="nav nav-pills nav-fill nav-pills-cinemi mb-3 bg-dark bg-opacity-75 p-1 rounded-3 border border-secondary border-opacity-25" id="authTabNav" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-semibold" id="tab-login" data-bs-toggle="pill" data-bs-target="#pane-login" type="button" role="tab">
                                    Masuk
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold" id="tab-register" data-bs-toggle="pill" data-bs-target="#pane-register" type="button" role="tab">
                                    Daftar Akun
                                </button>
                            </li>
                        </ul>

                        <div class="alert alert-danger py-2 small d-none" id="authErrorBox"></div>
                        <div class="alert alert-success py-2 small d-none" id="authSuccessBox"></div>

                        <div class="tab-content" id="authTabContent">
                            <!-- Form Login -->
                            <div class="tab-pane fade show active" id="pane-login" role="tabpanel">
                                <form id="loginForm">
                                    <div class="mb-3">
                                        <label for="loginEmail" class="form-label small fw-semibold text-light">Email</label>
                                        <div class="input-group input-group-cinemi">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input type="email" inputmode="email" autocomplete="email" class="form-control form-control-cinemi" id="loginEmail" required placeholder="nama@email.com">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label for="loginPassword" class="form-label small fw-semibold text-light mb-0">Kata Sandi</label>
                                            <a href="#" class="forgot-pw-link" id="btnForgotPassword">Lupa kata sandi?</a>
                                        </div>
                                        <div class="input-group input-group-cinemi">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input type="password" autocomplete="current-password" class="form-control form-control-cinemi" id="loginPassword" required placeholder="Masukkan kata sandi">
                                            <button class="btn btn-toggle-pw" type="button" data-pw-target="loginPassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-accent w-100 py-2" id="btnSubmitLogin">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                                    </button>
                                </form>
                            </div>

                            <!-- Form Register -->
                            <div class="tab-pane fade" id="pane-register" role="tabpanel">
                                <form id="registerForm">
                                    <div class="mb-3">
                                        <label for="registerEmail" class="form-label small fw-semibold text-light">Email</label>
                                        <div class="input-group input-group-cinemi">
                                            <span class="input-group-text"><i class="bi bi-envelope-plus"></i></span>
                                            <input type="email" inputmode="email" autocomplete="email" class="form-control form-control-cinemi" id="registerEmail" required placeholder="nama@email.com">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="registerPassword" class="form-label small fw-semibold text-light">Kata Sandi</label>
                                        <div class="input-group input-group-cinemi">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input type="password" autocomplete="new-password" class="form-control form-control-cinemi" id="registerPassword" minlength="6" required placeholder="Minimal 6 karakter">
                                            <button class="btn btn-toggle-pw" type="button" data-pw-target="registerPassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-accent w-100 py-2" id="btnSubmitRegister">
                                        <i class="bi bi-person-check me-1"></i>Daftar &amp; Masuk
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Form Reset Kata Sandi -->
                        <div class="d-none" id="resetPasswordSection">
                            <div class="mb-3">
                                <h6 class="fw-bold text-white mb-1">
                                    <i class="bi bi-key text-accent me-1"></i>Reset Kata Sandi
                                </h6>
                                <p class="small text-secondary mb-0">Masukkan email terdaftar dan kata sandi baru Anda.</p>
                            </div>
                            <form id="resetPasswordForm">
                                <div class="mb-3">
                                    <label for="resetEmail" class="form-label small fw-semibold text-light">Email</label>
                                    <div class="input-group input-group-cinemi">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" inputmode="email" autocomplete="email" class="form-control form-control-cinemi" id="resetEmail" required placeholder="nama@email.com">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="resetNewPassword" class="form-label small fw-semibold text-light">Kata Sandi Baru</label>
                                    <div class="input-group input-group-cinemi">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password" autocomplete="new-password" class="form-control form-control-cinemi" id="resetNewPassword" minlength="6" required placeholder="Minimal 6 karakter">
                                        <button class="btn btn-toggle-pw" type="button" data-pw-target="resetNewPassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="resetConfirmPassword" class="form-label small fw-semibold text-light">Konfirmasi Kata Sandi</label>
                                    <div class="input-group input-group-cinemi">
                                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                        <input type="password" autocomplete="new-password" class="form-control form-control-cinemi" id="resetConfirmPassword" minlength="6" required placeholder="Ulangi kata sandi baru">
                                        <button class="btn btn-toggle-pw" type="button" data-pw-target="resetConfirmPassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-accent py-2" id="btnSubmitReset">
                                        <i class="bi bi-check2-circle me-1"></i>Simpan Kata Sandi
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary py-2" id="btnBackToLogin">
                                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Masuk
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Favorit Saya -->
    <div class="modal fade modal-cinemi" id="favoritModal" tabindex="-1" aria-labelledby="favoritModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-white" id="favoritModalLabel">
                        <i class="bi bi-heart-fill text-accent me-2"></i>Favorit Saya
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="favoritModalBody">
                    <div class="text-center py-4 text-secondary">
                        <span class="spinner-border spinner-border-sm me-2"></span>Memuat daftar favorit...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <?php if ($isAdmin): ?>
        <!-- Modal Edit Film Cepat (Khusus Admin) -->
        <div class="modal fade modal-cinemi" id="adminPortalModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-white" id="adminPortalModalTitle">Edit Film</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="adminPortalForm">
                        <div class="modal-body">
                            <input type="hidden" id="adminPortalFilmId" value="">
                            <div class="alert alert-danger py-2 small d-none" id="adminPortalError"></div>
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label for="adminPortalJudul" class="form-label small fw-semibold text-light">Judul Film</label>
                                    <input type="text" class="form-control form-control-cinemi" id="adminPortalJudul" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="adminPortalTahun" class="form-label small fw-semibold text-light">Tanggal Rilis</label>
                                    <input type="date" class="form-control form-control-cinemi" id="adminPortalTahun">
                                </div>
                                <div class="col-md-6">
                                    <label for="adminPortalRating" class="form-label small fw-semibold text-light">Rating (0 - 10)</label>
                                    <input type="number" step="0.1" min="0" max="10" class="form-control form-control-cinemi" id="adminPortalRating">
                                </div>
                                <div class="col-md-6">
                                    <label for="adminPortalVotes" class="form-label small fw-semibold text-light">Jumlah Suara</label>
                                    <input type="number" min="0" class="form-control form-control-cinemi" id="adminPortalVotes" value="0">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-light">Genre</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        <?php foreach ($genres as $g): ?>
                                            <div>
                                                <input type="checkbox" class="btn-check portal-admin-genre-cb" id="padm_g_<?= esc($g['id_genre']) ?>" value="<?= esc($g['id_genre']) ?>">
                                                <label class="genre-pill" for="padm_g_<?= esc($g['id_genre']) ?>"><?= esc($g['nama_genre']) ?></label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="adminPortalSinopsis" class="form-label small fw-semibold text-light">Sinopsis</label>
                                    <textarea class="form-control form-control-cinemi" id="adminPortalSinopsis" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-accent px-4" id="btnAdminPortalSave">
                                <i class="bi bi-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Bootstrap 5.3 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const isLoggedIn = <?= ! empty($isLoggedIn) ? 'true' : 'false' ?>;
            const favoriteIdSet = new Set(<?= json_encode(array_values($favoriteIds ?? [])) ?>.map(Number));
            const authLoginUrl = '<?= site_url('auth/login') ?>';
            const authRegisterUrl = '<?= site_url('auth/register') ?>';
            const authResetUrl = '<?= site_url('auth/reset-password') ?>';
            const favoritListUrl = '<?= site_url('favorit') ?>';
            const favoritToggleUrl = '<?= site_url('favorit/toggle') ?>';
            const posterProxyEndpoint = '<?= site_url('portal/poster') ?>';
            const ulasanBaseUrl = '<?= site_url('ulasan') ?>';
            const ulasanSimpanUrl = '<?= site_url('ulasan/simpan') ?>';
            const ulasanHapusBaseUrl = '<?= site_url('ulasan/hapus') ?>';

            // Cache terjemahan sinopsis per id_film
            const translationCache = new Map();
            let currentFilmId = '';
            let currentOriginalSynopsis = '';
            let showingTranslated = false;

            const detailModal = document.getElementById('filmDetailModal');
            const modalSinopsisEl = document.getElementById('modalSinopsis');
            const btnTranslate = document.getElementById('btnTranslateSynopsis');
            const translateStatus = document.getElementById('translateStatus');
            const modalPosterBox = document.getElementById('modalPosterBox');
            const modalBtnFavorit = document.getElementById('modalBtnFavorit');
            const navFavoritCount = document.getElementById('navFavoritCount');

            function syncFavoritButtonsUI(filmId) {
                const numericId = Number(filmId);
                const isFav = favoriteIdSet.has(numericId);

                document.querySelectorAll('.btn-toggle-favorit[data-film-id="' + numericId + '"]').forEach(function (btn) {
                    btn.classList.toggle('is-favorited', isFav);
                    btn.title = isFav ? 'Hapus dari Favorit' : 'Simpan ke Favorit';
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.className = 'bi ' + (isFav ? 'bi-heart-fill' : 'bi-heart');
                    }
                });

                if (modalBtnFavorit && Number(modalBtnFavorit.getAttribute('data-film-id')) === numericId) {
                    modalBtnFavorit.classList.toggle('is-favorited', isFav);
                    modalBtnFavorit.innerHTML = isFav
                        ? '<i class="bi bi-heart-fill me-1"></i><span>Tersimpan di Favorit</span>'
                        : '<i class="bi bi-heart me-1"></i><span>Simpan ke Favorit</span>';
                }

                if (navFavoritCount) {
                    navFavoritCount.textContent = favoriteIdSet.size;
                }
            }

            async function handleToggleFavorit(filmId) {
                if (!isLoggedIn) {
                    const authEl = document.getElementById('authModal');
                    if (authEl) bootstrap.Modal.getOrCreateInstance(authEl).show();
                    return;
                }

                const numericId = Number(filmId);
                if (!numericId) return;

                try {
                    const res = await fetch(favoritToggleUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ id_film: numericId })
                    });

                    if (res.status === 401) {
                        const authEl = document.getElementById('authModal');
                        if (authEl) bootstrap.Modal.getOrCreateInstance(authEl).show();
                        return;
                    }

                    const data = await res.json();
                    if (!res.ok) return;

                    if (data.is_favorit) {
                        favoriteIdSet.add(numericId);
                    } else {
                        favoriteIdSet.delete(numericId);
                    }
                    syncFavoritButtonsUI(numericId);
                } catch (_) {
                    // Abaikan kegagalan jaringan sementara
                }
            }

            document.addEventListener('click', function (e) {
                const favBtn = e.target.closest('.btn-toggle-favorit');
                if (favBtn) {
                    handleToggleFavorit(favBtn.getAttribute('data-film-id'));
                }
            });

            if (modalBtnFavorit) {
                modalBtnFavorit.addEventListener('click', function () {
                    handleToggleFavorit(modalBtnFavorit.getAttribute('data-film-id'));
                });
            }

            function updateTranslateButtonUI() {
                if (!btnTranslate) return;
                if (showingTranslated) {
                    btnTranslate.innerHTML = '<i class="bi bi-arrow-counterclockwise me-1"></i>Lihat Teks Asli';
                } else {
                    btnTranslate.innerHTML = '<i class="bi bi-translate me-1"></i>Terjemahkan ke Indonesia';
                }
            }

            async function translateTextToIndonesian(text) {
                try {
                    const url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl=id&dt=t&q=' + encodeURIComponent(text);
                    const res = await fetch(url);
                    if (res.ok) {
                        const data = await res.json();
                        if (Array.isArray(data) && Array.isArray(data[0])) {
                            const translated = data[0].map(item => item[0] || '').join('').trim();
                            if (translated) return translated;
                        }
                    }
                } catch (_) {
                    // Lanjut ke cadangan MyMemory
                }

                const fallbackUrl = 'https://api.mymemory.translated.net/get?q=' + encodeURIComponent(text) + '&langpair=en|id';
                const fallbackRes = await fetch(fallbackUrl);
                if (!fallbackRes.ok) {
                    throw new Error('Layanan terjemahan tidak merespons');
                }
                const fallbackData = await fallbackRes.json();
                const translatedText = fallbackData?.responseData?.translatedText;
                if (!translatedText) {
                    throw new Error('Hasil terjemahan kosong');
                }
                return translatedText;
            }

            async function fetchPosterFromProxy(title) {
                if (!title) return null;
                const cacheKey = 'cinestar_poster_v2_' + title.toLowerCase();
                try {
                    const cached = sessionStorage.getItem(cacheKey);
                    if (cached) {
                        return cached;
                    }
                } catch (_) {
                    // Abaikan jika sessionStorage tidak tersedia
                }

                try {
                    const url = posterProxyEndpoint + '?q=' + encodeURIComponent(title);
                    const res = await fetch(url);
                    if (!res.ok) return null;
                    const data = await res.json();
                    const posterUrl = data?.poster || '';
                    if (posterUrl) {
                        try {
                            sessionStorage.setItem(cacheKey, posterUrl);
                        } catch (_) {}
                        return posterUrl;
                    }
                    return null;
                } catch (_) {
                    return null;
                }
            }

            if (detailModal) {
                detailModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    currentFilmId = button.getAttribute('data-id') || '';
                    const filmTitle = button.getAttribute('data-judul') || '-';
                    const filmGradient = button.getAttribute('data-gradient') || 'linear-gradient(135deg, #131a2a 0%, #1e293b 100%)';
                    const filmIcon = button.getAttribute('data-icon') || 'bi-film';
                    currentOriginalSynopsis = button.getAttribute('data-sinopsis') || '-';
                    showingTranslated = false;

                    document.getElementById('filmDetailModalLabel').textContent = filmTitle;
                    document.getElementById('modalIdFilm').textContent = currentFilmId || '-';
                    document.getElementById('modalTahun').textContent = button.getAttribute('data-tahun') || '-';
                    document.getElementById('modalRating').textContent = button.getAttribute('data-rating') || '-';
                    document.getElementById('modalJumlahRating').textContent = button.getAttribute('data-jumlah-rating') || '0';
                    modalSinopsisEl.textContent = currentOriginalSynopsis;

                    if (modalBtnFavorit) {
                        modalBtnFavorit.setAttribute('data-film-id', currentFilmId);
                        syncFavoritButtonsUI(currentFilmId);
                    }

                    if (modalPosterBox) {
                        modalPosterBox.style.background = filmGradient;
                        modalPosterBox.innerHTML = '<div class="film-poster-pattern"></div><i class="bi ' + filmIcon + ' film-poster-icon"></i>';

                        const cardPoster = document.querySelector('.film-poster[data-poster-title="' + CSS.escape(filmTitle) + '"] .film-poster-img');
                        const applyModalPoster = function (src) {
                            if (!src) return;
                            const img = document.createElement('img');
                            img.src = src;
                            img.alt = 'Poster ' + filmTitle;
                            img.addEventListener('load', function () {
                                modalPosterBox.innerHTML = '';
                                modalPosterBox.appendChild(img);
                            });
                        };

                        if (cardPoster && cardPoster.src) {
                            applyModalPoster(cardPoster.src);
                        } else if (filmTitle && filmTitle !== '-') {
                            fetchPosterFromProxy(filmTitle).then(applyModalPoster);
                        }
                    }

                    if (translateStatus) {
                        translateStatus.classList.add('d-none');
                        translateStatus.textContent = '';
                    }
                    if (btnTranslate) {
                        btnTranslate.disabled = !currentOriginalSynopsis || currentOriginalSynopsis === 'Sinopsis belum tersedia.';
                        updateTranslateButtonUI();
                    }

                    const genreContainer = document.getElementById('modalGenres');
                    genreContainer.innerHTML = '';
                    const genresRaw = button.getAttribute('data-genres') || '';
                    const genres = genresRaw.split(',').map(s => s.trim()).filter(Boolean);

                    if (genres.length === 0) {
                        const badge = document.createElement('span');
                        badge.className = 'genre-tag';
                        badge.textContent = 'Umum';
                        genreContainer.appendChild(badge);
                    } else {
                        genres.forEach(function (name) {
                            const badge = document.createElement('span');
                            badge.className = 'genre-tag';
                            badge.textContent = name;
                            genreContainer.appendChild(badge);
                        });
                    }

                    loadFilmReviews(currentFilmId);

                    const modalAdminEdit = document.getElementById('modalBtnAdminEdit');
                    const modalAdminDel = document.getElementById('modalBtnAdminDelete');
                    if (modalAdminEdit) {
                        modalAdminEdit.dataset.id = currentFilmId;
                        modalAdminEdit.dataset.judul = filmTitle;
                        modalAdminEdit.dataset.tahun = button.getAttribute('data-tahun') || '';
                        modalAdminEdit.dataset.rating = button.getAttribute('data-rating') || '';
                        modalAdminEdit.dataset.votes = button.getAttribute('data-raw-votes') || '0';
                        modalAdminEdit.dataset.genres = button.getAttribute('data-genre-ids') || '';
                        modalAdminEdit.dataset.sinopsis = currentOriginalSynopsis === 'Sinopsis belum tersedia.' ? '' : currentOriginalSynopsis;
                    }
                    if (modalAdminDel) {
                        modalAdminDel.dataset.id = currentFilmId;
                        modalAdminDel.dataset.judul = filmTitle;
                    }
                });
            }

            if (btnTranslate) {
                btnTranslate.addEventListener('click', async function () {
                    if (!currentOriginalSynopsis || currentOriginalSynopsis === 'Sinopsis belum tersedia.') {
                        return;
                    }

                    if (showingTranslated) {
                        modalSinopsisEl.textContent = currentOriginalSynopsis;
                        showingTranslated = false;
                        updateTranslateButtonUI();
                        if (translateStatus) translateStatus.classList.add('d-none');
                        return;
                    }

                    if (translationCache.has(currentFilmId)) {
                        modalSinopsisEl.textContent = translationCache.get(currentFilmId);
                        showingTranslated = true;
                        updateTranslateButtonUI();
                        if (translateStatus) {
                            translateStatus.textContent = 'Menampilkan terjemahan Bahasa Indonesia.';
                            translateStatus.classList.remove('d-none', 'text-danger');
                            translateStatus.classList.add('text-info');
                        }
                        return;
                    }

                    btnTranslate.disabled = true;
                    btnTranslate.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menerjemahkan...';
                    if (translateStatus) translateStatus.classList.add('d-none');

                    try {
                        const translated = await translateTextToIndonesian(currentOriginalSynopsis);
                        translationCache.set(currentFilmId, translated);
                        modalSinopsisEl.textContent = translated;
                        showingTranslated = true;
                        if (translateStatus) {
                            translateStatus.textContent = 'Berhasil diterjemahkan ke Bahasa Indonesia.';
                            translateStatus.classList.remove('d-none', 'text-danger');
                            translateStatus.classList.add('text-info');
                        }
                    } catch (_) {
                        if (translateStatus) {
                            translateStatus.textContent = 'Gagal menerjemahkan sinopsis otomatis. Periksa koneksi internet Anda.';
                            translateStatus.classList.remove('d-none', 'text-info');
                            translateStatus.classList.add('text-danger');
                        }
                    } finally {
                        btnTranslate.disabled = false;
                        updateTranslateButtonUI();
                    }
                });
            }

            // Filter pill genre, urutkan & pencarian
            const filterForm = document.getElementById('filterForm');
            const searchInput = document.getElementById('searchInput');
            const genreInput = document.getElementById('genreInput');
            const urutHiddenInput = document.getElementById('urutHiddenInput');
            const sortSelect = document.getElementById('sortSelect');
            const genrePills = document.querySelectorAll('.genre-pill');
            const filmItems = document.querySelectorAll('.film-item');
            const emptyState = document.getElementById('emptyFilterState');

            if (sortSelect && filterForm) {
                sortSelect.addEventListener('change', function () {
                    if (urutHiddenInput) {
                        urutHiddenInput.value = sortSelect.value;
                    }
                    filterForm.submit();
                });
            }

            function applyQuickPageFilter() {
                if (filmItems.length === 0) return;

                const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                filmItems.forEach(function (item) {
                    const title = item.getAttribute('data-title') || '';
                    const synopsis = item.getAttribute('data-synopsis') || '';
                    const matchesQuery = query === '' || title.includes(query) || synopsis.includes(query);

                    if (matchesQuery) {
                        item.classList.remove('d-none');
                        visibleCount++;
                    } else {
                        item.classList.add('d-none');
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('d-none', visibleCount > 0);
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', applyQuickPageFilter);
            }

            genrePills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    const selected = pill.getAttribute('data-genre-id') || '';
                    if (genreInput) {
                        genreInput.value = selected;
                    }
                    if (filterForm) {
                        filterForm.submit();
                    }
                });
            });

            // Ambil poster untuk 12 film di halaman aktif melalui endpoint proxy lokal
            const posterContainers = Array.from(document.querySelectorAll('.film-poster[data-poster-title]'))
                .filter(el => !el.querySelector('.film-poster-img'));

            async function loadActivePagePosters() {
                const concurrency = 4;
                let index = 0;

                async function worker() {
                    while (index < posterContainers.length) {
                        const container = posterContainers[index++];
                        const title = (container.getAttribute('data-poster-title') || '').trim();
                        const posterUrl = await fetchPosterFromProxy(title);
                        if (!posterUrl) continue;

                        const img = document.createElement('img');
                        img.src = posterUrl;
                        img.alt = 'Poster ' + title;
                        img.className = 'film-poster-img';
                        img.loading = 'lazy';

                        img.addEventListener('load', function () {
                            const pattern = container.querySelector('.film-poster-pattern');
                            const icon = container.querySelector('.film-poster-icon');
                            if (pattern) pattern.classList.add('d-none');
                            if (icon) icon.classList.add('d-none');
                        });

                        img.addEventListener('error', function () {
                            img.remove();
                        });

                        container.prepend(img);
                    }
                }

                const workers = [];
                for (let i = 0; i < Math.min(concurrency, posterContainers.length); i++) {
                    workers.push(worker());
                }
                await Promise.all(workers);
            }

            if (posterContainers.length > 0) {
                loadActivePagePosters();
            }

            // Login, Register & Reset Kata Sandi
            const authModalEl = document.getElementById('authModal');
            const authTabNav = document.getElementById('authTabNav');
            const authTabContent = document.getElementById('authTabContent');
            const resetPasswordSection = document.getElementById('resetPasswordSection');
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const resetPasswordForm = document.getElementById('resetPasswordForm');
            const authErrorBox = document.getElementById('authErrorBox');
            const authSuccessBox = document.getElementById('authSuccessBox');
            const btnForgotPassword = document.getElementById('btnForgotPassword');
            const btnBackToLogin = document.getElementById('btnBackToLogin');
            const authTabs = document.querySelectorAll('#authModal button[data-bs-toggle="pill"]');

            function clearAuthNotices(keepSuccess) {
                if (authErrorBox) {
                    authErrorBox.textContent = '';
                    authErrorBox.classList.add('d-none');
                }
                if (!keepSuccess && authSuccessBox) {
                    authSuccessBox.textContent = '';
                    authSuccessBox.classList.add('d-none');
                }
            }

            function showAuthError(msg) {
                if (authSuccessBox) authSuccessBox.classList.add('d-none');
                if (!authErrorBox) return;
                authErrorBox.textContent = msg;
                authErrorBox.classList.remove('d-none');
            }

            function showAuthSuccess(msg) {
                if (authErrorBox) authErrorBox.classList.add('d-none');
                if (!authSuccessBox) return;
                authSuccessBox.textContent = msg;
                authSuccessBox.classList.remove('d-none');
            }

            function showResetView() {
                clearAuthNotices(false);
                if (authTabNav) authTabNav.classList.add('d-none');
                if (authTabContent) authTabContent.classList.add('d-none');
                if (resetPasswordSection) resetPasswordSection.classList.remove('d-none');

                const loginEmailVal = document.getElementById('loginEmail')?.value.trim() || '';
                const resetEmailInput = document.getElementById('resetEmail');
                if (resetEmailInput && loginEmailVal && !resetEmailInput.value) {
                    resetEmailInput.value = loginEmailVal;
                }
            }

            function showAuthTabsView(keepSuccess) {
                clearAuthNotices(keepSuccess);
                if (resetPasswordSection) resetPasswordSection.classList.add('d-none');
                if (authTabNav) authTabNav.classList.remove('d-none');
                if (authTabContent) authTabContent.classList.remove('d-none');

                const tabLoginBtn = document.getElementById('tab-login');
                if (tabLoginBtn) {
                    bootstrap.Tab.getOrCreateInstance(tabLoginBtn).show();
                }
            }

            if (authModalEl) {
                authModalEl.addEventListener('show.bs.modal', function () {
                    showAuthTabsView(false);
                });
            }

            authTabs.forEach(function (tabBtn) {
                tabBtn.addEventListener('shown.bs.tab', function () {
                    clearAuthNotices(false);
                });
            });

            if (btnForgotPassword) {
                btnForgotPassword.addEventListener('click', function (e) {
                    e.preventDefault();
                    showResetView();
                });
            }

            if (btnBackToLogin) {
                btnBackToLogin.addEventListener('click', function () {
                    showAuthTabsView(false);
                });
            }

            // Tombol tampilkan/sembunyikan kata sandi
            document.querySelectorAll('.btn-toggle-pw').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const targetId = btn.getAttribute('data-pw-target');
                    const input = targetId ? document.getElementById(targetId) : null;
                    if (!input) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.className = 'bi ' + (isHidden ? 'bi-eye-slash' : 'bi-eye');
                    }
                });
            });

            async function submitAuth(url, payload, buttonEl) {
                clearAuthNotices(false);
                const originalHtml = buttonEl.innerHTML;
                buttonEl.disabled = true;
                buttonEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        showAuthError(data.message || 'Autentikasi gagal. Periksa kembali email dan kata sandi Anda.');
                        buttonEl.disabled = false;
                        buttonEl.innerHTML = originalHtml;
                        return;
                    }
                    window.location.reload();
                } catch (_) {
                    showAuthError('Terjadi kesalahan koneksi. Silakan coba lagi.');
                    buttonEl.disabled = false;
                    buttonEl.innerHTML = originalHtml;
                }
            }

            if (loginForm) {
                loginForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitAuth(
                        authLoginUrl,
                        {
                            username: document.getElementById('loginEmail').value.trim(),
                            password: document.getElementById('loginPassword').value
                        },
                        document.getElementById('btnSubmitLogin')
                    );
                });
            }

            if (registerForm) {
                registerForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitAuth(
                        authRegisterUrl,
                        {
                            username: document.getElementById('registerEmail').value.trim(),
                            password: document.getElementById('registerPassword').value
                        },
                        document.getElementById('btnSubmitRegister')
                    );
                });
            }

            if (resetPasswordForm) {
                resetPasswordForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    clearAuthNotices(false);

                    const email = document.getElementById('resetEmail').value.trim();
                    const newPassword = document.getElementById('resetNewPassword').value;
                    const confirmPassword = document.getElementById('resetConfirmPassword').value;
                    const btnSubmit = document.getElementById('btnSubmitReset');

                    if (newPassword !== confirmPassword) {
                        showAuthError('Kata sandi baru dan konfirmasi kata sandi tidak cocok.');
                        return;
                    }

                    const originalHtml = btnSubmit.innerHTML;
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

                    try {
                        const res = await fetch(authResetUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                email: email,
                                password: newPassword,
                                confirm_password: confirmPassword
                            })
                        });
                        const data = await res.json();

                        if (!res.ok) {
                            showAuthError(data.message || 'Gagal memperbarui kata sandi.');
                            btnSubmit.disabled = false;
                            btnSubmit.innerHTML = originalHtml;
                            return;
                        }

                        document.getElementById('resetNewPassword').value = '';
                        document.getElementById('resetConfirmPassword').value = '';
                        const loginEmailEl = document.getElementById('loginEmail');
                        if (loginEmailEl) {
                            loginEmailEl.value = email;
                        }

                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = originalHtml;
                        showAuthTabsView(true);
                        showAuthSuccess(data.message || 'Kata sandi berhasil diperbarui. Silakan masuk.');
                    } catch (_) {
                        showAuthError('Terjadi kesalahan koneksi. Silakan coba lagi.');
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = originalHtml;
                    }
                });
            }

            // Modal Favorit Saya
            const btnNavFavorit = document.getElementById('btnNavFavorit');
            const favoritModalEl = document.getElementById('favoritModal');
            const favoritModalBody = document.getElementById('favoritModalBody');

            function escapeHtml(str) {
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            async function loadFavoritList() {
                if (!favoritModalBody) return;
                favoritModalBody.innerHTML = '<div class="text-center py-4 text-secondary"><span class="spinner-border spinner-border-sm me-2"></span>Memuat daftar favorit...</div>';

                try {
                    const res = await fetch(favoritListUrl, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    const items = data.data || [];

                    if (items.length === 0) {
                        favoritModalBody.innerHTML = '<div class="text-center py-4 text-secondary"><i class="bi bi-heart fs-1 d-block mb-2"></i>Belum ada film favorit yang disimpan.</div>';
                        return;
                    }

                    const listEl = document.createElement('div');
                    listEl.className = 'list-group list-group-flush';

                    items.forEach(function (film) {
                        const row = document.createElement('div');
                        row.className = 'list-group-item bg-transparent text-light border-secondary border-opacity-25 d-flex justify-content-between align-items-center gap-3 px-0 py-3';

                        const info = document.createElement('div');
                        const genresText = Array.isArray(film.genres) && film.genres.length > 0 ? film.genres.join(', ') : 'Umum';
                        info.innerHTML =
                            '<div class="fw-bold text-white">' + escapeHtml(film.judul || '-') + '</div>' +
                            '<div class="small text-secondary">' +
                            '<span class="text-accent fw-semibold">' + escapeHtml(film.tahun_rilis || '-') + '</span> &bull; ' +
                            '<span><i class="bi bi-star-fill text-accent me-1"></i>' + escapeHtml(film.rating || '-') + '</span> &bull; ' +
                            escapeHtml(genresText) +
                            '</div>';

                        const actions = document.createElement('div');
                        actions.className = 'd-flex gap-2 flex-shrink-0';

                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'btn btn-sm btn-outline-danger';
                        removeBtn.innerHTML = '<i class="bi bi-trash me-1"></i>Hapus';
                        removeBtn.addEventListener('click', async function () {
                            await handleToggleFavorit(film.id_film);
                            loadFavoritList();
                        });

                        actions.appendChild(removeBtn);
                        row.appendChild(info);
                        row.appendChild(actions);
                        listEl.appendChild(row);
                    });

                    favoritModalBody.innerHTML = '';
                    favoritModalBody.appendChild(listEl);
                } catch (_) {
                    favoritModalBody.innerHTML = '<div class="text-center py-4 text-danger">Gagal memuat daftar favorit.</div>';
                }
            }

            if (btnNavFavorit) {
                btnNavFavorit.addEventListener('click', function () {
                    if (!isLoggedIn) {
                        if (authModalEl) bootstrap.Modal.getOrCreateInstance(authModalEl).show();
                        return;
                    }
                    if (favoritModalEl) {
                        bootstrap.Modal.getOrCreateInstance(favoritModalEl).show();
                        loadFavoritList();
                    }
                });
            }

            // Ulasan & Rating Pengguna di Modal Detail Film
            const reviewForm = document.getElementById('reviewForm');
            const reviewStarButtons = document.querySelectorAll('#reviewStarGroup .star-rating-btn');
            const reviewStarLabel = document.getElementById('reviewStarLabel');
            const reviewCommentInput = document.getElementById('reviewCommentInput');
            const reviewFeedbackBox = document.getElementById('reviewFeedbackBox');
            const reviewListContainer = document.getElementById('reviewListContainer');
            const userReviewAvg = document.getElementById('userReviewAvg');
            const userReviewCount = document.getElementById('userReviewCount');
            const btnSubmitReview = document.getElementById('btnSubmitReview');
            let selectedReviewRating = 0;

            function setReviewStars(rating) {
                selectedReviewRating = Number(rating) || 0;
                reviewStarButtons.forEach(function (btn) {
                    const starVal = Number(btn.getAttribute('data-star'));
                    btn.classList.toggle('active', starVal <= selectedReviewRating);
                });
                if (reviewStarLabel) {
                    reviewStarLabel.textContent = selectedReviewRating > 0
                        ? selectedReviewRating + ' / 5 Bintang'
                        : 'Pilih bintang';
                }
            }

            function clearReviewFeedback() {
                if (!reviewFeedbackBox) return;
                reviewFeedbackBox.textContent = '';
                reviewFeedbackBox.className = 'alert py-2 px-3 small d-none mb-2';
            }

            function showReviewFeedback(msg, type) {
                if (!reviewFeedbackBox) return;
                reviewFeedbackBox.textContent = msg;
                reviewFeedbackBox.className = 'alert py-2 px-3 small mb-2 ' + (type === 'success' ? 'alert-success' : 'alert-danger');
            }

            reviewStarButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    setReviewStars(btn.getAttribute('data-star'));
                });
            });

            function renderStarsHtml(rating) {
                let html = '';
                for (let i = 1; i <= 5; i++) {
                    html += i <= rating
                        ? '<i class="bi bi-star-fill text-accent"></i>'
                        : '<i class="bi bi-star text-secondary opacity-50"></i>';
                }
                return html;
            }

            async function loadFilmReviews(filmId) {
                if (!filmId || !reviewListContainer) return;
                clearReviewFeedback();
                setReviewStars(0);
                if (reviewCommentInput) reviewCommentInput.value = '';
                if (btnSubmitReview) btnSubmitReview.innerHTML = '<i class="bi bi-send me-1"></i>Kirim Ulasan';
                reviewListContainer.innerHTML = '<div class="text-center py-3 small text-secondary"><span class="spinner-border spinner-border-sm me-2"></span>Memuat ulasan...</div>';

                try {
                    const res = await fetch(ulasanBaseUrl + '/' + encodeURIComponent(filmId), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    const reviews = data.data || [];

                    if (userReviewAvg) userReviewAvg.textContent = Number(data.average_rating || 0).toFixed(1);
                    if (userReviewCount) userReviewCount.textContent = data.total || 0;

                    if (data.my_review) {
                        setReviewStars(data.my_review.rating);
                        if (reviewCommentInput) reviewCommentInput.value = data.my_review.komentar || '';
                        if (btnSubmitReview) btnSubmitReview.innerHTML = '<i class="bi bi-pencil-square me-1"></i>Perbarui Ulasan';
                    }

                    if (reviews.length === 0) {
                        reviewListContainer.innerHTML = '<div class="text-center py-3 small text-secondary">Belum ada ulasan pengguna. Jadilah yang pertama mengulas!</div>';
                        return;
                    }

                    reviewListContainer.innerHTML = '';
                    reviews.forEach(function (rev) {
                        const item = document.createElement('div');
                        item.className = 'review-item';

                        const header = document.createElement('div');
                        header.className = 'd-flex justify-content-between align-items-start gap-2 mb-1';

                        const left = document.createElement('div');
                        left.innerHTML =
                            '<div class="fw-semibold text-white small">' +
                            escapeHtml(rev.username || 'Pengguna') +
                            (rev.is_mine ? ' <span class="badge rounded-pill text-bg-secondary ms-1">Anda</span>' : '') +
                            '</div>' +
                            '<div class="small d-flex align-items-center gap-1 mt-1">' + renderStarsHtml(Number(rev.rating || 0)) + '</div>';

                        const right = document.createElement('div');
                        right.className = 'd-flex align-items-center gap-2';

                        const dateSpan = document.createElement('span');
                        dateSpan.className = 'small text-secondary';
                        dateSpan.textContent = (rev.created_at || '').slice(0, 10);
                        right.appendChild(dateSpan);

                        if (rev.is_mine) {
                            const delBtn = document.createElement('button');
                            delBtn.type = 'button';
                            delBtn.className = 'btn btn-sm btn-outline-danger py-0 px-2';
                            delBtn.title = 'Hapus ulasan saya';
                            delBtn.innerHTML = '<i class="bi bi-trash"></i>';
                            delBtn.addEventListener('click', async function () {
                                await deleteMyReview(rev.id, filmId);
                            });
                            right.appendChild(delBtn);
                        }

                        const commentEl = document.createElement('p');
                        commentEl.className = 'small text-light-emphasis mb-0 mt-2';
                        commentEl.textContent = rev.komentar || '';

                        header.appendChild(left);
                        header.appendChild(right);
                        item.appendChild(header);
                        item.appendChild(commentEl);
                        reviewListContainer.appendChild(item);
                    });
                } catch (_) {
                    reviewListContainer.innerHTML = '<div class="text-center py-3 small text-danger">Gagal memuat ulasan pengguna.</div>';
                }
            }

            async function deleteMyReview(ulasanId, filmId) {
                clearReviewFeedback();
                try {
                    const res = await fetch(ulasanHapusBaseUrl + '/' + encodeURIComponent(ulasanId), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        showReviewFeedback(data.message || 'Gagal menghapus ulasan.', 'error');
                        return;
                    }
                    await loadFilmReviews(filmId);
                    showReviewFeedback(data.message || 'Ulasan berhasil dihapus.', 'success');
                } catch (_) {
                    showReviewFeedback('Terjadi kesalahan koneksi saat menghapus ulasan.', 'error');
                }
            }

            if (reviewForm) {
                reviewForm.addEventListener('submit', async function (e) {
                    e.preventDefault();
                    clearReviewFeedback();

                    if (!isLoggedIn) {
                        if (authModalEl) bootstrap.Modal.getOrCreateInstance(authModalEl).show();
                        return;
                    }

                    const komentar = reviewCommentInput ? reviewCommentInput.value.trim() : '';
                    if (selectedReviewRating < 1 || selectedReviewRating > 5) {
                        showReviewFeedback('Silakan pilih rating 1 sampai 5 bintang terlebih dahulu.', 'error');
                        return;
                    }
                    if (!komentar) {
                        showReviewFeedback('Komentar ulasan tidak boleh kosong.', 'error');
                        return;
                    }

                    const originalHtml = btnSubmitReview.innerHTML;
                    btnSubmitReview.disabled = true;
                    btnSubmitReview.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengirim...';

                    try {
                        const res = await fetch(ulasanSimpanUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                id_film: Number(currentFilmId),
                                rating: selectedReviewRating,
                                komentar: komentar
                            })
                        });

                        if (res.status === 401) {
                            btnSubmitReview.disabled = false;
                            btnSubmitReview.innerHTML = originalHtml;
                            if (authModalEl) bootstrap.Modal.getOrCreateInstance(authModalEl).show();
                            return;
                        }

                        const data = await res.json();
                        if (!res.ok) {
                            showReviewFeedback(data.message || 'Gagal menyimpan ulasan.', 'error');
                            btnSubmitReview.disabled = false;
                            btnSubmitReview.innerHTML = originalHtml;
                            return;
                        }

                        btnSubmitReview.disabled = false;
                        await loadFilmReviews(currentFilmId);
                        showReviewFeedback(data.message || 'Ulasan berhasil disimpan.', 'success');
                    } catch (_) {
                        showReviewFeedback('Terjadi kesalahan koneksi. Silakan coba lagi.', 'error');
                        btnSubmitReview.disabled = false;
                        btnSubmitReview.innerHTML = originalHtml;
                    }
                });
            }

            <?php if ($isAdmin): ?>
            // Aksi Edit & Hapus Cepat Khusus Admin di Portal
            const adminPortalModalEl = document.getElementById('adminPortalModal');
            const adminPortalModal = adminPortalModalEl ? bootstrap.Modal.getOrCreateInstance(adminPortalModalEl) : null;
            const adminPortalForm = document.getElementById('adminPortalForm');
            const adminPortalError = document.getElementById('adminPortalError');
            const adminUpdateBaseUrl = '<?= site_url('admin/film/update') ?>';
            const adminHapusBaseUrl = '<?= site_url('admin/film/hapus') ?>';

            function openPortalAdminEdit(sourceEl) {
                if (!sourceEl || !adminPortalModal) return;
                if (adminPortalError) adminPortalError.classList.add('d-none');

                const id = sourceEl.dataset.id || '';
                document.getElementById('adminPortalModalTitle').textContent = 'Edit Film #' + id;
                document.getElementById('adminPortalFilmId').value = id;
                document.getElementById('adminPortalJudul').value = sourceEl.dataset.judul || '';
                document.getElementById('adminPortalTahun').value = (sourceEl.dataset.tahun || '') === '-' ? '' : (sourceEl.dataset.tahun || '');
                document.getElementById('adminPortalRating').value = (sourceEl.dataset.rating || '') === '-' ? '' : (sourceEl.dataset.rating || '');
                document.getElementById('adminPortalVotes').value = sourceEl.dataset.votes || '0';
                document.getElementById('adminPortalSinopsis').value = sourceEl.dataset.sinopsis || '';

                const gIds = (sourceEl.dataset.genres || '').split(',').filter(Boolean);
                document.querySelectorAll('.portal-admin-genre-cb').forEach(cb => {
                    cb.checked = gIds.includes(cb.value);
                });

                if (detailModal) {
                    const inst = bootstrap.Modal.getInstance(detailModal);
                    if (inst) inst.hide();
                }
                adminPortalModal.show();
            }

            async function executePortalAdminDelete(id, judul) {
                if (!id) return;
                if (!confirm('Hapus film "' + judul + '" beserta seluruh relasinya?')) return;

                try {
                    const res = await fetch(adminHapusBaseUrl + '/' + encodeURIComponent(id), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        window.location.reload();
                    } else {
                        const data = await res.json().catch(() => ({}));
                        alert(data.message || 'Gagal menghapus film.');
                    }
                } catch (_) {
                    alert('Terjadi kesalahan koneksi.');
                }
            }

            document.querySelectorAll('.btn-admin-edit').forEach(btn => {
                btn.addEventListener('click', () => openPortalAdminEdit(btn));
            });

            document.querySelectorAll('.btn-admin-delete').forEach(btn => {
                btn.addEventListener('click', () => executePortalAdminDelete(btn.dataset.id, btn.dataset.judul));
            });

            document.getElementById('modalBtnAdminEdit')?.addEventListener('click', function () {
                openPortalAdminEdit(this);
            });

            document.getElementById('modalBtnAdminDelete')?.addEventListener('click', function () {
                executePortalAdminDelete(this.dataset.id, this.dataset.judul);
            });

            adminPortalForm?.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (adminPortalError) adminPortalError.classList.add('d-none');

                const id = document.getElementById('adminPortalFilmId').value;
                const genreIds = Array.from(document.querySelectorAll('.portal-admin-genre-cb:checked')).map(cb => cb.value);
                const btnSave = document.getElementById('btnAdminPortalSave');
                const origHtml = btnSave.innerHTML;
                btnSave.disabled = true;
                btnSave.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';

                try {
                    const res = await fetch(adminUpdateBaseUrl + '/' + encodeURIComponent(id), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            judul: document.getElementById('adminPortalJudul').value.trim(),
                            tahun_rilis: document.getElementById('adminPortalTahun').value,
                            rating: document.getElementById('adminPortalRating').value,
                            jumlah_rating: document.getElementById('adminPortalVotes').value,
                            sinopsis: document.getElementById('adminPortalSinopsis').value.trim(),
                            genres: genreIds
                        })
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        if (adminPortalError) {
                            adminPortalError.textContent = data.message || 'Gagal memperbarui film.';
                            adminPortalError.classList.remove('d-none');
                        }
                        btnSave.disabled = false;
                        btnSave.innerHTML = origHtml;
                        return;
                    }
                    window.location.reload();
                } catch (_) {
                    if (adminPortalError) {
                        adminPortalError.textContent = 'Terjadi kesalahan koneksi.';
                        adminPortalError.classList.remove('d-none');
                    }
                    btnSave.disabled = false;
                    btnSave.innerHTML = origHtml;
                }
            });
            <?php endif; ?>
        })();
    </script>
</body>
</html>
