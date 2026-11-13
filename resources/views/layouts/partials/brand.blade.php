{{-- V3.0.0 M0.5 — Brand CSS SkillPath (Bootstrap 5.3 CDN + custom brand tokens) --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    /* Brand tokens — disalin dari V2.6.6 styles.css (:root) */
    :root {
        --sp-navy: #0F4C81;
        --sp-blue: #2563EB;
        --sp-surface: #F8FAFC;
        --sp-green: #22C55E;
        --sp-slate: #1E293B;
        --sp-muted: #64748B;
        --sp-border: #E2E8F0;
    }
    body {
        background-color: var(--sp-surface);
        color: var(--sp-slate);
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    }
    .sp-title { font-family: Georgia, 'Cambria', serif; }
    .sp-btn-primary { background-color: var(--sp-blue); border-color: var(--sp-blue); color: #fff; }
    .sp-btn-primary:hover { background-color: #1D4FC4; border-color: #1D4FC4; color: #fff; }
    .sp-card { border: 1px solid var(--sp-border); box-shadow: 0 12px 40px rgba(15, 36, 84, .07); }
    .sp-sidebar { background-color: var(--sp-navy); min-height: 100vh; }
    .sp-sidebar .nav-link { color: rgba(255,255,255,.82); border-radius: 10px; padding: .6rem .9rem; margin-bottom: .25rem; }
    .sp-sidebar .nav-link:hover { background: rgba(255,255,255,.1); color: #fff; }
    .sp-sidebar .nav-link.active { background: rgba(255,255,255,.16); color: #fff; font-weight: 600; }
    .sp-sidebar .sp-brand { max-width: 150px; }
    .sp-footer { color: var(--sp-muted); font-size: .8rem; }
</style>
