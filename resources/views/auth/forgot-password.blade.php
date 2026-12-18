<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bantuan Kata Sandi SSO · SkillPath</title>
    <link rel="icon" href="/assets/images/favicon-32.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top center, #1d5163 0%, #174454 52%, #113542 100%);
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .sso-card {
            width: 100%;
            max-width: 460px;
            background: #f1f2f3;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 18px 46px rgba(0, 0, 0, .34);
        }
        .sso-card-header {
            background: #d8dadc;
            padding: 20px 26px;
            border-bottom: 1px solid #c9cccf;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sso-card-body {
            padding: 24px 26px 26px;
            color: #2c343a;
        }
        .sso-back-btn {
            background: #95c690;
            color: #fff;
            border: 0;
            font-weight: 600;
            border-radius: 3px;
            padding: 10px 18px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .sso-back-btn:hover {
            background: #7fb87a;
            color: #fff;
        }
    </style>
</head>
<body>
    <main class="sso-card" aria-labelledby="ssoHelpHeading">
        <header class="sso-card-header">
            <i class="bi bi-shield-lock-fill fs-3" style="color:#243b72" aria-hidden="true"></i>
            <div>
                <h1 id="ssoHelpHeading" class="h5 fw-bold mb-0" style="color:#243b72">Bantuan Kata Sandi SSO</h1>
                <div class="small text-secondary">Single Sign-On · SkillPath</div>
            </div>
        </header>
        <div class="sso-card-body">
            <p class="small mb-3">
                Pada arsitektur <strong>Single Sign-On (SSO)</strong>, pengelolaan akun dan kata sandi mahasiswa dilakukan secara terpusat oleh <strong>Admin SSO / Layanan IT Kampus</strong>, bukan oleh Admin konten SkillPath.
            </p>
            <div class="bg-white border rounded p-3 small mb-3">
                <div class="fw-semibold mb-1"><i class="bi bi-info-circle text-primary me-1"></i>Langkah penggantian / lupa kata sandi:</div>
                <ol class="mb-0 ps-3">
                    <li class="mb-1">Hubungi layanan <strong>IT Helpdesk / Admin SSO Kampus</strong> untuk melakukan reset kata sandi akun mahasiswa.</li>
                    <li>Untuk keperluan <strong>simulasi atau demo SkillPath</strong>, gunakan kredensial akun demo yang disediakan oleh pengelola proyek.</li>
                </ol>
            </div>
            <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                <a href="{{ route('login') }}" class="sso-back-btn">
                    <i class="bi bi-arrow-left"></i><span>Kembali ke SSO Login</span>
                </a>
                <a href="{{ url('/') }}" class="small text-decoration-none" style="color:#1c6ca1">Ke Beranda</a>
            </div>
        </div>
    </main>
</body>
</html>
