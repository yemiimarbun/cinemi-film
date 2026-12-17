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

/**
 * Konversi URI paginasi CI4 menjadi URL relatif agar aman di balik reverse proxy / ngrok.
 */
function toRelativePageUrl(string $uri): string
{
    $path  = parse_url($uri, PHP_URL_PATH) ?: '/';
    $query = parse_url($uri, PHP_URL_QUERY);

    return $query ? ($path . '?' . $query) : $path;
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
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
            color-scheme: dark;
            --cinemi-bg: #12080A;
            --cinemi-surface: #1C0F12;
            --cinemi-surface-hover: #261418;
            --cinemi-maroon: #3A1014;
            --cinemi-glass-bg: rgba(28, 15, 18, 0.88);
            --cinemi-glass-hover: rgba(38, 20, 24, 0.96);
            --cinemi-glass-border: rgba(245, 196, 81, 0.2);
            --cinemi-accent: #F5C451;
            --cinemi-accent-end: #FFD97D;
            --cinemi-accent-dark: #1B0D0F;
            --cinemi-accent-gradient: linear-gradient(135deg, #F5C451 0%, #FFD97D 100%);
            --cinemi-accent-soft: rgba(245, 196, 81, 0.14);
            --cinemi-text-main: #FFF7E6;
            --cinemi-text-muted: #cbbba8;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--cinemi-bg);
            background-image:
                radial-gradient(circle at 12% 15%, rgba(58, 16, 20, 0.55), transparent 45%),
                radial-gradient(circle at 88% 18%, rgba(245, 196, 81, 0.08), transparent 40%),
                radial-gradient(circle at 50% 92%, rgba(58, 16, 20, 0.4), transparent 48%);
            background-attachment: fixed;
            color: var(--cinemi-text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Bilah Navigasi (Cinema Marquee) */
        .navbar-cinemi {
            background: rgba(18, 8, 10, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(245, 196, 81, 0.22);
        }

        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.03em;
            font-size: 1.45rem;
            color: var(--cinemi-text-main);
        }

        .brand-logo span {
            color: var(--cinemi-accent);
        }

        .text-accent {
            color: var(--cinemi-accent) !important;
        }

        .text-accent-gradient {
            color: #F5C451;
            text-shadow: 0 0 14px rgba(245, 196, 81, 0.35);
        }

        .btn-accent {
            background-color: #F5C451;
            background-image: var(--cinemi-accent-gradient);
            border: none;
            color: var(--cinemi-accent-dark);
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(245, 196, 81, 0.24);
            transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-accent:hover,
        .btn-accent:focus {
            background-color: #FFD97D;
            background-image: var(--cinemi-accent-gradient);
            filter: brightness(1.06);
            box-shadow: 0 8px 24px rgba(245, 196, 81, 0.42);
            color: var(--cinemi-accent-dark);
        }

        .btn-outline-accent {
            border-color: rgba(245, 196, 81, 0.5);
            color: var(--cinemi-accent-end);
            font-weight: 600;
        }

        .btn-outline-accent:hover {
            background: var(--cinemi-accent-gradient);
            border-color: transparent;
            box-shadow: 0 4px 16px rgba(245, 196, 81, 0.3);
            color: var(--cinemi-accent-dark);
        }

        /* Hero Cinema Marquee + Bingkai Lampu Bohlam Emas 4 Sisi */
        @keyframes marqueePulse {
            0%, 100% {
                opacity: 0.72;
                box-shadow: 0 0 5px rgba(245, 196, 81, 0.55);
            }
            50% {
                opacity: 1;
                box-shadow: 0 0 11px rgba(255, 217, 125, 0.95), 0 0 4px rgba(245, 196, 81, 0.95);
            }
        }

        .hero-cinemi {
            background: linear-gradient(180deg, rgba(74, 16, 22, 0.55) 0%, transparent 100%);
            border-bottom: 1px solid var(--cinemi-glass-border);
            padding: 1.75rem 0 1.75rem;
        }

        .marquee-hero-box {
            position: relative;
            background: linear-gradient(145deg, #4A1016 0%, #310B0F 52%, #22090C 100%);
            border: 1px solid rgba(245, 196, 81, 0.34);
            border-radius: 1.35rem;
            padding: 2.15rem 2.25rem;
            box-shadow:
                0 22px 48px rgba(0, 0, 0, 0.6),
                0 0 34px rgba(245, 196, 81, 0.16),
                inset 0 0 28px rgba(0, 0, 0, 0.35);
        }

        .marquee-track-h,
        .marquee-track-v {
            position: absolute;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            pointer-events: none;
        }

        .marquee-track-h {
            left: 14px;
            right: 14px;
            height: 10px;
        }

        .marquee-track-top {
            top: 10px;
        }

        .marquee-track-bottom {
            bottom: 10px;
        }

        .marquee-track-v {
            top: 32px;
            bottom: 32px;
            width: 10px;
            flex-direction: column;
        }

        .marquee-track-left {
            left: 10px;
        }

        .marquee-track-right {
            right: 10px;
        }

        .marquee-bulb {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: radial-gradient(circle, #FFF7E6 0%, #FFD97D 55%, #F5C451 100%);
            animation: marqueePulse 3.4s ease-in-out infinite;
            flex-shrink: 0;
        }

        @media (max-width: 767px) {
            .marquee-hero-box {
                padding: 1.45rem 1.35rem;
                border-radius: 1.15rem;
            }

            .marquee-track-h {
                left: 11px;
                right: 11px;
            }

            .marquee-track-top {
                top: 8px;
            }

            .marquee-track-bottom {
                bottom: 8px;
            }

            .marquee-track-v {
                top: 24px;
                bottom: 24px;
            }

            .marquee-track-left {
                left: 7px;
            }

            .marquee-track-right {
                right: 7px;
            }

            .marquee-bulb {
                width: 5px;
                height: 5px;
            }

            .search-panel {
                padding: 0.85rem;
            }

            .genre-pill-bar {
                flex-wrap: nowrap !important;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                padding-bottom: 2px;
            }

            .genre-pill-bar::-webkit-scrollbar {
                display: none;
            }

            .genre-pill-bar .genre-pill {
                flex: 0 0 auto;
                white-space: nowrap;
            }
        }

        .search-addon-cinemi {
            background-color: #240E11;
            border: 1px solid rgba(245, 196, 81, 0.22);
            border-right: 0;
            color: var(--cinemi-accent);
        }

        .search-panel {
            position: relative;
            z-index: 2;
            background: rgba(18, 8, 10, 0.72);
            border: 1px solid rgba(245, 196, 81, 0.22);
            border-radius: 1rem;
            padding: 1rem 1.15rem;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
        }

        .form-control-cinemi {
            background-color: rgba(18, 8, 10, 0.85);
            border: 1px solid rgba(245, 196, 81, 0.22);
            color: var(--cinemi-text-main);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control-cinemi:focus {
            background-color: rgba(18, 8, 10, 0.96);
            border-color: var(--cinemi-accent);
            box-shadow: 0 0 0 0.22rem rgba(245, 196, 81, 0.22);
            color: #fff;
        }

        .form-select-cinemi {
            background-color: var(--cinemi-surface);
            border: 1px solid rgba(245, 196, 81, 0.24);
            color: var(--cinemi-text-main);
            border-radius: 0.65rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-select-cinemi:focus {
            background-color: var(--cinemi-surface-hover);
            border-color: var(--cinemi-accent);
            box-shadow: 0 0 0 0.22rem rgba(245, 196, 81, 0.22);
            color: #fff;
        }

        .form-select-cinemi option {
            background-color: #1C0F12;
            color: #FFF7E6;
        }

        .genre-pill,
        .admin-genre-pill {
            border: 1px solid rgba(245, 196, 81, 0.22);
            background: rgba(255, 247, 230, 0.04);
            color: #e6d8c3;
            font-size: 0.8rem;
            font-weight: 500;
            padding: 0.36rem 0.85rem;
            border-radius: 999px;
            transition: all 0.2s ease;
            cursor: pointer;
            user-select: none;
        }

        .genre-pill:hover,
        .admin-genre-pill:hover {
            border-color: var(--cinemi-accent);
            color: var(--cinemi-accent-end);
            background: var(--cinemi-accent-soft);
        }

        .genre-pill.active,
        .portal-admin-genre-cb:checked + .admin-genre-pill {
            background-color: #F5C451;
            background-image: var(--cinemi-accent-gradient);
            color: var(--cinemi-accent-dark);
            border-color: transparent;
            font-weight: 700;
            box-shadow: 0 4px 16px rgba(245, 196, 81, 0.32);
        }

        /* Kartu Film (Bersih & Nyaman Dibaca) */
        .film-card {
            background: var(--cinemi-surface);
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
            background: var(--cinemi-surface-hover);
            border-color: rgba(245, 196, 81, 0.55);
            box-shadow: 0 18px 34px rgba(0, 0, 0, 0.5);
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
            background: linear-gradient(180deg, rgba(18, 8, 10, 0.14) 0%, rgba(18, 8, 10, 0.92) 100%);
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
            color: rgba(255, 247, 230, 0.18);
            pointer-events: none;
        }

        .rating-badge {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: rgba(18, 8, 10, 0.88);
            border: 1px solid rgba(245, 196, 81, 0.35);
            color: var(--cinemi-text-main);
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
            background: linear-gradient(135deg, #5a181e 0%, #3A1014 100%);
            border: 1px solid rgba(245, 196, 81, 0.38);
            color: #FFD97D;
            font-weight: 700;
            font-size: 0.74rem;
            padding: 0.22rem 0.52rem;
            border-radius: 0.45rem;
            z-index: 2;
        }

        .genre-tag {
            background: rgba(255, 247, 230, 0.05);
            border: 1px solid rgba(245, 196, 81, 0.18);
            color: #e6d8c3;
            font-size: 0.72rem;
            padding: 0.18rem 0.55rem;
            border-radius: 0.4rem;
        }

        .btn-favorit-card {
            border: 1px solid rgba(245, 196, 81, 0.24);
            background: rgba(255, 247, 230, 0.04);
            color: #e6d8c3;
            transition: all 0.2s ease;
        }

        .btn-favorit-card:hover {
            border-color: var(--cinemi-accent);
            color: var(--cinemi-accent-end);
            background: var(--cinemi-accent-soft);
        }

        .btn-favorit-card.is-favorited {
            border-color: rgba(245, 196, 81, 0.7);
            background: var(--cinemi-accent-soft);
            color: var(--cinemi-accent);
        }

        /* Bagian Artis */
        .artist-section {
            background: linear-gradient(180deg, rgba(58, 16, 20, 0.22) 0%, var(--cinemi-bg) 100%);
            border-top: 1px solid var(--cinemi-glass-border);
        }

        .artist-card {
            background: var(--cinemi-surface);
            border: 1px solid var(--cinemi-glass-border);
            border-radius: 1rem;
            padding: 1.25rem;
            height: 100%;
            transition: transform 0.22s ease, border-color 0.22s ease, background-color 0.22s ease;
            cursor: pointer;
        }

        .artist-card:hover {
            transform: translateY(-4px);
            border-color: rgba(245, 196, 81, 0.5);
            background: var(--cinemi-surface-hover);
        }

        .cast-clickable {
            cursor: pointer;
            transition: border-color 0.18s ease, background-color 0.18s ease, transform 0.18s ease;
        }

        .cast-clickable:hover {
            border-color: var(--cinemi-accent);
            background: rgba(245, 196, 81, 0.12);
            transform: translateY(-2px);
        }

        .cast-scroll-box {
            max-height: 280px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 4px;
            scrollbar-width: thin;
            scrollbar-color: rgba(245, 196, 81, 0.55) rgba(255, 247, 230, 0.04);
        }

        .cast-scroll-box::-webkit-scrollbar {
            width: 6px;
        }

        .cast-scroll-box::-webkit-scrollbar-track {
            background: rgba(255, 247, 230, 0.04);
            border-radius: 999px;
        }

        .cast-scroll-box::-webkit-scrollbar-thumb {
            background: rgba(245, 196, 81, 0.5);
            border-radius: 999px;
        }

        .cast-scroll-box::-webkit-scrollbar-thumb:hover {
            background: var(--cinemi-accent);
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

        /* Modal (Cinema Marquee) */
        .modal-cinemi .modal-content {
            background: rgba(28, 15, 18, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(245, 196, 81, 0.25);
            border-radius: 1.15rem;
            box-shadow: 0 26px 56px rgba(0, 0, 0, 0.68);
        }

        .modal-auth-glass .modal-content {
            background: rgba(28, 15, 18, 0.95);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(245, 196, 81, 0.3);
            box-shadow: 0 26px 56px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 247, 230, 0.04) inset;
            border-radius: 1.25rem;
            overflow: hidden;
        }

        .auth-showcase-panel {
            background:
                radial-gradient(circle at 20% 20%, rgba(245, 196, 81, 0.24), transparent 55%),
                radial-gradient(circle at 85% 85%, rgba(58, 16, 20, 0.65), transparent 50%),
                linear-gradient(160deg, #2b0c10 0%, #1C0F12 100%);
            border-right: 1px solid var(--cinemi-glass-border);
            position: relative;
        }

        .auth-showcase-badge {
            background: rgba(245, 196, 81, 0.14);
            border: 1px solid rgba(245, 196, 81, 0.38);
            color: var(--cinemi-accent-end);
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
            border: 1px solid rgba(245, 196, 81, 0.38);
            color: var(--cinemi-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .input-group-cinemi .input-group-text {
            background-color: rgba(18, 8, 10, 0.85);
            border-color: rgba(245, 196, 81, 0.2);
            color: #cbbba8;
        }

        .input-group-cinemi .btn-toggle-pw {
            background-color: rgba(18, 8, 10, 0.85);
            border: 1px solid rgba(245, 196, 81, 0.2);
            border-left: 0;
            color: #cbbba8;
        }

        .input-group-cinemi .btn-toggle-pw:hover {
            color: var(--cinemi-accent);
        }

        .input-group-cinemi:focus-within .input-group-text,
        .input-group-cinemi:focus-within .btn-toggle-pw {
            border-color: var(--cinemi-accent);
            color: var(--cinemi-accent-end);
        }

        .forgot-pw-link {
            color: var(--cinemi-accent-end);
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
        }

        .forgot-pw-link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .badge-teal-date {
            background: linear-gradient(135deg, #5a181e 0%, #3A1014 100%);
            border: 1px solid rgba(245, 196, 81, 0.4);
            color: #FFD97D;
            font-weight: 700;
        }

        /* Ulasan Pengguna di Modal Detail */
        .reviews-section {
            border-top: 1px solid var(--cinemi-glass-border);
            margin-top: 1.5rem;
            padding-top: 1.25rem;
        }

        .review-form-box {
            background: rgba(18, 8, 10, 0.65);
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
            color: #5b464a;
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
            background: rgba(255, 247, 230, 0.04);
            border: 1px solid rgba(245, 196, 81, 0.16);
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
            color: #cbbba8;
            border-radius: 0.55rem;
        }

        .nav-pills-cinemi .nav-link.active {
            background: var(--cinemi-accent-gradient);
            color: var(--cinemi-accent-dark);
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(245, 196, 81, 0.3);
        }

        /* Paginasi */
        .pagination-cinemi .page-link {
            background: var(--cinemi-surface);
            border-color: var(--cinemi-glass-border);
            color: #e6d8c3;
        }

        .pagination-cinemi .page-link:hover {
            background: var(--cinemi-surface-hover);
            border-color: var(--cinemi-accent);
            color: var(--cinemi-accent-end);
        }

        .pagination-cinemi .page-item.active .page-link {
            background: var(--cinemi-accent-gradient);
            border-color: transparent;
            color: var(--cinemi-accent-dark);
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(245, 196, 81, 0.32);
        }

        .pagination-cinemi .page-item.disabled .page-link {
            background-color: rgba(28, 15, 18, 0.4);
            border-color: rgba(245, 196, 81, 0.1);
            color: #6b5357;
        }

        .section-title {
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        footer {
            margin-top: auto;
            border-top: 1px solid rgba(245, 196, 81, 0.2);
            background: linear-gradient(180deg, #160a0c 0%, #0d0506 100%);
        }

        .footer-link {
            color: #cbbba8;
            text-decoration: none;
            transition: color 0.18s ease;
        }

        .footer-link:hover {
            color: var(--cinemi-accent-end);
        }
    </style>
</head>
<body>

    <!-- Bilah Navigasi -->
    <nav class="navbar navbar-expand-lg navbar-cinemi sticky-top">
        <div class="container">
            <a class="navbar-brand brand-logo d-flex align-items-center gap-2" href="/">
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
                    <?php $isAdmin = ! empty($isLoggedIn) && (($currentUser['role'] ?? '') === 'admin'); ?>
                    <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-outline-info rounded-pill px-3" href="/admin/film">
                                <i class="bi bi-sliders me-1"></i>Kelola Film
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (! empty($isLoggedIn) && ! empty($currentUser)): ?>
                        <li class="nav-item d-flex align-items-center gap-2 ms-lg-1">
                            <span class="badge rounded-pill bg-dark border border-secondary border-opacity-50 text-light px-3 py-2">
                                <i class="bi bi-person-circle me-1 text-accent"></i><?= esc($currentUser['username']) ?>
                            </span>
                            <a class="btn btn-sm btn-outline-danger rounded-pill px-3" href="/auth/logout">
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

    <!-- Bagian Utama Cinema Marquee & Pencarian + Pill Genre -->
    <header class="hero-cinemi">
        <div class="container">
            <div class="marquee-hero-box">
                <!-- 4 Sisi Track Bohlam Marquee Simetris -->
                <div class="marquee-track-h marquee-track-top" aria-hidden="true">
                    <?php for ($b = 0; $b < 24; $b++): ?><span class="marquee-bulb <?= $b > 0 && $b < 23 && $b % 2 === 1 ? 'd-none d-md-block' : '' ?>"></span><?php endfor; ?>
                </div>
                <div class="marquee-track-h marquee-track-bottom" aria-hidden="true">
                    <?php for ($b = 0; $b < 24; $b++): ?><span class="marquee-bulb <?= $b > 0 && $b < 23 && $b % 2 === 1 ? 'd-none d-md-block' : '' ?>"></span><?php endfor; ?>
                </div>
                <div class="marquee-track-v marquee-track-left" aria-hidden="true">
                    <?php for ($b = 0; $b < 7; $b++): ?><span class="marquee-bulb <?= $b % 2 === 1 ? 'd-none d-md-block' : '' ?>"></span><?php endfor; ?>
                </div>
                <div class="marquee-track-v marquee-track-right" aria-hidden="true">
                    <?php for ($b = 0; $b < 7; $b++): ?><span class="marquee-bulb <?= $b % 2 === 1 ? 'd-none d-md-block' : '' ?>"></span><?php endfor; ?>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 position-relative" style="z-index: 2;">
                    <div>
                        <h1 class="h3 fw-bold mb-1">
                            Katalog Film &amp; <span class="text-accent-gradient">Bintang Layar Lebar</span>
                        </h1>
                        <p class="small mb-0" style="color: var(--cinemi-text-muted);">
                            Temukan film favorit, jelajahi genre, dan simpan koleksi tontonan Anda di CineMi.
                        </p>
                    </div>
                    <span class="small" style="color: var(--cinemi-text-muted);">
                        <strong class="text-light"><?= number_format((int) ($totalFilms ?? count($films))) ?></strong> film tersedia
                    </span>
                </div>

                <!-- Formulir Pencarian & Barisan Pill Genre -->
                <div class="search-panel">
                    <form action="/" method="get" id="filterForm" class="row g-2 align-items-center">
                        <input type="hidden" name="genre" id="genreInput" value="<?= esc($selectedGenre) ?>">
                        <input type="hidden" name="urut" id="urutHiddenInput" value="<?= esc($selectedSort ?? 'terbaru') ?>">
                        <div class="col-md-9 col-lg-10">
                            <div class="input-group">
                                <span class="input-group-text search-addon-cinemi">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    type="text"
                                    name="q"
                                    id="searchInput"
                                    class="form-control form-control-cinemi"
                                    placeholder="Cari judul film..."
                                    value="<?= esc($searchQuery) ?>"
                                >
                            </div>
                        </div>
                        <div class="col-md-3 col-lg-2 d-flex gap-2">
                            <button type="submit" class="btn btn-accent w-100">
                                <i class="bi bi-search me-1"></i>Cari
                            </button>
                            <?php if ($searchQuery !== '' || $selectedGenre !== ''): ?>
                                <a href="/" class="btn btn-outline-secondary" title="Atur Ulang Filter">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>

                    <!-- Barisan Pill Genre -->
                    <?php if (! empty($genres)): ?>
                        <div class="d-flex flex-wrap gap-2 mt-3 pt-2 border-top border-secondary border-opacity-25 genre-pill-bar">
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
                    <a href="/" class="btn btn-sm btn-accent">Tampilkan Semua Film</a>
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
                                            <?php $extraGenreCount = count($genreNames) - count($visibleGenres); ?>
                                            <?php if ($extraGenreCount > 0): ?>
                                                <span class="genre-tag text-accent fw-semibold" title="<?= esc(implode(', ', array_slice($genreNames, 2))) ?>">+<?= $extraGenreCount ?></span>
                                            <?php endif; ?>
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
                                <a class="page-link rounded-3" href="<?= $currentPage <= 1 ? '#' : esc(toRelativePageUrl($pager->getPageURI(1))) ?>" aria-label="Halaman Pertama">
                                    <i class="bi bi-chevron-double-left"></i>
                                </a>
                            </li>
                            <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link rounded-3" href="<?= $currentPage <= 1 ? '#' : esc(toRelativePageUrl($pager->getPageURI($currentPage - 1))) ?>" aria-label="Sebelumnya">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>

                            <?php if ($startPage > 1): ?>
                                <li class="page-item disabled"><span class="page-link rounded-3">...</span></li>
                            <?php endif; ?>

                            <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                                <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                                    <a class="page-link rounded-3" href="<?= esc(toRelativePageUrl($pager->getPageURI($p))) ?>">
                                        <?= $p ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($endPage < $totalPages): ?>
                                <li class="page-item disabled"><span class="page-link rounded-3">...</span></li>
                            <?php endif; ?>

                            <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link rounded-3" href="<?= $currentPage >= $totalPages ? '#' : esc(toRelativePageUrl($pager->getPageURI($currentPage + 1))) ?>" aria-label="Berikutnya">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                            <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link rounded-3" href="<?= $currentPage >= $totalPages ? '#' : esc(toRelativePageUrl($pager->getPageURI($totalPages))) ?>" aria-label="Halaman Terakhir">
                                    <i class="bi bi-chevron-double-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Bagian: Grid Kartu Artis (Data Live dari API Artis) -->
    <section class="artist-section py-5" id="daftar-artis">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="h4 section-title mb-0">
                            <i class="bi bi-person-badge text-accent me-2"></i>Daftar Artis Populer
                        </h2>
                        <?php if (! empty($artistsApiOnline)): ?>
                            <span class="badge rounded-pill bg-dark border border-info border-opacity-50 text-info">
                                <i class="bi bi-broadcast me-1"></i>Live API Artis
                            </span>
                        <?php else: ?>
                            <span class="badge rounded-pill bg-dark border border-secondary border-opacity-50 text-secondary">
                                API Artis Offline
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="text-secondary small mb-0">
                        Klik kartu artis untuk melihat daftar filmnya yang tersedia di CineMi.
                    </p>
                </div>

                <?php if (! empty($artists)): ?>
                    <div class="d-flex align-items-center gap-2">
                        <label for="artistSortSelect" class="small text-secondary text-nowrap mb-0">
                            <i class="bi bi-sort-down text-accent me-1"></i>Urutkan:
                        </label>
                        <select id="artistSortSelect" class="form-select form-select-sm form-select-cinemi" style="min-width: 170px;" aria-label="Urutkan artis">
                            <option value="film_terbanyak" selected>Film Terbanyak</option>
                            <option value="nama_az">Nama (A-Z)</option>
                        </select>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (empty($artists)): ?>
                <div class="text-center py-5 rounded-4 border border-secondary border-opacity-25 bg-dark bg-opacity-25">
                    <i class="bi bi-wifi-off fs-2 text-secondary d-block mb-2"></i>
                    <h3 class="h6 text-light mb-1">Data artis belum tersedia</h3>
                    <p class="text-secondary small mb-0">
                        Layanan API Artis sedang tidak terjangkau atau belum mengembalikan data.
                    </p>
                </div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4" id="artistGrid">
                    <?php foreach ($artists as $idx => $artist): ?>
                        <?php
                            $artistName = (string) ($artist['nama_aktor'] ?? 'Tanpa Nama');
                            $actorId    = (int) ($artist['id_tmdb'] ?? 0);
                            $filmTotal  = (int) ($artist['jumlah_film'] ?? 0);
                            $parts      = preg_split('/\s+/', trim($artistName));
                            $initials   = '';
                            foreach (array_slice($parts, 0, 2) as $part) {
                                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
                            }
                        ?>
                        <div
                            class="col artist-item <?= $idx >= 12 ? 'd-none' : '' ?>"
                            data-actor-id="<?= esc($actorId) ?>"
                            data-actor-name="<?= esc($artistName) ?>"
                            data-film-count="<?= esc($filmTotal) ?>"
                        >
                            <div class="artist-card d-flex flex-column" role="button" tabindex="0">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="artist-avatar" style="background-color: <?= esc($artist['warna'] ?? '#0ea5e9') ?>;">
                                        <?= esc($initials ?: '?') ?>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="h6 fw-bold text-white mb-1 text-truncate" title="<?= esc($artistName) ?>">
                                            <?= esc($artistName) ?>
                                        </h3>
                                        <?php if ($actorId > 0): ?>
                                            <span class="badge bg-dark border border-secondary border-opacity-50 text-secondary fw-normal">
                                                TMDB #<?= esc($actorId) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="mt-auto pt-2 border-top border-secondary border-opacity-25 small d-flex justify-content-between align-items-center text-secondary">
                                    <span><i class="bi bi-film me-1 text-accent"></i><?= number_format($filmTotal) ?> film</span>
                                    <span class="text-accent fw-semibold">Filmografi <i class="bi bi-chevron-right"></i></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($artists) > 12): ?>
                    <div class="text-center mt-4">
                        <button type="button" class="btn btn-outline-accent rounded-pill px-4" id="btnToggleMoreArtists">
                            <i class="bi bi-chevron-down me-1"></i>Lihat lebih banyak (<?= count($artists) - 12 ?> lainnya)
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Kaki Halaman 2 Kolom -->
    <footer class="pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25 justify-content-between align-items-start">
                <div class="col-md-7">
                    <div class="brand-logo d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-film text-accent"></i>
                        <span>Cine<span>Mi</span></span>
                    </div>
                    <p class="small mb-0" style="color: var(--cinemi-text-muted); line-height: 1.65; max-width: 460px;">
                        Portal sinema modern untuk menjelajahi ribuan katalog film, daftar pemeran populer, ulasan pengguna, dan koleksi favorit Anda.
                    </p>
                </div>

                <div class="col-md-4 col-lg-3">
                    <h6 class="text-uppercase small fw-bold text-accent mb-3">Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                        <li><a href="#katalog-film" class="footer-link"><i class="bi bi-chevron-right me-1 text-accent"></i>Katalog Film</a></li>
                        <li><a href="#daftar-artis" class="footer-link"><i class="bi bi-chevron-right me-1 text-accent"></i>Daftar Artis</a></li>
                        <li><a href="#btnNavFavorit" class="footer-link" onclick="document.getElementById('btnNavFavorit')?.click(); return false;"><i class="bi bi-chevron-right me-1 text-accent"></i>Favorit Saya</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-3 text-center small" style="color: var(--cinemi-text-muted);">
                &copy; 2026 <strong class="text-light">Cine<span class="text-accent">Mi</span></strong>. Seluruh hak cipta dilindungi.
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

                    <!-- Bagian Pemeran / Cast -->
                    <div class="reviews-section">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h6 class="fw-bold text-white mb-0">
                                <i class="bi bi-people text-accent me-2"></i>Pemeran / Cast
                            </h6>
                            <span class="small text-secondary" id="modalCastCount"></span>
                        </div>
                        <div class="mb-2 d-none" id="castSearchWrap">
                            <div class="input-group input-group-sm input-group-cinemi">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control form-control-cinemi" id="castSearchInput" placeholder="Cari pemeran atau karakter...">
                            </div>
                        </div>
                        <div id="modalCastScrollBox">
                            <div id="modalCastContainer" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2">
                                <div class="col-12 text-center py-2 small text-secondary">Memuat daftar pemeran...</div>
                            </div>
                        </div>
                        <div class="text-center mt-2 d-none" id="modalCastToggleWrap">
                            <button type="button" class="btn btn-sm btn-outline-accent rounded-pill px-3" id="btnToggleAllCast"></button>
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

    <!-- Modal Filmografi Artis -->
    <div class="modal fade modal-cinemi" id="artistFilmModal" tabindex="-1" aria-labelledby="artistFilmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-accent rounded-pill mb-2 d-none" id="btnBackToOriginFilm">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke <span id="originFilmLabel">Film</span>
                        </button>
                        <h5 class="modal-title fw-bold text-white mb-0" id="artistFilmModalLabel">
                            <i class="bi bi-person-badge text-accent me-2"></i>Filmografi Artis
                        </h5>
                        <div class="small text-secondary mt-1" id="artistFilmSubtitle">Memuat filmografi...</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="artistFilmModalBody">
                    <div class="text-center py-4 text-secondary">
                        <span class="spinner-border spinner-border-sm me-2"></span>Memuat filmografi artis...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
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
                                                <input type="checkbox" name="genres[]" class="btn-check portal-admin-genre-cb" id="padm_g_<?= esc($g['id_genre']) ?>" value="<?= esc($g['id_genre']) ?>" autocomplete="off">
                                                <label class="admin-genre-pill" for="padm_g_<?= esc($g['id_genre']) ?>"><?= esc($g['nama_genre']) ?></label>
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
            const authLoginUrl = '/auth/login';
            const authRegisterUrl = '/auth/register';
            const authResetUrl = '/auth/reset-password';
            const favoritListUrl = '/favorit';
            const favoritToggleUrl = '/favorit/toggle';
            const posterProxyEndpoint = '/portal/poster';
            const castProxyBaseUrl = '/portal/cast';
            const artistFilmBaseUrl = '/portal/artis';
            const ulasanBaseUrl = '/ulasan';
            const ulasanSimpanUrl = '/ulasan/simpan';
            const ulasanHapusBaseUrl = '/ulasan/hapus';

            // Helper agar hanya 1 modal terbuka dalam satu waktu (tidak menumpuk)
            function openExclusiveModal(targetModalEl, onShown) {
                if (!targetModalEl) return;
                const activeModals = Array.from(document.querySelectorAll('.modal.show')).filter(el => el !== targetModalEl);

                const showTarget = function () {
                    if (typeof onShown === 'function') {
                        targetModalEl.addEventListener('shown.bs.modal', onShown, { once: true });
                    }
                    bootstrap.Modal.getOrCreateInstance(targetModalEl).show();
                };

                if (activeModals.length === 0) {
                    showTarget();
                    return;
                }

                const topModalEl = activeModals[0];
                topModalEl.addEventListener('hidden.bs.modal', showTarget, { once: true });
                bootstrap.Modal.getOrCreateInstance(topModalEl).hide();
            }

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
                const cacheKey = 'cinemi_poster_v2_' + title.toLowerCase();
                try {
                    const cached = localStorage.getItem(cacheKey);
                    if (cached) {
                        return cached;
                    }
                } catch (_) {
                    // Abaikan jika localStorage tidak tersedia
                }

                try {
                    const url = posterProxyEndpoint + '?q=' + encodeURIComponent(title);
                    const res = await fetch(url);
                    if (!res.ok) return null;
                    const data = await res.json();
                    const posterUrl = data?.poster || '';
                    if (posterUrl) {
                        try {
                            localStorage.setItem(cacheKey, posterUrl);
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

                    loadFilmCast(currentFilmId);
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

            // Filter pill genre, urutkan & pencarian (dikirim ke server agar mencari seluruh database & reset ke page=1)
            const filterForm = document.getElementById('filterForm');
            const genreInput = document.getElementById('genreInput');
            const urutHiddenInput = document.getElementById('urutHiddenInput');
            const sortSelect = document.getElementById('sortSelect');
            const genrePills = document.querySelectorAll('.search-panel .genre-pill');

            if (sortSelect && filterForm) {
                sortSelect.addEventListener('change', function () {
                    if (urutHiddenInput) {
                        urutHiddenInput.value = sortSelect.value;
                    }
                    filterForm.submit();
                });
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

            // Muat daftar Pemeran / Cast dari proxy API Artis & Filmografi Artis
            const modalCastScrollBox = document.getElementById('modalCastScrollBox');
            const modalCastContainer = document.getElementById('modalCastContainer');
            const modalCastCount = document.getElementById('modalCastCount');
            const castSearchWrap = document.getElementById('castSearchWrap');
            const castSearchInput = document.getElementById('castSearchInput');
            const modalCastToggleWrap = document.getElementById('modalCastToggleWrap');
            const btnToggleAllCast = document.getElementById('btnToggleAllCast');
            const artistFilmModalEl = document.getElementById('artistFilmModal');
            const artistFilmModalLabel = document.getElementById('artistFilmModalLabel');
            const artistFilmSubtitle = document.getElementById('artistFilmSubtitle');
            const artistFilmModalBody = document.getElementById('artistFilmModalBody');
            const btnBackToOriginFilm = document.getElementById('btnBackToOriginFilm');
            const originFilmLabel = document.getElementById('originFilmLabel');

            let activeFilmCastList = [];
            let showingAllCast = false;
            let activeFilmTitle = '';

            function renderCastGrid() {
                if (!modalCastContainer) return;
                const total = activeFilmCastList.length;
                const query = showingAllCast && castSearchInput ? castSearchInput.value.trim().toLowerCase() : '';

                const filteredList = query
                    ? activeFilmCastList.filter(function (member) {
                        const nama = (member.nama_aktor || '').toLowerCase();
                        const peran = (member.peran || '').toLowerCase();
                        return nama.includes(query) || peran.includes(query);
                    })
                    : activeFilmCastList;

                const visibleList = showingAllCast ? filteredList : filteredList.slice(0, 12);

                if (modalCastScrollBox) {
                    modalCastScrollBox.classList.toggle('cast-scroll-box', showingAllCast);
                    if (!showingAllCast) {
                        modalCastScrollBox.scrollTop = 0;
                    }
                }

                if (castSearchWrap) {
                    castSearchWrap.classList.toggle('d-none', !showingAllCast);
                }

                if (modalCastCount) {
                    if (!showingAllCast && total > 12) {
                        modalCastCount.textContent = 'Menampilkan 12 dari ' + total + ' pemeran';
                    } else if (query) {
                        modalCastCount.textContent = 'Ditemukan ' + filteredList.length + ' dari ' + total + ' pemeran';
                    } else {
                        modalCastCount.textContent = total + ' pemeran';
                    }
                }

                modalCastContainer.innerHTML = '';
                if (visibleList.length === 0) {
                    modalCastContainer.innerHTML = '<div class="col-12"><div class="review-item small text-secondary text-center">Tidak ada pemeran atau karakter yang cocok.</div></div>';
                } else {
                    visibleList.forEach(function (member) {
                        const col = document.createElement('div');
                        col.className = 'col';

                        const card = document.createElement('div');
                        card.className = 'review-item cast-clickable h-100 py-2 px-3';
                        card.setAttribute('role', 'button');
                        card.setAttribute('tabindex', '0');

                        const actorName = document.createElement('div');
                        actorName.className = 'fw-semibold text-white small text-truncate';
                        actorName.title = member.nama_aktor || '-';
                        actorName.textContent = member.nama_aktor || '-';

                        const roleName = document.createElement('div');
                        roleName.className = 'small text-secondary text-truncate';
                        roleName.title = member.peran || 'Pemeran';
                        roleName.textContent = member.peran ? ('sebagai ' + member.peran) : 'Pemeran';

                        card.appendChild(actorName);
                        card.appendChild(roleName);

                        if (member.id_tmdb) {
                            card.addEventListener('click', function () {
                                openArtistFilmography(member.id_tmdb, member.nama_aktor || 'Artis', {
                                    id: currentFilmId,
                                    judul: activeFilmTitle
                                });
                            });
                        }

                        col.appendChild(card);
                        modalCastContainer.appendChild(col);
                    });
                }

                if (modalCastToggleWrap && btnToggleAllCast) {
                    if (total > 12) {
                        modalCastToggleWrap.classList.remove('d-none');
                        btnToggleAllCast.textContent = showingAllCast
                            ? 'Tampilkan lebih sedikit'
                            : 'Lihat semua pemeran (' + total + ')';
                    } else {
                        modalCastToggleWrap.classList.add('d-none');
                    }
                }
            }

            if (btnToggleAllCast) {
                btnToggleAllCast.addEventListener('click', function () {
                    showingAllCast = !showingAllCast;
                    if (!showingAllCast && castSearchInput) {
                        castSearchInput.value = '';
                    }
                    renderCastGrid();
                });
            }

            if (castSearchInput) {
                castSearchInput.addEventListener('input', function () {
                    if (showingAllCast) {
                        renderCastGrid();
                    }
                });
            }

            async function loadFilmCast(filmId) {
                if (!filmId || !modalCastContainer) return;
                activeFilmCastList = [];
                showingAllCast = false;
                if (castSearchInput) castSearchInput.value = '';
                if (castSearchWrap) castSearchWrap.classList.add('d-none');
                if (modalCastScrollBox) modalCastScrollBox.classList.remove('cast-scroll-box');
                activeFilmTitle = document.getElementById('filmDetailModalLabel')?.textContent || 'Film';
                if (modalCastCount) modalCastCount.textContent = '';
                if (modalCastToggleWrap) modalCastToggleWrap.classList.add('d-none');
                modalCastContainer.innerHTML = '<div class="col-12 text-center py-2 small text-secondary"><span class="spinner-border spinner-border-sm me-2"></span>Memuat daftar pemeran...</div>';

                try {
                    const res = await fetch(castProxyBaseUrl + '/' + encodeURIComponent(filmId), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (!data.api_online) {
                        modalCastContainer.innerHTML = '<div class="col-12"><div class="review-item small text-secondary text-center"><i class="bi bi-wifi-off me-1"></i>Layanan API Artis sedang offline atau tidak terjangkau.</div></div>';
                        return;
                    }

                    const castList = Array.isArray(data.cast) ? data.cast : [];
                    if (castList.length === 0) {
                        modalCastContainer.innerHTML = '<div class="col-12"><div class="review-item small text-secondary text-center">Belum ada data pemeran untuk film ini.</div></div>';
                        return;
                    }

                    activeFilmCastList = castList;
                    renderCastGrid();
                } catch (_) {
                    modalCastContainer.innerHTML = '<div class="col-12"><div class="review-item small text-secondary text-center"><i class="bi bi-wifi-off me-1"></i>Gagal memuat daftar pemeran.</div></div>';
                }
            }

            async function openArtistFilmography(actorId, actorName, originFilm) {
                if (!actorId || !artistFilmModalEl) return;

                if (artistFilmModalLabel) {
                    artistFilmModalLabel.innerHTML = '<i class="bi bi-person-badge text-accent me-2"></i>' + escapeHtml(actorName);
                }
                if (artistFilmSubtitle) {
                    artistFilmSubtitle.textContent = 'TMDB #' + actorId + ' • Mengambil daftar film di CineMi...';
                }
                if (artistFilmModalBody) {
                    artistFilmModalBody.innerHTML = '<div class="text-center py-4 text-secondary"><span class="spinner-border spinner-border-sm me-2"></span>Memuat filmografi artis...</div>';
                }

                if (btnBackToOriginFilm && originFilmLabel) {
                    if (originFilm && originFilm.id && originFilm.judul) {
                        originFilmLabel.textContent = originFilm.judul;
                        btnBackToOriginFilm.classList.remove('d-none');
                    } else {
                        btnBackToOriginFilm.classList.add('d-none');
                    }
                }

                openExclusiveModal(artistFilmModalEl);

                try {
                    const res = await fetch(artistFilmBaseUrl + '/' + encodeURIComponent(actorId) + '/film', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (!data.api_online) {
                        if (artistFilmSubtitle) artistFilmSubtitle.textContent = 'API Artis sedang offline';
                        if (artistFilmModalBody) {
                            artistFilmModalBody.innerHTML = '<div class="text-center py-4 text-secondary"><i class="bi bi-wifi-off fs-2 d-block mb-2"></i>Layanan API Artis sedang offline atau tidak terjangkau.</div>';
                        }
                        return;
                    }

                    const films = Array.isArray(data.films) ? data.films : [];
                    if (artistFilmSubtitle) {
                        artistFilmSubtitle.textContent = films.length + ' film ditemukan di katalog CineMi';
                    }

                    if (films.length === 0) {
                        if (artistFilmModalBody) {
                            artistFilmModalBody.innerHTML = '<div class="text-center py-4 text-secondary">Belum ada film artis ini yang cocok di database CineMi.</div>';
                        }
                        return;
                    }

                    const list = document.createElement('div');
                    list.className = 'd-flex flex-column gap-2';

                    films.forEach(function (f) {
                        const isOrigin = originFilm && Number(originFilm.id) === Number(f.id_film);
                        const item = document.createElement('div');
                        item.className = 'review-item d-flex justify-content-between align-items-center gap-3';

                        const left = document.createElement('div');
                        left.innerHTML =
                            '<div class="fw-bold text-white">' +
                            escapeHtml(f.judul || '-') +
                            (isOrigin ? ' <span class="badge badge-teal-date ms-1">Sedang dilihat</span>' : '') +
                            '</div>' +
                            '<div class="small text-secondary mt-1">' +
                            '<span class="text-accent fw-semibold">' + escapeHtml(f.tahun_rilis || '-') + '</span> &bull; ' +
                            '<span><i class="bi bi-star-fill text-accent me-1"></i>' + escapeHtml(f.rating || '-') + '</span>' +
                            (f.peran ? ' &bull; sebagai <span class="text-light">' + escapeHtml(f.peran) + '</span>' : '') +
                            '</div>';

                        item.appendChild(left);
                        list.appendChild(item);
                    });

                    if (artistFilmModalBody) {
                        artistFilmModalBody.innerHTML = '';
                        artistFilmModalBody.appendChild(list);
                    }
                } catch (_) {
                    if (artistFilmModalBody) {
                        artistFilmModalBody.innerHTML = '<div class="text-center py-4 text-danger">Gagal memuat filmografi artis.</div>';
                    }
                }
            }

            if (btnBackToOriginFilm) {
                btnBackToOriginFilm.addEventListener('click', function () {
                    openExclusiveModal(detailModal);
                });
            }

            // Kontrol Section Daftar Artis: Urutkan, Lihat lebih banyak (12 awal), & Klik card
            const artistGrid = document.getElementById('artistGrid');
            const artistSortSelect = document.getElementById('artistSortSelect');
            const btnToggleMoreArtists = document.getElementById('btnToggleMoreArtists');
            let showingAllArtists = false;

            function refreshArtistGridDisplay() {
                if (!artistGrid) return;
                const items = Array.from(artistGrid.querySelectorAll('.artist-item'));
                items.forEach(function (item, idx) {
                    item.classList.toggle('d-none', !showingAllArtists && idx >= 12);
                });
                if (btnToggleMoreArtists) {
                    const extra = items.length - 12;
                    btnToggleMoreArtists.innerHTML = showingAllArtists
                        ? '<i class="bi bi-chevron-up me-1"></i>Tampilkan lebih sedikit'
                        : '<i class="bi bi-chevron-down me-1"></i>Lihat lebih banyak (' + extra + ' lainnya)';
                }
            }

            if (artistSortSelect && artistGrid) {
                artistSortSelect.addEventListener('change', function () {
                    const items = Array.from(artistGrid.querySelectorAll('.artist-item'));
                    const mode = artistSortSelect.value;

                    items.sort(function (a, b) {
                        if (mode === 'nama_az') {
                            return (a.dataset.actorName || '').localeCompare(b.dataset.actorName || '');
                        }
                        return Number(b.dataset.filmCount || 0) - Number(a.dataset.filmCount || 0);
                    });

                    items.forEach(item => artistGrid.appendChild(item));
                    refreshArtistGridDisplay();
                });
            }

            if (btnToggleMoreArtists) {
                btnToggleMoreArtists.addEventListener('click', function () {
                    showingAllArtists = !showingAllArtists;
                    refreshArtistGridDisplay();
                });
            }

            document.querySelectorAll('.artist-item').forEach(function (item) {
                item.addEventListener('click', function () {
                    openArtistFilmography(item.dataset.actorId, item.dataset.actorName || 'Artis', null);
                });
            });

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
            const adminUpdateBaseUrl = '/admin/film/update';
            const adminHapusBaseUrl = '/admin/film/hapus';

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
