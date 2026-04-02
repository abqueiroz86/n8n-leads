<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Violino Academy — Leads</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root {
  --bg:       #0d0f12;
  --bg2:      #13161b;
  --bg3:      #1a1e26;
  --bg4:      #222733;
  --border:   rgba(255,255,255,0.07);
  --border2:  rgba(255,255,255,0.12);
  --text:     #e8eaf0;
  --text2:    #8b91a1;
  --text3:    #555c6e;
  --gold:     #f0a500;
  --gold2:    #f7c84a;
  --gold-bg:  rgba(240,165,0,0.1);
  --gold-bdr: rgba(240,165,0,0.25);
  --green:    #22c55e;
  --green-bg: rgba(34,197,94,0.1);
  --red:      #ef4444;
  --red-bg:   rgba(239,68,68,0.1);
  --blue:     #60a5fa;
  --blue-bg:  rgba(96,165,250,0.1);
  --radius:   12px;
  --radius-sm:8px;
}

html { font-size: 16px; }
body {
  font-family: 'Inter', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* ── TOPBAR ── */
.topbar {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(13,15,18,0.88);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--border);
  padding: 0 1.25rem;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
}

.topbar-brand {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  flex-shrink: 0;
}

.brand-dot {
  width: 32px; height: 32px;
  background: var(--gold-bg);
  border: 1px solid var(--gold-bdr);
  border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
}

.topbar-title {
  font-family: 'Syne', sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text);
  letter-spacing: -0.01em;
}
.topbar-title span { color: var(--gold); }

.topbar-nav {
  display: flex;
  align-items: center;
  gap: 2px;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: var(--radius-sm);
  font-size: 0.8rem;
  font-weight: 400;
  color: var(--text2);
  text-decoration: none;
  transition: all 0.15s;
  white-space: nowrap;
}
.nav-link:hover { color: var(--text); background: var(--bg3); }
.nav-link.active { color: var(--gold); background: var(--gold-bg); }

.topbar-right {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-shrink: 0;
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 14px;
  border-radius: var(--radius-sm);
  font-family: 'Inter', sans-serif;
  font-size: 0.78rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.15s;
  border: none;
  white-space: nowrap;
}
.btn-ghost { background: var(--bg3); color: var(--text2); border: 1px solid var(--border); }
.btn-ghost:hover { color: var(--text); border-color: var(--border2); }
.btn-gold  { background: var(--gold); color: #000; font-weight: 600; }
.btn-gold:hover { background: var(--gold2); }

.menu-toggle {
  display: none;
  background: var(--bg3);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 7px;
  cursor: pointer;
  color: var(--text2);
  align-items: center;
  justify-content: center;
}

.mobile-nav {
  display: none;
  flex-direction: column;
  gap: 2px;
  padding: 0.75rem 1.25rem;
  background: var(--bg2);
  border-bottom: 1px solid var(--border);
}
.mobile-nav.open { display: flex; }
.mobile-nav .nav-link { padding: 10px 12px; font-size: 0.88rem; }

/* ── CONTENT ── */
.content {
  flex: 1;
  padding: 1.5rem 1.25rem 2rem;
  max-width: 1400px;
  margin: 0 auto;
  width: 100%;
}

.page-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.5rem;
  animation: fadeUp 0.4s ease both;
}

.page-header h1 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(1.4rem, 3vw, 1.9rem);
  font-weight: 700;
  letter-spacing: -0.02em;
  line-height: 1;
}
.page-header p { font-size: 0.82rem; color: var(--text2); margin-top: 4px; }

.header-actions { display: flex; gap: 8px; flex-shrink: 0; }

/* Stats */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  margin-bottom: 1.25rem;
  animation: fadeUp 0.4s ease 0.05s both;
}

.stat-card {
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1.1rem 1.25rem;
  position: relative;
  overflow: hidden;
  transition: border-color 0.2s;
}
.stat-card:hover { border-color: var(--border2); }
.stat-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 2px;
  border-radius: var(--radius) var(--radius) 0 0;
}
.stat-card.s-gold::before  { background: var(--gold); }
.stat-card.s-green::before { background: var(--green); }
.stat-card.s-blue::before  { background: var(--blue); }
.stat-card.s-red::before   { background: var(--red); }

.stat-label {
  font-size: 0.7rem;
  font-weight: 500;
  color: var(--text3);
  letter-spacing: 0.04em;
  text-transform: uppercase;
  margin-bottom: 8px;
}
.stat-value {
  font-family: 'Syne', sans-serif;
  font-size: 1.8rem;
  font-weight: 700;
  letter-spacing: -0.02em;
  line-height: 1;
}
.stat-card.s-gold  .stat-value { color: var(--gold); }
.stat-card.s-green .stat-value { color: var(--green); }
.stat-card.s-blue  .stat-value { color: var(--blue); }
.stat-card.s-red   .stat-value { color: var(--red); }
.stat-sub { font-size: 0.7rem; color: var(--text3); margin-top: 4px; }

/* Panel */
.panel {
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  animation: fadeUp 0.4s ease 0.1s both;
}

/* Filters desktop */
.filters-desktop {
  padding: 1rem 1.25rem;
  border-bottom: 1px solid var(--border);
  display: grid;
  grid-template-columns: 2fr 1.5fr 1fr 1fr 1.2fr auto;
  gap: 8px;
  align-items: end;
}

.filter-group { display: flex; flex-direction: column; gap: 5px; }
.filter-label {
  font-size: 0.65rem;
  font-weight: 500;
  color: var(--text3);
  letter-spacing: 0.06em;
  text-transform: uppercase;
}
.filter-input {
  width: 100%;
  padding: 8px 12px;
  background: var(--bg3);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  font-family: 'Inter', sans-serif;
  font-size: 0.8rem;
  color: var(--text);
  outline: none;
  transition: border-color 0.15s, background 0.15s;
}
.filter-input::placeholder { color: var(--text3); }
.filter-input:focus { border-color: var(--gold); background: var(--bg4); }
.filter-select {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23555c6e' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 10px center;
  padding-right: 2rem;
  cursor: pointer;
}
.filter-select option { background: var(--bg3); }

.btn-clear-f {
  padding: 8px 14px;
  background: transparent;
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  font-family: 'Inter', sans-serif;
  font-size: 0.75rem;
  color: var(--text3);
  cursor: pointer;
  transition: all 0.15s;
  white-space: nowrap;
  align-self: flex-end;
}
.btn-clear-f:hover { border-color: var(--red); color: var(--red); }

/* Chips */
.filter-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  padding: 0.6rem 1.25rem;
  border-bottom: 1px solid var(--border);
}
.filter-chips:empty { display: none; }

.chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 3px 10px 3px 8px;
  background: var(--gold-bg);
  border: 1px solid var(--gold-bdr);
  border-radius: 100px;
  font-size: 0.68rem;
  color: var(--gold2);
  cursor: pointer;
  transition: all 0.15s;
}
.chip:hover { background: rgba(240,165,0,0.18); }
.chip-x { font-size: 0.9rem; opacity: 0.7; line-height: 1; }

/* Table */
.table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

table { width: 100%; border-collapse: collapse; min-width: 500px; }

thead th {
  padding: 10px 16px;
  font-size: 0.65rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--text3);
  text-align: left;
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
  cursor: pointer;
  user-select: none;
  transition: color 0.15s;
  background: var(--bg2);
}
thead th:hover { color: var(--text2); }
thead th.sorted { color: var(--gold); }
.sort-icon { margin-left: 4px; opacity: 0.5; font-size: 0.7rem; }
thead th.sorted .sort-icon { opacity: 1; }

tbody tr {
  border-bottom: 1px solid var(--border);
  transition: background 0.12s;
  animation: fadeIn 0.25s ease both;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: var(--bg3); }

tbody td {
  padding: 13px 16px;
  font-size: 0.82rem;
  vertical-align: middle;
}

.td-avatar { display: flex; align-items: center; gap: 10px; }

.avatar {
  width: 34px; height: 34px;
  border-radius: 50%;
  background: var(--bg4);
  border: 1px solid var(--border);
  display: flex; align-items: center; justify-content: center;
  font-family: 'Syne', sans-serif;
  font-size: 0.65rem;
  font-weight: 700;
  color: var(--gold);
  flex-shrink: 0;
}

.td-name { font-weight: 500; color: var(--text); }
.td-phone { color: var(--text2); font-size: 0.8rem; }
.td-date { color: var(--text2); font-size: 0.78rem; white-space: nowrap; }

.badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: 100px;
  font-size: 0.68rem;
  font-weight: 500;
  white-space: nowrap;
}
.badge::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; flex-shrink:0; }
.badge-sim      { background: var(--green-bg); color: var(--green); }
.badge-nao      { background: var(--red-bg);   color: var(--red); }
.badge-pendente { background: var(--gold-bg);  color: var(--gold2); }

.td-action { text-align: right; padding-right: 12px; }

.btn-row {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 5px 10px;
  background: var(--bg3);
  border: 1px solid var(--border);
  border-radius: 6px;
  font-family: 'Inter', sans-serif;
  font-size: 0.7rem;
  color: var(--text3);
  cursor: pointer;
  transition: all 0.15s;
}
.btn-row:hover { color: var(--text); border-color: var(--border2); background: var(--bg4); }

/* Empty */
.empty-state {
  display: none;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 4rem 2rem;
  gap: 8px;
  text-align: center;
}
.empty-icon {
  width: 48px; height: 48px;
  background: var(--bg3);
  border: 1px solid var(--border);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  margin-bottom: 4px;
  color: var(--text3);
}
.empty-state h3 { font-family:'Syne',sans-serif; font-size:0.95rem; font-weight:600; color:var(--text2); }
.empty-state p { font-size:0.78rem; color:var(--text3); }

/* Footer */
.table-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 1.25rem;
  border-top: 1px solid var(--border);
  gap: 1rem;
  flex-wrap: wrap;
}
.table-count { font-size: 0.72rem; color: var(--text3); }
.pagination { display: flex; gap: 4px; align-items: center; }
.page-btn {
  min-width: 32px; height: 32px;
  padding: 0 8px;
  display: flex; align-items: center; justify-content: center;
  background: var(--bg3);
  border: 1px solid var(--border);
  border-radius: 8px;
  font-family: 'Inter', sans-serif;
  font-size: 0.75rem;
  font-weight: 500;
  color: var(--text2);
  cursor: pointer;
  transition: all 0.15s;
}
.page-btn:hover { border-color: var(--border2); color: var(--text); }
.page-btn.active { background: var(--gold); color: #000; border-color: var(--gold); font-weight: 600; }
.page-btn:disabled { opacity: 0.3; cursor: default; pointer-events: none; }

/* ── MOBILE CARDS ── */
.cards-view { display: none; flex-direction: column; gap: 10px; padding-top: 4px; }

.lead-card {
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 10px;
  animation: fadeUp 0.25s ease both;
  transition: border-color 0.15s;
}
.lead-card:hover { border-color: var(--border2); }

.card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}
.card-person { display: flex; align-items: center; gap: 10px; min-width: 0; }
.card-name {
  font-family: 'Syne', sans-serif;
  font-size: 0.88rem;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.card-bottom {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding-top: 10px;
  border-top: 1px solid var(--border);
}
.card-meta { display: flex; flex-direction: column; gap: 4px; }
.card-phone, .card-date {
  display: flex;
  align-items: center;
  gap: 5px;
  font-size: 0.75rem;
  color: var(--text2);
}
.card-date { font-size: 0.7rem; color: var(--text3); }

/* Mobile filter toggle */
.mobile-filter-toggle {
  display: none;
  width: 100%;
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px;
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  font-family: 'Inter', sans-serif;
  font-size: 0.82rem;
  color: var(--text2);
  cursor: pointer;
  margin-bottom: 12px;
  transition: all 0.15s;
}
.mobile-filter-toggle:hover { border-color: var(--border2); }

.mobile-filters-panel {
  display: none;
  flex-direction: column;
  gap: 10px;
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1rem;
  margin-bottom: 1rem;
}
.mobile-filters-panel.open { display: flex; }

/* Mobile cards footer */
.mobile-footer {
  display: none;
  margin-top: 1rem;
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 0.75rem 1rem;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
}
.mobile-footer.show { display: flex; }

/* Animations */
@keyframes fadeUp  { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeIn  { from { opacity:0; } to { opacity:1; } }

/* ── BREAKPOINTS ── */
@media (max-width: 1100px) {
  .stats-grid { grid-template-columns: repeat(2,1fr); }
  .filters-desktop { grid-template-columns: 1fr 1fr 1fr; }
}

@media (max-width: 768px) {
  .topbar-nav { display: none; }
  .menu-toggle { display: flex; }
  .topbar-right .btn-gold { display: none; }
  .filters-desktop { display: none; }
  .panel .table-wrap { display: none; }
  .panel .table-footer { display: none; }
  .panel .filter-chips { display: none; }
  .cards-view { display: flex; }
  .mobile-filter-toggle { display: flex; }
  .page-header { flex-direction: column; align-items: flex-start; }
}

@media (max-width: 540px) {
  .stats-grid { grid-template-columns: 1fr 1fr; }
  .stat-value { font-size: 1.5rem; }
  .content { padding: 1rem; }
  .topbar { padding: 0 1rem; }
  .topbar-title { font-size: 0.82rem; }
}
</style>
</head>
<body>

<header class="topbar">
  <a class="topbar-brand" href="#">
    <div class="brand-dot">
      <svg width="16" height="16" viewBox="0 0 36 36" fill="none">
        <path d="M18 4C18 4 14 8 14 14C14 18 16 20 18 22C20 20 22 18 22 14C22 8 18 4 18 4Z" fill="#f0a500"/>
        <path d="M18 22L18 30" stroke="#f0a500" stroke-width="2" stroke-linecap="round"/>
        <path d="M14 27L22 27" stroke="#f0a500" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </div>
    <span class="topbar-title">Violino <span>Academy</span></span>
  </a>

  <nav class="topbar-nav">
    <a class="nav-link" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <a class="nav-link active" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Leads
    </a>
    <a class="nav-link" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Agendamentos
    </a>
    <a class="nav-link" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
      Relatórios
    </a>
  </nav>

  <div class="topbar-right">
    <button class="btn btn-ghost" onclick="exportCSV()">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Exportar
    </button>
    <button class="btn btn-gold">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Novo lead
    </button>
    <button class="menu-toggle" onclick="toggleMenu()">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
  </div>
</header>

<div class="mobile-nav" id="mobileNav">
  <a class="nav-link" href="#">Dashboard</a>
  <a class="nav-link active" href="#">Leads</a>
  <a class="nav-link" href="#">Agendamentos</a>
  <a class="nav-link" href="#">Relatórios</a>
  <div style="height:1px;background:var(--border);margin:4px 0"></div>
  <a class="nav-link" href="#" style="color:var(--red)">Sair</a>
</div>

<div class="content">

  <div class="page-header">
    <div>
      <h1>Leads</h1>
      <p>Contatos captados pelo atendimento automático via WhatsApp</p>
    </div>
    <div class="header-actions">
      <button class="btn btn-ghost" onclick="exportCSV()">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        CSV
      </button>
      <button class="btn btn-gold">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Novo
      </button>
    </div>
  </div>

  <div class="stats-grid">
    <div class="stat-card s-gold">
      <div class="stat-label">Total de leads</div>
      <div class="stat-value" id="statTotal">—</div>
      <div class="stat-sub">todos os registros</div>
    </div>
    <div class="stat-card s-blue">
      <div class="stat-label">Este mês</div>
      <div class="stat-value" id="statMes">—</div>
      <div class="stat-sub" id="statMesLabel">—</div>
    </div>
    <div class="stat-card s-green">
      <div class="stat-label">Convertidos</div>
      <div class="stat-value" id="statConv">—</div>
      <div class="stat-sub">aulas confirmadas</div>
    </div>
    <div class="stat-card s-red">
      <div class="stat-label">Taxa de conversão</div>
      <div class="stat-value" id="statTaxa">—</div>
      <div class="stat-sub">do total captado</div>
    </div>
  </div>

  <!-- Mobile filter toggle -->
  <button class="mobile-filter-toggle" onclick="toggleMobileFilters()">
    <span style="display:flex;align-items:center;gap:8px">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="11" y1="18" x2="13" y2="18"/></svg>
      Filtros
    </span>
    <span id="mobileFilterCount" style="font-size:0.7rem;color:var(--gold)"></span>
  </button>

  <!-- Mobile filters panel -->
  <div class="mobile-filters-panel" id="mobileFiltersPanel">
    <div class="filter-group">
      <label class="filter-label">Nome</label>
      <input class="filter-input" type="text" id="mfNome" placeholder="Buscar por nome..." oninput="syncFilters('nome',this.value)">
    </div>
    <div class="filter-group">
      <label class="filter-label">Celular</label>
      <input class="filter-input" type="text" id="mfCelular" placeholder="(16) 9..." oninput="syncFilters('celular',this.value)">
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
      <div class="filter-group">
        <label class="filter-label">Data de</label>
        <input class="filter-input" type="date" id="mfDataDe" oninput="syncFilters('dataDe',this.value)">
      </div>
      <div class="filter-group">
        <label class="filter-label">Data até</label>
        <input class="filter-input" type="date" id="mfDataAte" oninput="syncFilters('dataAte',this.value)">
      </div>
    </div>
    <div class="filter-group">
      <label class="filter-label">Conversão</label>
      <select class="filter-input filter-select" id="mfConversao" onchange="syncFilters('conversao',this.value)">
        <option value="">Todos</option>
        <option value="sim">Convertido</option>
        <option value="pendente">Pendente</option>
        <option value="nao">Não convertido</option>
      </select>
    </div>
    <button class="btn-clear-f" onclick="clearFilters()">Limpar filtros</button>
  </div>

  <!-- Desktop panel -->
  <div class="panel">
    <div class="filters-desktop">
      <div class="filter-group">
        <label class="filter-label">Nome</label>
        <input class="filter-input" type="text" id="fNome" placeholder="Buscar por nome..." oninput="syncFilters('nome',this.value)">
      </div>
      <div class="filter-group">
        <label class="filter-label">Celular</label>
        <input class="filter-input" type="text" id="fCelular" placeholder="(16) 9..." oninput="syncFilters('celular',this.value)">
      </div>
      <div class="filter-group">
        <label class="filter-label">Data inicial</label>
        <input class="filter-input" type="date" id="fDataDe" oninput="syncFilters('dataDe',this.value)">
      </div>
      <div class="filter-group">
        <label class="filter-label">Data final</label>
        <input class="filter-input" type="date" id="fDataAte" oninput="syncFilters('dataAte',this.value)">
      </div>
      <div class="filter-group">
        <label class="filter-label">Conversão</label>
        <select class="filter-input filter-select" id="fConversao" onchange="syncFilters('conversao',this.value)">
          <option value="">Todos</option>
          <option value="sim">Convertido</option>
          <option value="pendente">Pendente</option>
          <option value="nao">Não convertido</option>
        </select>
      </div>
      <button class="btn-clear-f" onclick="clearFilters()">Limpar</button>
    </div>

    <div class="filter-chips" id="filterChips"></div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th onclick="sortBy('nome')">Nome <span class="sort-icon" id="sort-nome">↕</span></th>
            <th onclick="sortBy('celular')">Celular <span class="sort-icon" id="sort-celular">↕</span></th>
            <th onclick="sortBy('data')">Data <span class="sort-icon" id="sort-data">↕</span></th>
            <th onclick="sortBy('conversao')">Conversão <span class="sort-icon" id="sort-conversao">↕</span></th>
            <th></th>
          </tr>
        </thead>
        <tbody id="leadsBody">
          {{-- @foreach ($leads as $lead)
          <tr style="animation-delay:${i*0.03}s">
            <td><div class="td-avatar"><div class="avatar">${initials(lead.nome)}</div><span class="td-name">{{ $lead->name }}</span></div></td>
            <td class="td-phone">${l.celular}</td>
            <td class="td-date">${fmtDate(l.data)}</td>
            <td>${badgeHtml(l.conversao)}</td>
            <td class="td-action"><button class="btn-row">Ver <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button></td>
          </tr>
            {{-- <tr>
              <td>{{ $lead->name }}</td>
              <td>{{ $lead->phone }}</td>
              <td>{{ $lead->date }}</td>
              <td>{{ $lead->bought ? 'Sim' : 'Não' }}</td>
            </tr>
          @endforeach --}}
        </tbody
      </table>
      <div id="emptyState" class="empty-state">
        <div class="empty-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <h3>Nenhum lead encontrado</h3>
        <p>Tente ajustar os filtros de pesquisa</p>
      </div>
    </div>

    <div class="table-footer">
      <span class="table-count" id="tableCount"></span>
      <div class="pagination" id="pagination"></div>
    </div>
  </div>

  <!-- Mobile cards -->
  <div class="cards-view" id="cardsView"></div>

  <div class="mobile-footer" id="mobileFooter">
    <span class="table-count" id="mTableCount"></span>
    <div class="pagination" id="mPagination"></div>
  </div>

</div>

<script>
const LEADS = @json($leads);
console.log(LEADS);
// const LEADS = [
//   {id:1,  nome:'Ana Carolina Ferreira',   celular:'(16) 99812-3344', data:'2026-03-28', conversao:'sim'},
//   {id:2,  nome:'Bruno Henrique Oliveira', celular:'(16) 98765-4321', data:'2026-03-27', conversao:'pendente'},
//   {id:3,  nome:'Camila Santos',           celular:'(16) 97654-3210', data:'2026-03-26', conversao:'nao'},
//   {id:4,  nome:'Diego Almeida',           celular:'(16) 99123-4567', data:'2026-03-25', conversao:'sim'},
//   {id:5,  nome:'Elaine Rodrigues',        celular:'(16) 98234-5678', data:'2026-03-24', conversao:'pendente'},
//   {id:6,  nome:'Fábio Costa',             celular:'(16) 97345-6789', data:'2026-03-22', conversao:'sim'},
//   {id:7,  nome:'Gabriela Nunes',          celular:'(16) 99456-7890', data:'2026-03-20', conversao:'nao'},
//   {id:8,  nome:'Henrique Lima',           celular:'(16) 98567-8901', data:'2026-03-19', conversao:'sim'},
//   {id:9,  nome:'Isabela Martins',         celular:'(16) 97678-9012', data:'2026-03-17', conversao:'pendente'},
//   {id:10, nome:'João Pedro Silva',        celular:'(16) 99789-0123', data:'2026-03-15', conversao:'sim'},
//   {id:11, nome:'Karen Souza',             celular:'(16) 98890-1234', data:'2026-03-12', conversao:'nao'},
//   {id:12, nome:'Lucas Pereira',           celular:'(16) 97901-2345', data:'2026-03-10', conversao:'pendente'},
//   {id:13, nome:'Mariana Azevedo',         celular:'(16) 99012-3456', data:'2026-03-08', conversao:'sim'},
//   {id:14, nome:'Nicolas Carvalho',        celular:'(16) 98123-4567', data:'2026-03-05', conversao:'sim'},
//   {id:15, nome:'Olivia Teixeira',         celular:'(16) 97234-5678', data:'2026-03-03', conversao:'pendente'},
//   {id:16, nome:'Paulo Ribeiro',           celular:'(16) 99345-6789', data:'2026-02-28', conversao:'nao'},
//   {id:17, nome:'Rafaela Gomes',           celular:'(16) 98456-7890', data:'2026-02-25', conversao:'sim'},
//   {id:18, nome:'Samuel Barbosa',          celular:'(16) 97567-8901', data:'2026-02-22', conversao:'pendente'},
// ];

const PER_PAGE = 10;
let filtered = [...LEADS], currentPage = 1, sortField = 'data', sortDir = -1, activeFilters = {};

const initials = n => n.split(' ').slice(0,2).map(x=>x[0]).join('').toUpperCase();
const fmtDate  = d => { const [y,m,day]=d.split('-'); return `${day}/${m}/${y}`; };

function badgeHtml(c) {
  const m = {sim:['badge-sim','Convertido'],nao:['badge-nao','Não conv.'],pendente:['badge-pendente','Pendente']};
  const [cls,lbl] = m[c]||['badge-pendente','—'];
  return `<span class="badge ${cls}">${lbl}</span>`;
}

function render() {
  const start = (currentPage-1)*PER_PAGE;
  const page  = filtered.slice(start, start+PER_PAGE);
  const tbody = document.getElementById('leadsBody');
  const empty = document.getElementById('emptyState');
  const cards = document.getElementById('cardsView');
  const mfoot = document.getElementById('mobileFooter');
  mfoot.classList.remove('show');

  if (!filtered.length) {
    tbody.innerHTML = '';
    empty.style.display = 'flex';
    cards.innerHTML = `<div style="text-align:center;padding:3rem 1rem;color:var(--text3);font-size:0.82rem">Nenhum lead encontrado</div>`;
    // mfoot.classList.remove('show');
    document.getElementById('tableCount').textContent = '0 registros';
    document.getElementById('mTableCount').textContent = '0 registros';
    document.getElementById('pagination').innerHTML = '';
    document.getElementById('mPagination').innerHTML = '';
    return;
  }

  empty.style.display = 'none';
  // mfoot.classList.add('show');

  tbody.innerHTML = page.map((l,i) => `
    <tr style="animation-delay:${i*0.03}s">
      <td><div class="td-avatar"><div class="avatar">${initials(l.nome)}</div><span class="td-name">${l.nome}</span></div></td>
      <td class="td-phone">${l.celular}</td>
      <td class="td-date">${fmtDate(l.data)}</td>
      <td>${badgeHtml(l.conversao)}</td>
      <td class="td-action"><button class="btn-row">Ver <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button></td>
    </tr>
  `).join('');

  cards.innerHTML = page.map((l,i) => `
    <div class="lead-card" style="animation-delay:${i*0.04}s">
      <div class="card-top">
        <div class="card-person">
          <div class="avatar">${initials(l.nome)}</div>
          <span class="card-name">${l.nome}</span>
        </div>
        ${badgeHtml(l.conversao)}
      </div>
      <div class="card-bottom">
        <div class="card-meta">
          <div class="card-phone">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.96a16 16 0 0 0 6 6l.94-.94a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            ${l.celular}
          </div>
          <div class="card-date">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            ${fmtDate(l.data)}
          </div>
        </div>
        <button class="btn-row" style="font-size:0.72rem">Detalhes <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
      </div>
    </div>
  `).join('');

  const total = filtered.length;
  const s = Math.min(start+1,total), e = Math.min(start+PER_PAGE,total);
  const txt = `${s}–${e} de ${total} registro${total!==1?'s':''}`;
  document.getElementById('tableCount').textContent = txt;
  document.getElementById('mTableCount').textContent = txt;
  renderPag('pagination'); renderPag('mPagination');
  updateStats(); renderChips();
}

function renderPag(id) {
  const total = Math.ceil(filtered.length/PER_PAGE);
  const el = document.getElementById(id);
  if (total<=1) { el.innerHTML=''; return; }
  let h = `<button class="page-btn" onclick="goPage(${currentPage-1})" ${currentPage===1?'disabled':''}>‹</button>`;
  for (let i=1;i<=total;i++) h+=`<button class="page-btn ${i===currentPage?'active':''}" onclick="goPage(${i})">${i}</button>`;
  h+=`<button class="page-btn" onclick="goPage(${currentPage+1})" ${currentPage===total?'disabled':''}>›</button>`;
  el.innerHTML=h;
}

function goPage(p) {
  const total=Math.ceil(filtered.length/PER_PAGE);
  if(p<1||p>total) return;
  currentPage=p; render();
  window.scrollTo({top:0,behavior:'smooth'});
}

function updateStats() {
  const now = new Date();
  // const mes = LEADS.filter(l=>{const d=new Date(l.data);return d.getMonth()===now.getMonth()&&d.getFullYear()===now.getFullYear();}).length;
  const mes = LEADS.filter(l => {
    const [ano, mes, dia] = l.data.split('-').map(Number);

    return ano === now.getFullYear() &&
          (mes - 1) === now.getMonth();
  }).length;
  const conv = LEADS.filter(l=>l.conversao==='sim').length;
  document.getElementById('statTotal').textContent = LEADS.length;
  document.getElementById('statMes').textContent = mes;
  document.getElementById('statConv').textContent = conv;
  document.getElementById('statTaxa').textContent = Math.round((conv/LEADS.length)*100)+'%';
  const meses=['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
  document.getElementById('statMesLabel').textContent = `${meses[now.getMonth()]} ${now.getFullYear()}`;
}

function syncFilters(key,val) {
  if(val) activeFilters[key]=val; else delete activeFilters[key];
  applyFilters(); updateMFC();
}

function applyFilters() {
  filtered = LEADS.filter(l => {
    if(activeFilters.nome    && !l.nome.toLowerCase().includes(activeFilters.nome.toLowerCase())) return false;
    if(activeFilters.celular && !l.celular.includes(activeFilters.celular)) return false;
    if(activeFilters.dataDe  && l.data<activeFilters.dataDe) return false;
    if(activeFilters.dataAte && l.data>activeFilters.dataAte) return false;
    if(activeFilters.conversao && l.conversao!==activeFilters.conversao) return false;
    return true;
  });
  sortData(); currentPage=1; render();
}

function renderChips() {
  const labels={nome:'Nome',celular:'Celular',dataDe:'De',dataAte:'Até',conversao:'Conversão'};
  document.getElementById('filterChips').innerHTML = Object.entries(activeFilters).map(([k,v])=>
    `<span class="chip" onclick="removeFilter('${k}')"><span>${labels[k]}: ${v}</span><span class="chip-x">×</span></span>`
  ).join('');
}

function removeFilter(key) {
  delete activeFilters[key];
  const m={nome:['fNome','mfNome'],celular:['fCelular','mfCelular'],dataDe:['fDataDe','mfDataDe'],dataAte:['fDataAte','mfDataAte'],conversao:['fConversao','mfConversao']};
  (m[key]||[]).forEach(id=>{const el=document.getElementById(id);if(el)el.value='';});
  applyFilters(); updateMFC();
}

function clearFilters() {
  activeFilters={};
  ['fNome','fCelular','fDataDe','fDataAte','fConversao','mfNome','mfCelular','mfDataDe','mfDataAte','mfConversao']
    .forEach(id=>{const el=document.getElementById(id);if(el)el.value='';});
  filtered=[...LEADS]; sortData(); currentPage=1; render(); updateMFC();
}

function updateMFC() {
  const n=Object.keys(activeFilters).length;
  document.getElementById('mobileFilterCount').textContent=n?`${n} ativo${n>1?'s':''}` :'';
}

function sortBy(field) {
  if(sortField===field) sortDir*=-1; else{sortField=field;sortDir=1;}
  document.querySelectorAll('thead th').forEach(th=>th.classList.remove('sorted'));
  document.querySelectorAll('.sort-icon').forEach(el=>el.textContent='↕');
  const icon=document.getElementById(`sort-${field}`);
  if(icon){icon.textContent=sortDir===1?'↑':'↓';icon.closest('th').classList.add('sorted');}
  sortData(); render();
}

function sortData() {
  filtered.sort((a,b)=>{
    let av=a[sortField],bv=b[sortField];
    if(typeof av==='string'){av=av.toLowerCase();bv=bv.toLowerCase();}
    return av<bv?-sortDir:av>bv?sortDir:0;
  });
}

function exportCSV() {
  const rows=[['Nome','Celular','Data','Conversão']];
  filtered.forEach(l=>rows.push([l.nome,l.celular,fmtDate(l.data),l.conversao]));
  const csv=rows.map(r=>r.map(v=>`"${v}"`).join(',')).join('\n');
  const a=document.createElement('a');
  a.href='data:text/csv;charset=utf-8,'+encodeURIComponent(csv);
  a.download='leads_violino_academy.csv';
  a.click();
}

function toggleMenu(){document.getElementById('mobileNav').classList.toggle('open');}
function toggleMobileFilters(){document.getElementById('mobileFiltersPanel').classList.toggle('open');}

sortData(); render();
</script>
</body>
</html>
