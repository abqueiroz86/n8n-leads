<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Switch Tech — Leads</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300&family=DM+Mono:wght@300;400&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --ink: #1a1410;
    --ink-soft: #4a3f35;
    --paper: #f7f3ee;
    --paper-mid: #ede7df;
    --paper-dark: #e4ddd4;
    --gold: #b8935a;
    --gold-light: #d4b483;
    --gold-pale: #f0e6d3;
    --red: #8b2e1a;
    --green: #2a5c3f;
    --green-pale: #e8f2ec;
    --border: rgba(184,147,90,0.25);
  }

  html, body {
    height: 100%;
    background: var(--paper);
    color: var(--ink);
    font-family: 'DM Mono', monospace;
  }

  body {
    display: grid;
    grid-template-columns: 240px 1fr;
    min-height: 100vh;
  }

  /* ── SIDEBAR ── */
  .sidebar {
    background: var(--ink);
    display: flex;
    flex-direction: column;
    padding: 2rem 1.5rem;
    position: relative;
    overflow: hidden;
  }

  .sidebar::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      repeating-linear-gradient(0deg, transparent, transparent 60px, rgba(184,147,90,0.04) 60px, rgba(184,147,90,0.04) 61px),
      repeating-linear-gradient(90deg, transparent, transparent 60px, rgba(184,147,90,0.04) 60px, rgba(184,147,90,0.04) 61px);
    pointer-events: none;
  }

  .brand-mark {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 2.5rem;
    position: relative;
    z-index: 1;
  }

  .brand-icon { width: 28px; height: 28px; }

  .brand-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 0.85rem;
    font-weight: 300;
    letter-spacing: 0.18em;
    color: var(--gold-light);
    text-transform: uppercase;
    line-height: 1.3;
  }

  .nav {
    display: flex;
    flex-direction: column;
    gap: 2px;
    position: relative;
    z-index: 1;
    flex: 1;
  }

  .nav-section {
    font-size: 0.55rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: rgba(247,243,238,0.2);
    padding: 0.4rem 0.75rem;
    margin-top: 1rem;
  }

  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.6rem 0.75rem;
    border-radius: 2px;
    font-size: 0.68rem;
    letter-spacing: 0.06em;
    color: rgba(247,243,238,0.45);
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
    cursor: pointer;
  }

  .nav-item:hover { background: rgba(184,147,90,0.08); color: rgba(247,243,238,0.7); }
  .nav-item.active { background: rgba(184,147,90,0.12); color: var(--gold-light); }

  .nav-item svg { opacity: 0.7; flex-shrink: 0; }
  .nav-item.active svg { opacity: 1; }

  .sidebar-bottom {
    position: relative;
    z-index: 1;
    border-top: 1px solid rgba(184,147,90,0.15);
    padding-top: 1rem;
  }

  .user-row {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .user-avatar {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: rgba(184,147,90,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.6rem;
    color: var(--gold-light);
    letter-spacing: 0.05em;
    flex-shrink: 0;
  }

  .user-info { flex: 1; min-width: 0; }

  .user-name {
    font-size: 0.65rem;
    color: rgba(247,243,238,0.6);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .user-role {
    font-size: 0.55rem;
    color: rgba(247,243,238,0.25);
    letter-spacing: 0.05em;
  }

  /* ── MAIN ── */
  .main {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    height: 100vh;
  }

  /* Top bar */
  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 2rem;
    border-bottom: 1px solid var(--border);
    background: var(--paper);
    flex-shrink: 0;
    animation: fadeDown 0.4s ease both;
  }

  .topbar-left h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.5rem;
    font-weight: 300;
    color: var(--ink);
    line-height: 1;
  }

  .topbar-left p {
    font-size: 0.62rem;
    color: var(--ink-soft);
    margin-top: 3px;
    letter-spacing: 0.03em;
    opacity: 0.6;
  }

  .topbar-right {
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 0.55rem 1rem;
    border-radius: 2px;
    font-family: 'DM Mono', monospace;
    font-size: 0.62rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.15s;
    border: none;
  }

  .btn-ghost {
    background: transparent;
    color: var(--ink-soft);
    border: 1px solid var(--border);
  }

  .btn-ghost:hover { border-color: var(--gold); color: var(--gold); }

  .btn-primary {
    background: var(--ink);
    color: var(--gold-light);
  }

  .btn-primary:hover { background: #2d2620; }

  /* Stats strip */
  .stats-strip {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-bottom: 1px solid var(--border);
    flex-shrink: 0;
    animation: fadeDown 0.4s ease 0.05s both;
  }

  .stat-card {
    padding: 1rem 2rem;
    border-right: 1px solid var(--border);
  }

  .stat-card:last-child { border-right: none; }

  .stat-eyebrow {
    font-size: 0.58rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ink-soft);
    opacity: 0.6;
    margin-bottom: 4px;
  }

  .stat-value {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.6rem;
    font-weight: 600;
    color: var(--ink);
    line-height: 1;
  }

  .stat-value.gold { color: var(--gold); }
  .stat-value.green { color: var(--green); }

  .stat-delta {
    font-size: 0.58rem;
    color: var(--green);
    margin-top: 2px;
  }

  /* Filters */
  .filters-bar {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 2rem;
    border-bottom: 1px solid var(--border);
    background: var(--paper);
    flex-shrink: 0;
    flex-wrap: wrap;
    animation: fadeDown 0.4s ease 0.1s both;
  }

  .filter-group {
    display: flex;
    flex-direction: column;
    gap: 3px;
    flex: 1;
    min-width: 140px;
  }

  .filter-label {
    font-size: 0.55rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ink-soft);
    opacity: 0.5;
  }

  .filter-input {
    padding: 0.45rem 0.75rem;
    background: var(--paper-mid);
    border: 1px solid var(--border);
    border-radius: 2px;
    font-family: 'DM Mono', monospace;
    font-size: 0.7rem;
    color: var(--ink);
    outline: none;
    transition: border-color 0.15s, background 0.15s;
    width: 100%;
  }

  .filter-input::placeholder { color: rgba(74,63,53,0.3); }
  .filter-input:focus { border-color: var(--gold); background: #fff; }

  .filter-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%234a3f35' stroke-width='1.2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.6rem center;
    padding-right: 2rem;
    cursor: pointer;
  }

  .btn-clear {
    align-self: flex-end;
    padding: 0.45rem 0.75rem;
    background: transparent;
    border: 1px solid var(--border);
    border-radius: 2px;
    font-family: 'DM Mono', monospace;
    font-size: 0.6rem;
    letter-spacing: 0.08em;
    color: var(--ink-soft);
    cursor: pointer;
    transition: all 0.15s;
    white-space: nowrap;
  }

  .btn-clear:hover { border-color: var(--red); color: var(--red); }

  /* Table area */
  .table-area {
    flex: 1;
    overflow-y: auto;
    padding: 0 2rem 2rem;
    animation: fadeUp 0.4s ease 0.15s both;
  }

  .table-area::-webkit-scrollbar { width: 4px; }
  .table-area::-webkit-scrollbar-track { background: transparent; }
  .table-area::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
  }

  thead th {
    font-size: 0.58rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--ink-soft);
    opacity: 0.6;
    text-align: left;
    padding: 0.6rem 1rem;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
    cursor: pointer;
    user-select: none;
    transition: color 0.15s;
  }

  thead th:hover { color: var(--gold); opacity: 1; }

  thead th .sort-icon {
    display: inline-block;
    margin-left: 4px;
    opacity: 0.4;
    font-size: 0.5rem;
  }

  thead th.sorted { color: var(--gold); opacity: 1; }
  thead th.sorted .sort-icon { opacity: 1; }

  tbody tr {
    border-bottom: 1px solid rgba(184,147,90,0.08);
    transition: background 0.12s;
    animation: fadeUp 0.3s ease both;
  }

  tbody tr:hover { background: var(--gold-pale); }

  tbody td {
    padding: 0.85rem 1rem;
    font-size: 0.72rem;
    color: var(--ink);
    vertical-align: middle;
  }

  .td-name {
    font-weight: 400;
    color: var(--ink);
  }

  .td-phone {
    color: var(--ink-soft);
    letter-spacing: 0.03em;
  }

  .td-date {
    color: var(--ink-soft);
    font-size: 0.68rem;
  }

  .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 2px;
    font-size: 0.6rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    white-space: nowrap;
  }

  .badge-sim {
    background: var(--green-pale);
    color: var(--green);
  }

  .badge-nao {
    background: rgba(139,46,26,0.07);
    color: var(--red);
  }

  .badge-pendente {
    background: rgba(184,147,90,0.12);
    color: #7a5c28;
  }

  .badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
  }

  .td-actions {
    text-align: right;
  }

  .btn-row {
    background: none;
    border: none;
    color: var(--ink-soft);
    cursor: pointer;
    padding: 4px;
    opacity: 0.4;
    transition: opacity 0.15s;
    font-size: 0.65rem;
    font-family: 'DM Mono', monospace;
    letter-spacing: 0.05em;
  }

  .btn-row:hover { opacity: 1; color: var(--gold); }

  /* Empty state */
  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
  }

  .empty-state p {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.2rem;
    font-weight: 300;
    font-style: italic;
    color: var(--ink-soft);
    opacity: 0.5;
  }

  .empty-state span {
    display: block;
    font-family: 'DM Mono', monospace;
    font-size: 0.62rem;
    margin-top: 0.5rem;
    color: var(--ink-soft);
    opacity: 0.3;
    letter-spacing: 0.05em;
  }

  /* Footer */
  .table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 2rem;
    border-top: 1px solid var(--border);
    background: var(--paper);
    flex-shrink: 0;
  }

  .table-count {
    font-size: 0.62rem;
    color: var(--ink-soft);
    opacity: 0.5;
    letter-spacing: 0.05em;
  }

  .pagination {
    display: flex;
    gap: 4px;
    align-items: center;
  }

  .page-btn {
    width: 28px; height: 28px;
    display: flex; align-items: center; justify-content: center;
    border: 1px solid var(--border);
    border-radius: 2px;
    background: none;
    font-family: 'DM Mono', monospace;
    font-size: 0.65rem;
    color: var(--ink-soft);
    cursor: pointer;
    transition: all 0.15s;
  }

  .page-btn:hover { border-color: var(--gold); color: var(--gold); }
  .page-btn.active { background: var(--ink); color: var(--gold-light); border-color: var(--ink); }
  .page-btn:disabled { opacity: 0.3; cursor: default; }

  @keyframes fadeUp   { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes fadeDown { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }

  @media (max-width: 900px) {
    body { grid-template-columns: 1fr; }
    .sidebar { display: none; }
  }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="brand-mark">
    <svg class="brand-icon" viewBox="0 0 36 36" fill="none">
      <path d="M18 4C18 4 14 8 14 14C14 18 16 20 18 22C20 20 22 18 22 14C22 8 18 4 18 4Z" fill="#b8935a" opacity="0.8"/>
      <path d="M18 22L18 32" stroke="#b8935a" stroke-width="1.5" stroke-linecap="round"/>
      <path d="M14 28L22 28" stroke="#b8935a" stroke-width="1.5" stroke-linecap="round"/>
      <path d="M10 14C10 14 6 16 6 20C6 23 8 25 10 26" stroke="#d4b483" stroke-width="1" stroke-linecap="round" opacity="0.5"/>
      <path d="M26 14C26 14 30 16 30 20C30 23 28 25 26 26" stroke="#d4b483" stroke-width="1" stroke-linecap="round" opacity="0.5"/>
    </svg>
    <span class="brand-name">Switch<br>Tech</span>
  </div>

  <nav class="nav">
    <span class="nav-section">Principal</span>
    <a class="nav-item" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
      Dashboard
    </a>
    <a class="nav-item active" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Leads
    </a>
    <a class="nav-item" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Agendamentos
    </a>
    <span class="nav-section">Relatórios</span>
    <a class="nav-item" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
      Conversões
    </a>
    <a class="nav-item" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      Histórico
    </a>
    <span class="nav-section">Sistema</span>
    <a class="nav-item" href="#">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
      Configurações
    </a>
  </nav>

  <div class="sidebar-bottom">
    <div class="user-row">
      <div class="user-avatar">AB</div>
      <div class="user-info">
        <div class="user-name">Admin</div>
        <div class="user-role">Administrador</div>
      </div>
    </div>
  </div>
</aside>

<!-- MAIN -->
<main class="main">

  <!-- Topbar -->
  <div class="topbar">
    <div class="topbar-left">
      <h1>Leads</h1>
      <p>Contatos captados pelo atendimento automático</p>
    </div>
    <div class="topbar-right">
      <button class="btn btn-ghost" onclick="exportCSV()">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Exportar CSV
      </button>
      <button class="btn btn-primary">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Novo lead
      </button>
    </div>
  </div>

  <!-- Stats strip -->
  <div class="stats-strip">
    <div class="stat-card">
      <div class="stat-eyebrow">Total de leads</div>
      <div class="stat-value" id="statTotal">—</div>
    </div>
    <div class="stat-card">
      <div class="stat-eyebrow">Este mês</div>
      <div class="stat-value gold" id="statMes">—</div>
    </div>
    <div class="stat-card">
      <div class="stat-eyebrow">Convertidos</div>
      <div class="stat-value green" id="statConv">—</div>
    </div>
    <div class="stat-card">
      <div class="stat-eyebrow">Taxa de conversão</div>
      <div class="stat-value gold" id="statTaxa">—</div>
    </div>
  </div>

  <!-- Filters -->
  <div class="filters-bar">
    <div class="filter-group">
      <label class="filter-label">Nome</label>
      <input class="filter-input" type="text" id="fNome" placeholder="Buscar por nome..." oninput="applyFilters()">
    </div>
    <div class="filter-group">
      <label class="filter-label">Celular</label>
      <input class="filter-input" type="text" id="fCelular" placeholder="(16) 9..." oninput="applyFilters()">
    </div>
    <div class="filter-group">
      <label class="filter-label">Data inicial</label>
      <input class="filter-input" type="date" id="fDataDe" oninput="applyFilters()">
    </div>
    <div class="filter-group">
      <label class="filter-label">Data final</label>
      <input class="filter-input" type="date" id="fDataAte" oninput="applyFilters()">
    </div>
    <div class="filter-group">
      <label class="filter-label">Conversão</label>
      <select class="filter-input filter-select" id="fConversao" onchange="applyFilters()">
        <option value="">Todos</option>
        <option value="sim">Convertido</option>
        <option value="pendente">Pendente</option>
        <option value="nao">Não convertido</option>
      </select>
    </div>
    <button class="btn-clear" onclick="clearFilters()">Limpar filtros</button>
  </div>

  <!-- Table -->
  <div class="table-area">
    <table id="leadsTable">
      <thead>
        <tr>
          <th onclick="sortBy('nome')">Nome <span class="sort-icon" id="sort-nome">↕</span></th>
          <th onclick="sortBy('celular')">Celular <span class="sort-icon" id="sort-celular">↕</span></th>
          <th onclick="sortBy('data')">Data <span class="sort-icon" id="sort-data">↕</span></th>
          <th onclick="sortBy('conversao')">Conversão <span class="sort-icon" id="sort-conversao">↕</span></th>
          <th></th>
        </tr>
      </thead>
      <tbody id="leadsBody"></tbody>
    </table>
    <div id="emptyState" class="empty-state" style="display:none">
      <p>Nenhum lead encontrado</p>
      <span>Tente ajustar os filtros de pesquisa</span>
    </div>
  </div>

  <!-- Footer pagination -->
  <div class="table-footer">
    <span class="table-count" id="tableCount"></span>
    <div class="pagination" id="pagination"></div>
  </div>

</main>

<script>
const LEADS = [
  { id:1,  nome:'Ana Carolina Ferreira',   celular:'(16) 99812-3344', data:'2026-03-28', conversao:'sim' },
  { id:2,  nome:'Bruno Henrique Oliveira', celular:'(16) 98765-4321', data:'2026-03-27', conversao:'pendente' },
  { id:3,  nome:'Camila Santos',           celular:'(16) 97654-3210', data:'2026-03-26', conversao:'nao' },
  { id:4,  nome:'Diego Almeida',           celular:'(16) 99123-4567', data:'2026-03-25', conversao:'sim' },
  { id:5,  nome:'Elaine Rodrigues',        celular:'(16) 98234-5678', data:'2026-03-24', conversao:'pendente' },
  { id:6,  nome:'Fábio Costa',             celular:'(16) 97345-6789', data:'2026-03-22', conversao:'sim' },
  { id:7,  nome:'Gabriela Nunes',          celular:'(16) 99456-7890', data:'2026-03-20', conversao:'nao' },
  { id:8,  nome:'Henrique Lima',           celular:'(16) 98567-8901', data:'2026-03-19', conversao:'sim' },
  { id:9,  nome:'Isabela Martins',         celular:'(16) 97678-9012', data:'2026-03-17', conversao:'pendente' },
  { id:10, nome:'João Pedro Silva',        celular:'(16) 99789-0123', data:'2026-03-15', conversao:'sim' },
  { id:11, nome:'Karen Souza',             celular:'(16) 98890-1234', data:'2026-03-12', conversao:'nao' },
  { id:12, nome:'Lucas Pereira',           celular:'(16) 97901-2345', data:'2026-03-10', conversao:'pendente' },
  { id:13, nome:'Mariana Azevedo',         celular:'(16) 99012-3456', data:'2026-03-08', conversao:'sim' },
  { id:14, nome:'Nicolas Carvalho',        celular:'(16) 98123-4567', data:'2026-03-05', conversao:'sim' },
  { id:15, nome:'Olivia Teixeira',         celular:'(16) 97234-5678', data:'2026-03-03', conversao:'pendente' },
  { id:16, nome:'Paulo Ribeiro',           celular:'(16) 99345-6789', data:'2026-02-28', conversao:'nao' },
  { id:17, nome:'Rafaela Gomes',           celular:'(16) 98456-7890', data:'2026-02-25', conversao:'sim' },
  { id:18, nome:'Samuel Barbosa',          celular:'(16) 97567-8901', data:'2026-02-22', conversao:'pendente' },
];

const PER_PAGE = 10;
let filtered = [...LEADS];
let currentPage = 1;
let sortField = 'data';
let sortDir = -1;

function formatDate(d) {
  const [y,m,day] = d.split('-');
  return `${day}/${m}/${y}`;
}

function badgeHtml(conv) {
  const map = {
    sim:      ['badge-sim',      'Convertido'],
    nao:      ['badge-nao',      'Não conv.'],
    pendente: ['badge-pendente', 'Pendente'],
  };
  const [cls, label] = map[conv] || ['badge-pendente','—'];
  return `<span class="badge ${cls}">${label}</span>`;
}

function renderTable() {
  const start = (currentPage - 1) * PER_PAGE;
  const page  = filtered.slice(start, start + PER_PAGE);
  const tbody = document.getElementById('leadsBody');
  const empty = document.getElementById('emptyState');

  if (!filtered.length) {
    tbody.innerHTML = '';
    empty.style.display = 'block';
  } else {
    empty.style.display = 'none';
    tbody.innerHTML = page.map((l, i) => `
      <tr style="animation-delay:${i * 0.03}s">
        <td class="td-name">${l.nome}</td>
        <td class="td-phone">${l.celular}</td>
        <td class="td-date">${formatDate(l.data)}</td>
        <td>${badgeHtml(l.conversao)}</td>
        <td class="td-actions">
          <button class="btn-row" title="Ver detalhes">detalhes →</button>
        </td>
      </tr>
    `).join('');
  }

  document.getElementById('tableCount').textContent =
    `Exibindo ${Math.min(start+1, filtered.length)}–${Math.min(start+PER_PAGE, filtered.length)} de ${filtered.length} registro${filtered.length !== 1 ? 's' : ''}`;

  renderPagination();
  updateStats();
}

function renderPagination() {
  const total = Math.ceil(filtered.length / PER_PAGE);
  const pag = document.getElementById('pagination');
  if (total <= 1) { pag.innerHTML = ''; return; }

  let html = `<button class="page-btn" onclick="goPage(${currentPage-1})" ${currentPage===1?'disabled':''}>‹</button>`;
  for (let i = 1; i <= total; i++) {
    html += `<button class="page-btn ${i===currentPage?'active':''}" onclick="goPage(${i})">${i}</button>`;
  }
  html += `<button class="page-btn" onclick="goPage(${currentPage+1})" ${currentPage===total?'disabled':''}>›</button>`;
  pag.innerHTML = html;
}

function goPage(p) {
  const total = Math.ceil(filtered.length / PER_PAGE);
  if (p < 1 || p > total) return;
  currentPage = p;
  renderTable();
}

function updateStats() {
  const now = new Date();
  const mes = LEADS.filter(l => {
    const d = new Date(l.data);
    return d.getMonth() === now.getMonth() && d.getFullYear() === now.getFullYear();
  }).length;
  const conv = LEADS.filter(l => l.conversao === 'sim').length;
  const taxa = Math.round((conv / LEADS.length) * 100);

  document.getElementById('statTotal').textContent = LEADS.length;
  document.getElementById('statMes').textContent = mes;
  document.getElementById('statConv').textContent = conv;
  document.getElementById('statTaxa').textContent = taxa + '%';
}

function applyFilters() {
  const nome     = document.getElementById('fNome').value.toLowerCase().trim();
  const celular  = document.getElementById('fCelular').value.trim();
  const dataDe   = document.getElementById('fDataDe').value;
  const dataAte  = document.getElementById('fDataAte').value;
  const conversao = document.getElementById('fConversao').value;

  filtered = LEADS.filter(l => {
    if (nome    && !l.nome.toLowerCase().includes(nome)) return false;
    if (celular && !l.celular.includes(celular)) return false;
    if (dataDe  && l.data < dataDe) return false;
    if (dataAte && l.data > dataAte) return false;
    if (conversao && l.conversao !== conversao) return false;
    return true;
  });

  sortData();
  currentPage = 1;
  renderTable();
}

function sortBy(field) {
  if (sortField === field) { sortDir *= -1; }
  else { sortField = field; sortDir = 1; }

  document.querySelectorAll('thead th').forEach(th => th.classList.remove('sorted'));
  const th = document.querySelector(`#sort-${field}`)?.closest('th');
  if (th) th.classList.add('sorted');
  document.querySelectorAll('.sort-icon').forEach(el => el.textContent = '↕');
  const icon = document.getElementById(`sort-${field}`);
  if (icon) icon.textContent = sortDir === 1 ? '↑' : '↓';

  sortData();
  renderTable();
}

function sortData() {
  filtered.sort((a, b) => {
    let av = a[sortField], bv = b[sortField];
    if (typeof av === 'string') av = av.toLowerCase();
    if (typeof bv === 'string') bv = bv.toLowerCase();
    return av < bv ? -sortDir : av > bv ? sortDir : 0;
  });
}

function clearFilters() {
  ['fNome','fCelular','fDataDe','fDataAte'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('fConversao').value = '';
  filtered = [...LEADS];
  sortData();
  currentPage = 1;
  renderTable();
}

function exportCSV() {
  const rows = [['Nome','Celular','Data','Conversão']];
  filtered.forEach(l => rows.push([l.nome, l.celular, formatDate(l.data), l.conversao]));
  const csv = rows.map(r => r.map(v => `"${v}"`).join(',')).join('\n');
  const a = document.createElement('a');
  a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
  a.download = 'leads_violino_academy.csv';
  a.click();
}

// Init
sortData();
renderTable();
</script>
</body>
</html>
