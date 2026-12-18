{{-- V3.0.0 M5 — Error page SkillPath: porting 1:1 dari includes/error_pages.php V2.6.6 (standalone) --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="light">
  <title>{{ $statusCode }} · {{ $title }} | SkillPath</title>
  <style>
    :root{font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;color-scheme:light;--sp-blue:#2563EB;--sp-sky:#38BDF8;--sp-green:#22C55E;--sp-ink:#0F2454;--sp-muted:#516582;--sp-bg:#F8FAFC;--sp-border:#DEE8F9}
    *{box-sizing:border-box}html{min-height:100%}body{margin:0;min-height:100vh;background:#fff;color:var(--sp-ink)}
    a{color:inherit}.sp-wrap{width:min(1080px,calc(100% - 32px));margin:0 auto}.sp-top{display:flex;align-items:center;justify-content:space-between;padding:26px 0}.sp-logo{display:block;max-width:176px;width:100%;height:auto}.sp-eyebrow{font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#2563EB}.sp-main{min-height:calc(100vh - 154px);display:grid;align-items:center}.sp-panel{display:grid;grid-template-columns:minmax(0,1fr) 280px;align-items:center;gap:24px;background:#fff;border:1px solid var(--sp-border);border-radius:28px;padding:clamp(28px,5vw,66px);box-shadow:0 24px 70px rgba(15,36,84,.08)}
    .sp-code{font-size:clamp(52px,8vw,98px);line-height:1;color:#2563EB;font-weight:850;letter-spacing:-.08em;margin:0 0 16px}.sp-tag{display:inline-flex;align-items:center;gap:8px;background:#EAF3FF;border-radius:999px;color:#0F4C81;font-size:13px;font-weight:700;padding:9px 14px}.sp-tag-dot{width:8px;height:8px;border-radius:50%;background:#22C55E}.sp-title{font-size:clamp(26px,4vw,40px);letter-spacing:-.04em;margin:16px 0 12px;line-height:1.2}.sp-desc{font-size:16px;line-height:1.8;color:var(--sp-muted);max-width:590px;margin:0}.sp-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:28px}.sp-button{display:inline-flex;align-items:center;justify-content:center;text-align:center;min-height:48px;padding:12px 20px;border-radius:12px;text-decoration:none;font-weight:750;font-size:14px;transition:transform .2s,background .2s}.sp-button:focus-visible{outline:3px solid var(--sp-sky);outline-offset:3px}.sp-button:hover{transform:translateY(-2px)}.sp-primary{background:#2563EB;color:#fff}.sp-primary:hover{background:#1D4ED8}.sp-secondary{background:#EAF3FF;color:#0F4C81}.sp-secondary:hover{background:#DBEBFF}
    .sp-picture{display:flex;align-items:center;justify-content:center}.sp-mascot{width:220px;max-width:100%;height:auto}
    @media(max-width:720px){.sp-panel{grid-template-columns:1fr;gap:0;padding:26px}.sp-picture{grid-row:1;min-height:190px}.sp-mascot{width:170px}.sp-main{min-height:auto;margin:26px 0}.sp-title{font-size:27px}.sp-desc{font-size:15px}.sp-actions{display:grid;grid-template-columns:1fr}}
    @media(prefers-reduced-motion:reduce){*,*:before,*:after{transition:none!important;animation:none!important}}
  </style>
</head>
<body>
<div class="sp-wrap">
  <header class="sp-top"><img class="sp-logo" src="/images/skillpath-logo-horizontal-transparent.png" alt="SkillPath"><span class="sp-eyebrow">Status {{ $statusCode }}</span></header>
  <main class="sp-main"><section class="sp-panel" aria-labelledby="error-title">
    <div class="sp-copy"><p class="sp-code">{{ $statusCode }}</p><span class="sp-tag"><span class="sp-tag-dot" aria-hidden="true"></span>{{ $tag }}</span><h1 class="sp-title" id="error-title">{{ $title }}</h1><p class="sp-desc">{{ $desc }}</p>
      <div class="sp-actions">
        <a class="sp-button sp-primary" href="/">Kembali ke Beranda</a>
        <a class="sp-button sp-secondary" href="javascript:history.back()">Halaman Sebelumnya</a>
      </div>
    </div><div class="sp-picture"><img class="sp-mascot" src="{{ $mascot }}" alt="Pathy menemanimu saat ada kendala pada halaman"></div>
  </section></main>
  <footer class="sp-foot" style="text-align:center;color:var(--sp-muted);font-size:13px;padding:20px 0">SkillPath · Jelajahi, uji, pelajari, tingkatkan</footer>
</div>
</body>
</html>
