<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PDF Generator â€” Sistem pembuat dokumen otomatis berbasis server menggunakan library TCPDF dan Composer.">
    <title>PDF Generator Gabuzy</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

*,
*::before,
*::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-mono: 'JetBrains Mono', 'SF Mono', 'Fira Code', monospace;

    --bg-primary: #f9f5ef;
    --bg-secondary: #ffffff;
    --bg-tertiary: #f0ebe3;
    --bg-accent: #e8e0d4;

    --text-primary: #2d2b28;
    --text-secondary: #6b6560;
    --text-tertiary: #9a938b;
    --text-muted: #b8b0a6;

    --border-default: #e3ddd4;
    --border-subtle: #ede8e0;

    --accent-primary: #c96442;
    --accent-hover: #b8562f;
    --accent-surface: #fdf0eb;

    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;
    --radius-xl: 20px;
    --radius-pill: 999px;

    --shadow-sm: 0 1px 3px rgba(45, 43, 40, 0.04);
    --shadow-md: 0 4px 12px rgba(45, 43, 40, 0.06);
    --shadow-lg: 0 8px 24px rgba(45, 43, 40, 0.08);
    --shadow-card: 0 1px 3px rgba(45, 43, 40, 0.04), 0 0 0 1px var(--border-subtle);

    --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
    --transition-base: 250ms cubic-bezier(0.4, 0, 0.2, 1);
    --transition-smooth: 350ms cubic-bezier(0.22, 1, 0.36, 1);
}

html {
    scroll-behavior: smooth;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

body {
    font-family: var(--font-sans);
    background: var(--bg-primary);
    color: var(--text-primary);
    min-height: 100vh;
    line-height: 1.6;
    font-size: 15px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 48px;
    background: var(--bg-secondary);
    border-bottom: 1px solid var(--border-default);
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(12px);
    background: rgba(255, 255, 255, 0.92);
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.topbar-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--accent-primary);
    box-shadow: 0 0 0 3px var(--accent-surface);
}

.topbar-brand {
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.01em;
    color: var(--text-primary);
}

.topbar-right {
    font-size: 11px;
    letter-spacing: 0.12em;
    color: var(--text-tertiary);
    font-weight: 600;
    text-transform: uppercase;
}

.topbar-nav {
    display: flex;
    align-items: center;
    gap: 28px;
}

.topbar-link {
    font-size: 13px;
    font-weight: 500;
    color: var(--text-secondary);
    text-decoration: none;
    transition: color var(--transition-fast);
    position: relative;
}

.topbar-link:hover {
    color: var(--text-primary);
}

.topbar-link::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--accent-primary);
    border-radius: 1px;
    transition: width var(--transition-base);
}

.topbar-link:hover::after {
    width: 100%;
}

.hero {
    max-width: 1060px;
    margin: 0 auto;
    padding: 80px 48px 0;
    display: grid;
    grid-template-columns: 1.2fr 340px;
    gap: 56px;
    align-items: start;
}

.hero-image-card {
    width: 100%;
    aspect-ratio: 1/1;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border-subtle);
}

.hero-image-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.06em;
    color: var(--accent-primary);
    background: var(--accent-surface);
    border: 1px solid rgba(201, 100, 66, 0.15);
    padding: 6px 14px;
    border-radius: var(--radius-pill);
    margin-bottom: 28px;
    text-transform: uppercase;
}

.badge svg {
    width: 14px;
    height: 14px;
}

h1 {
    font-size: 56px;
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -0.035em;
    margin-bottom: 24px;
    color: var(--text-primary);
}

h1 .muted {
    color: var(--text-muted);
    font-weight: 600;
}

.subtitle {
    font-size: 16px;
    line-height: 1.75;
    color: var(--text-secondary);
    max-width: 440px;
    margin-bottom: 40px;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--accent-primary);
    color: #fff;
    font-family: var(--font-sans);
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.02em;
    padding: 14px 28px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    transition: all var(--transition-base);
    box-shadow: 0 2px 8px rgba(201, 100, 66, 0.25);
}

.btn-primary:hover {
    background: var(--accent-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(201, 100, 66, 0.35);
}

.btn-primary:active {
    transform: translateY(0);
}

.btn-primary svg {
    width: 18px;
    height: 18px;
}

.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    color: var(--text-secondary);
    font-family: var(--font-sans);
    font-size: 14px;
    font-weight: 500;
    padding: 14px 24px;
    border-radius: var(--radius-sm);
    text-decoration: none;
    border: 1px solid var(--border-default);
    transition: all var(--transition-base);
}

.btn-secondary:hover {
    background: var(--bg-secondary);
    color: var(--text-primary);
    border-color: var(--text-muted);
}

.btn-secondary svg {
    width: 16px;
    height: 16px;
}

.hero-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

.info-card {
    background: var(--bg-secondary);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-xl);
    padding: 32px;
    box-shadow: var(--shadow-card);
}

.info-row {
    margin-bottom: 20px;
}

.info-row:last-child {
    margin-bottom: 0;
}

.info-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.1em;
    color: var(--text-tertiary);
    margin-bottom: 6px;
    text-transform: uppercase;
}

.info-value {
    font-size: 15px;
    font-weight: 500;
    color: var(--text-primary);
    line-height: 1.5;
}

.info-divider {
    border: none;
    border-top: 1px solid var(--border-subtle);
    margin: 18px 0;
}

.chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.chip {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-secondary);
    background: var(--bg-tertiary);
    border: 1px solid var(--border-default);
    padding: 5px 12px;
    border-radius: var(--radius-pill);
    transition: all var(--transition-fast);
}

.chip:hover {
    background: var(--bg-accent);
    color: var(--text-primary);
}

.stats-bar {
    max-width: 1060px;
    margin: 0 auto;
    padding: 48px 48px 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.stat-item {
    background: var(--bg-secondary);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-lg);
    padding: 24px;
    text-align: center;
    box-shadow: var(--shadow-sm);
    transition: all var(--transition-base);
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: -0.02em;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-tertiary);
    letter-spacing: 0.02em;
}

.section {
    max-width: 1060px;
    margin: 0 auto;
    padding: 72px 48px;
}

.section-eyebrow {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.1em;
    color: var(--accent-primary);
    margin-bottom: 10px;
    text-transform: uppercase;
}

.section-heading {
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.02em;
    margin-bottom: 12px;
    color: var(--text-primary);
}

.section-desc {
    font-size: 15px;
    line-height: 1.7;
    color: var(--text-secondary);
    max-width: 560px;
    margin-bottom: 40px;
}

.feat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.feat-card {
    background: var(--bg-secondary);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-lg);
    padding: 28px;
    box-shadow: var(--shadow-sm);
    transition: all var(--transition-smooth);
    cursor: default;
}

.feat-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
    border-color: var(--border-default);
}

.feat-icon {
    width: 44px;
    height: 44px;
    background: var(--bg-tertiary);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    transition: all var(--transition-base);
}

.feat-card:hover .feat-icon {
    background: var(--accent-surface);
}

.feat-icon svg {
    width: 22px;
    height: 22px;
    stroke: var(--text-primary);
}

.feat-card:hover .feat-icon svg {
    stroke: var(--accent-primary);
}

.feat-title {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--text-primary);
}

.feat-desc {
    font-size: 13px;
    line-height: 1.75;
    color: var(--text-secondary);
}

.flow-section {
    max-width: 1060px;
    margin: 0 auto;
    padding: 72px 48px 0;
}

.flow-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    position: relative;
}

.flow-card {
    background: var(--bg-secondary);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-lg);
    padding: 24px;
    box-shadow: var(--shadow-sm);
    transition: all var(--transition-smooth);
    position: relative;
}

.flow-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.flow-num {
    font-family: var(--font-mono);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.06em;
    color: var(--accent-primary);
    background: var(--accent-surface);
    display: inline-block;
    padding: 3px 10px;
    border-radius: var(--radius-sm);
    margin-bottom: 14px;
}

.flow-title {
    font-family: var(--font-mono);
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--text-primary);
}

.flow-desc {
    font-size: 13px;
    line-height: 1.65;
    color: var(--text-secondary);
}

footer {
    border-top: 1px solid var(--border-default);
    background: var(--bg-secondary);
    padding: 24px 48px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

footer span {
    font-size: 13px;
    color: var(--text-tertiary);
}

footer .footer-brand {
    font-weight: 600;
    color: var(--text-secondary);
}

@media (max-width: 900px) {
    .hero {
        grid-template-columns: 1fr;
        padding: 48px 24px 0;
        gap: 32px;
    }

    h1 {
        font-size: 40px;
    }

    .feat-grid {
        grid-template-columns: 1fr 1fr;
    }

    .flow-grid {
        grid-template-columns: 1fr 1fr;
    }

    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }

    .topbar {
        padding: 14px 24px;
    }

    .section,
    .flow-section,
    .stats-bar {
        padding-left: 24px;
        padding-right: 24px;
    }
}

@media (max-width: 600px) {
    .hero {
        padding: 32px 16px 0;
    }

    h1 {
        font-size: 32px;
    }

    .feat-grid {
        grid-template-columns: 1fr;
    }

    .flow-grid {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }

    .topbar {
        padding: 12px 16px;
    }

    .topbar-nav {
        display: none;
    }

    .section,
    .flow-section,
    .stats-bar {
        padding-left: 16px;
        padding-right: 16px;
    }

    footer {
        flex-direction: column;
        gap: 8px;
        text-align: center;
        padding: 20px 16px;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(16px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero>div:first-child {
    animation: fadeInUp 0.6s var(--transition-smooth) both;
}

.hero>div:last-child {
    animation: fadeInUp 0.6s var(--transition-smooth) 0.15s both;
}

.feat-card:nth-child(1) {
    animation: fadeInUp 0.5s var(--transition-smooth) 0.1s both;
}

.feat-card:nth-child(2) {
    animation: fadeInUp 0.5s var(--transition-smooth) 0.2s both;
}

.feat-card:nth-child(3) {
    animation: fadeInUp 0.5s var(--transition-smooth) 0.3s both;
}

.flow-card:nth-child(1) {
    animation: fadeInUp 0.5s var(--transition-smooth) 0.1s both;
}

.flow-card:nth-child(2) {
    animation: fadeInUp 0.5s var(--transition-smooth) 0.2s both;
}

.flow-card:nth-child(3) {
    animation: fadeInUp 0.5s var(--transition-smooth) 0.3s both;
}

.flow-card:nth-child(4) {
    animation: fadeInUp 0.5s var(--transition-smooth) 0.4s both;
}
    </style>
</head>
<body>

    <header class="topbar">
        <div class="topbar-left">
            <span class="topbar-brand">Praktikum Pemrograman Website II</span>
        </div>
        <span class="topbar-right">&nbsp;&nbsp; Gabuzy</span>
    </header>

    <main>
        <section class="hero">
            <div>
                <h1>PDF<br><span class="muted">Generator</span></h1>
                <p class="subtitle">
                    Sistem pembuat dokumen otomatis berbasis server menggunakan
                    library TCPDF yang dikelola Composer. Menghasilkan laporan
                    berformat PDF dengan konten yang tersusun rapi dan konsisten.
                </p>
                <div class="hero-actions">
                    <a href="generate_info.php" target="_blank" class="btn-primary" id="btn-generate">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        Cetak Laporan Lengkap
                    </a>
                    <a href="#workflow" class="btn-secondary" id="btn-learn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
                        Pelajari Alur
                    </a>
                </div>
            </div>

            <div class="hero-image-card">
                <img src="P.jpeg" alt="PDF Generator Preview">
            </div>

        </section>

        <section class="stats-bar">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">6+</div>
                    <div class="stat-label">Output Format</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">UTF-8</div>
                    <div class="stat-label">Encoding Support</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Server-Side</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Extra Extensions</div>
                </div>
            </div>
        </section>

        <section class="flow-section" id="workflow">
            <div class="section-eyebrow">Cara Kerja</div>
            <div class="section-heading">Alur Composer Generate PDF</div>
            <p class="section-desc">
                Dari deklarasi dependensi hingga output akhir, setiap langkah berjalan otomatis.
            </p>
            <div class="flow-grid">
                <div class="flow-card">
                    <div class="flow-num">01</div>
                    <div class="flow-title">composer.json</div>
                    <div class="flow-desc">Daftarkan dependensi yang dibutuhkan proyek dalam file konfigurasi Composer.</div>
                </div>
                <div class="flow-card">
                    <div class="flow-num">02</div>
                    <div class="flow-title">Packagist</div>
                    <div class="flow-desc">Composer mengunduh library beserta seluruh dependensinya dari repositori pusat.</div>
                </div>
                <div class="flow-card">
                    <div class="flow-num">03</div>
                    <div class="flow-title">vendor/autoload</div>
                    <div class="flow-desc">Library tersimpan di folder vendor dan siap dipanggil secara otomatis via autoloader.</div>
                </div>
                <div class="flow-card">
                    <div class="flow-num">04</div>
                    <div class="flow-title">Output PDF</div>
                    <div class="flow-desc">TCPDF merender konten HTML menjadi file PDF final yang siap diunduh atau ditampilkan.</div>
                </div>
            </div>
        </section>

        <section class="section" id="features">
            <div class="section-eyebrow">Capabilities</div>
            <div class="section-heading">Fitur Utama Library</div>
            <p class="section-desc">
                TCPDF menyediakan beragam kemampuan untuk menghasilkan dokumen PDF berkualitas tinggi langsung dari kode PHP.
            </p>
            <div class="feat-grid">
                <div class="feat-card">
                    <div class="feat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                    </div>
                    <div class="feat-title">Dynamic Rendering</div>
                    <div class="feat-desc">Konversi logika PHP dan data dinamis menjadi layout PDF presisi dengan dukungan penuh terhadap tipografi dan margin kustom.</div>
                </div>
                <div class="feat-card">
                    <div class="feat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <div class="feat-title">Document Security</div>
                    <div class="feat-desc">Mendukung enkripsi dokumen, perlindungan kata sandi, dan manajemen hak akses cetak atau salin untuk menjaga integritas data.</div>
                </div>
                <div class="feat-card">
                    <div class="feat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </div>
                    <div class="feat-title">Advanced Tools</div>
                    <div class="feat-desc">Dilengkapi generator Barcode, QR Code, dan dukungan Multi-language (UTF-8) untuk kebutuhan dokumen internasional.</div>
                </div>
            </div>
        </section>

    </main>

    <footer>
        <span><span class="footer-brand">Gabriel Glenn Peter Pardede</span> </span>
        <span>241712041</span>
    </footer>

</body>
</html>

