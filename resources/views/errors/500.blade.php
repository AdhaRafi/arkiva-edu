<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gangguan Layanan | {{ config('app.name', 'Arkiva Edu') }}</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #F8F7F4; color: #1C1917; line-height: 1.6; }
        .wrap { max-width: 34rem; margin: 4rem auto; padding: 0 1rem; }
        .card { background: #FFFFFF; border: 1px solid #78716C; border-radius: 0.5rem; padding: 1.5rem; }
        .code { font-size: 0.75rem; font-weight: 700; color: #991B1B; margin: 0; }
        h1 { font-size: 1.25rem; margin: 0.35rem 0 0.5rem; }
        p { font-size: 0.95rem; color: #57534E; margin: 0 0 1.25rem; }
        a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 1rem; border-radius: 0.375rem; background: #115E59; color: #FFFFFF; text-decoration: none; font-weight: 600; font-size: 0.875rem; }
    </style>
</head>
<body>
    <main class="wrap">
        <div role="alert" class="card">
            <p class="code">KODE 500</p>
            <h1>Terjadi kendala saat memuat halaman</h1>
            <p>Peladen belum dapat memproses permintaan ini. Pastikan sambungan basis data PostgreSQL telah aktif lalu muat ulang halaman.</p>
            <a href="/">Muat Ulang dari Beranda</a>
        </div>
    </main>
</body>
</html>
