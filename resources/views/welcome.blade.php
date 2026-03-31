<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Switch Tech — Relatórios</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300&family=DM+Mono:wght@300;400&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --ink: #1a1410;
    --ink-soft: #4a3f35;
    --paper: #f7f3ee;
    --paper-mid: #ede7df;
    --gold: #b8935a;
    --gold-light: #d4b483;
    --gold-pale: #f0e6d3;
    --red: #8b2e1a;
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
    grid-template-columns: 1fr 1fr;
    min-height: 100vh;
    overflow: hidden;
  }

  /* LEFT PANEL */
  .left {
    position: relative;
    background: var(--ink);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 3rem;
    overflow: hidden;
  }

  .left::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      repeating-linear-gradient(
        0deg,
        transparent,
        transparent 60px,
        rgba(184,147,90,0.04) 60px,
        rgba(184,147,90,0.04) 61px
      ),
      repeating-linear-gradient(
        90deg,
        transparent,
        transparent 60px,
        rgba(184,147,90,0.04) 60px,
        rgba(184,147,90,0.04) 61px
      );
    pointer-events: none;
  }

  .left-top {
    position: relative;
    z-index: 1;
  }

  .brand-mark {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 3rem;
  }

  .brand-icon {
    width: 36px;
    height: 36px;
    opacity: 0.9;
  }

  .brand-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.1rem;
    font-weight: 300;
    letter-spacing: 0.2em;
    color: var(--gold-light);
    text-transform: uppercase;
  }

  .left-headline {
    position: relative;
    z-index: 1;
  }

  .left-headline h1 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(2.5rem, 4vw, 3.8rem);
    font-weight: 300;
    line-height: 1.1;
    color: var(--paper);
    margin-bottom: 1.5rem;
  }

  .left-headline h1 em {
    font-style: italic;
    color: var(--gold-light);
  }

  .left-headline p {
    font-size: 0.72rem;
    letter-spacing: 0.05em;
    color: rgba(247,243,238,0.4);
    line-height: 1.8;
    max-width: 28ch;
  }

  .left-bottom {
    position: relative;
    z-index: 1;
  }

  .stats-row {
    display: flex;
    gap: 2rem;
    border-top: 1px solid rgba(184,147,90,0.2);
    padding-top: 1.5rem;
  }

  .stat {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .stat-num {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--gold);
    line-height: 1;
  }

  .stat-label {
    font-size: 0.62rem;
    letter-spacing: 0.1em;
    color: rgba(247,243,238,0.35);
    text-transform: uppercase;
  }

  /* Decorative score lines */
  .score-lines {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 60%;
    height: 100%;
    pointer-events: none;
    opacity: 0.06;
  }

  /* RIGHT PANEL */
  .right {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem;
    background: var(--paper);
    position: relative;
  }

  .right::before {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 1px;
    height: 100%;
    background: linear-gradient(to bottom, transparent, var(--border), transparent);
  }

  .login-box {
    width: 100%;
    max-width: 360px;
  }

  .login-header {
    margin-bottom: 2.5rem;
  }

  .login-header .eyebrow {
    font-size: 0.65rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 0.75rem;
  }

  .login-header h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2rem;
    font-weight: 300;
    color: var(--ink);
    line-height: 1.2;
  }

  .login-header p {
    font-size: 0.7rem;
    color: var(--ink-soft);
    margin-top: 0.5rem;
    letter-spacing: 0.02em;
    line-height: 1.7;
  }

  /* Form */
  .form-group {
    margin-bottom: 1.25rem;
    position: relative;
  }

  .form-label {
    display: block;
    font-size: 0.62rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ink-soft);
    margin-bottom: 0.5rem;
  }

  .form-input {
    width: 100%;
    padding: 0.75rem 1rem;
    background: var(--paper-mid);
    border: 1px solid var(--border);
    border-radius: 2px;
    font-family: 'DM Mono', monospace;
    font-size: 0.8rem;
    color: var(--ink);
    outline: none;
    transition: border-color 0.2s, background 0.2s;
    letter-spacing: 0.02em;
  }

  .form-input::placeholder {
    color: rgba(74,63,53,0.3);
  }

  .form-input:focus {
    border-color: var(--gold);
    background: #fff;
  }

  .form-input.password-input {
    padding-right: 2.75rem;
  }

  .toggle-pass {
    position: absolute;
    right: 0.85rem;
    bottom: 0.72rem;
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    color: var(--ink-soft);
    opacity: 0.5;
    transition: opacity 0.2s;
  }

  .toggle-pass:hover { opacity: 1; }

  .form-footer {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 1.75rem;
  }

  .link {
    font-size: 0.65rem;
    letter-spacing: 0.05em;
    color: var(--gold);
    text-decoration: none;
    border-bottom: 1px solid transparent;
    transition: border-color 0.2s;
  }

  .link:hover { border-color: var(--gold); }

  .btn-login {
    width: 100%;
    padding: 0.85rem;
    background: var(--ink);
    color: var(--gold-light);
    border: none;
    border-radius: 2px;
    font-family: 'DM Mono', monospace;
    font-size: 0.72rem;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s, color 0.2s, transform 0.1s;
    position: relative;
    overflow: hidden;
  }

  .btn-login:hover {
    background: #2d2620;
    color: var(--gold);
  }

  .btn-login:active { transform: scale(0.99); }

  .btn-login.loading {
    pointer-events: none;
    color: transparent;
  }

  .btn-login.loading::after {
    content: '';
    position: absolute;
    top: 50%; left: 50%;
    width: 16px; height: 16px;
    margin: -8px 0 0 -8px;
    border: 1.5px solid rgba(212,180,131,0.3);
    border-top-color: var(--gold-light);
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
  }

  @keyframes spin { to { transform: rotate(360deg); } }

  .divider {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin: 1.5rem 0;
  }

  .divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
  }

  .divider span {
    font-size: 0.6rem;
    letter-spacing: 0.1em;
    color: rgba(74,63,53,0.4);
    text-transform: uppercase;
  }

  .error-msg {
    display: none;
    font-size: 0.65rem;
    color: var(--red);
    letter-spacing: 0.03em;
    margin-top: 1rem;
    padding: 0.6rem 0.75rem;
    background: rgba(139,46,26,0.06);
    border-left: 2px solid var(--red);
  }

  .error-msg.visible { display: block; }

  .copyright {
    position: absolute;
    bottom: 1.5rem;
    font-size: 0.6rem;
    color: rgba(74,63,53,0.3);
    letter-spacing: 0.05em;
  }

  /* Animations */
  .left-headline h1,
  .left-headline p,
  .brand-mark,
  .stats-row,
  .login-header,
  .form-group,
  .form-footer,
  .btn-login {
    animation: fadeUp 0.6s ease both;
  }

  .brand-mark       { animation-delay: 0.05s; }
  .left-headline h1 { animation-delay: 0.1s; }
  .left-headline p  { animation-delay: 0.15s; }
  .stats-row        { animation-delay: 0.2s; }
  .login-header     { animation-delay: 0.15s; }
  .form-group:nth-child(1) { animation-delay: 0.2s; }
  .form-group:nth-child(2) { animation-delay: 0.25s; }
  .form-footer      { animation-delay: 0.3s; }
  .btn-login        { animation-delay: 0.35s; }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Responsive */
  @media (max-width: 768px) {
    body { grid-template-columns: 1fr; }
    .left { display: none; }
    .right { padding: 2rem 1.5rem; }
  }
</style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="left">
  <div class="left-top">
    <div class="brand-mark">
      <svg class="brand-icon" viewBox="0 0 36 36" fill="none">
        <path d="M18 4 C18 4 14 8 14 14 C14 18 16 20 18 22 C20 20 22 18 22 14 C22 8 18 4 18 4Z" fill="#b8935a" opacity="0.8"/>
        <path d="M18 22 L18 32" stroke="#b8935a" stroke-width="1.5" stroke-linecap="round"/>
        <path d="M14 28 L22 28" stroke="#b8935a" stroke-width="1.5" stroke-linecap="round"/>
        <path d="M10 14 C10 14 6 16 6 20 C6 23 8 25 10 26" stroke="#d4b483" stroke-width="1" stroke-linecap="round" opacity="0.5"/>
        <path d="M26 14 C26 14 30 16 30 20 C30 23 28 25 26 26" stroke="#d4b483" stroke-width="1" stroke-linecap="round" opacity="0.5"/>
      </svg>
      <span class="brand-name">Switch Tech</span>
    </div>

    <div class="left-headline">
      <h1>Painel de<br><em>Relatórios</em><br>& Leads</h1>
      <p>Acompanhe agendamentos, conversões e o desempenho do atendimento automático.</p>
    </div>
  </div>

  <div class="left-bottom">
    <div class="stats-row">
      <div class="stat">
        <span class="stat-num">—</span>
        <span class="stat-label">Leads hoje</span>
      </div>
      <div class="stat">
        <span class="stat-num">—</span>
        <span class="stat-label">Agendamentos</span>
      </div>
      <div class="stat">
        <span class="stat-num">—</span>
        <span class="stat-label">Conversões</span>
      </div>
    </div>
  </div>

  <!-- Decorative music staff lines -->
  <svg class="score-lines" viewBox="0 0 300 800" preserveAspectRatio="xMaxYMid slice">
    <g stroke="#b8935a" stroke-width="0.5">
      <line x1="0" y1="100" x2="300" y2="100"/>
      <line x1="0" y1="116" x2="300" y2="116"/>
      <line x1="0" y1="132" x2="300" y2="132"/>
      <line x1="0" y1="148" x2="300" y2="148"/>
      <line x1="0" y1="164" x2="300" y2="164"/>
      <line x1="0" y1="300" x2="300" y2="300"/>
      <line x1="0" y1="316" x2="300" y2="316"/>
      <line x1="0" y1="332" x2="300" y2="332"/>
      <line x1="0" y1="348" x2="300" y2="348"/>
      <line x1="0" y1="364" x2="300" y2="364"/>
      <line x1="0" y1="500" x2="300" y2="500"/>
      <line x1="0" y1="516" x2="300" y2="516"/>
      <line x1="0" y1="532" x2="300" y2="532"/>
      <line x1="0" y1="548" x2="300" y2="548"/>
      <line x1="0" y1="564" x2="300" y2="564"/>
    </g>
    <!-- Notes -->
    <ellipse cx="80" cy="100" rx="7" ry="5" fill="#b8935a" transform="rotate(-15 80 100)"/>
    <line x1="87" y1="100" x2="87" y2="68" stroke="#b8935a" stroke-width="0.8"/>
    <ellipse cx="160" cy="132" rx="7" ry="5" fill="#b8935a" transform="rotate(-15 160 132)"/>
    <line x1="167" y1="132" x2="167" y2="100" stroke="#b8935a" stroke-width="0.8"/>
    <ellipse cx="220" cy="116" rx="7" ry="5" fill="none" stroke="#b8935a" stroke-width="0.8" transform="rotate(-15 220 116)"/>
    <line x1="227" y1="116" x2="227" y2="84" stroke="#b8935a" stroke-width="0.8"/>
  </svg>
</div>

<!-- RIGHT PANEL -->
<div class="right">
  <div class="login-box">
    <div class="login-header">
      <p class="eyebrow">Área restrita</p>
      <h2>Bem-vindo<br>de volta</h2>
      <p>Acesse com suas credenciais para visualizar os relatórios.</p>
    </div>

    <form id="loginForm" onsubmit="handleLogin(event)">
      <div class="form-group">
        <label class="form-label" for="email">E-mail</label>
        <input
          class="form-input"
          type="email"
          id="email"
          placeholder="seu@email.com"
          autocomplete="email"
          required
        />
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Senha</label>
        <input
          class="form-input password-input"
          type="password"
          id="password"
          placeholder="••••••••"
          autocomplete="current-password"
          required
        />
        <button type="button" class="toggle-pass" onclick="togglePassword()" aria-label="Mostrar senha">
          <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </button>
      </div>

      <div class="form-footer">
        <a href="#" class="link">Esqueci minha senha</a>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        Entrar no painel
      </button>

      <div class="error-msg" id="errorMsg">
        E-mail ou senha incorretos. Tente novamente.
      </div>
    </form>
  </div>

  <span class="copyright">© 2026 Switch Tech</span>
</div>

<script>
  function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
      input.type = 'text';
      icon.innerHTML = `
        <path d="M17.94 17.94A10.07 10.07 0 0112 20c-6.5 0-10-8-10-8a18.45 18.45 0 015.06-5.94"/>
        <path d="M9.9 4.24A9.12 9.12 0 0112 4c6.5 0 10 8 10 8a18.5 18.5 0 01-2.16 3.19"/>
        <line x1="1" y1="1" x2="23" y2="23"/>
      `;
    } else {
      input.type = 'password';
      icon.innerHTML = `
        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
        <circle cx="12" cy="12" r="3"/>
      `;
    }
  }

  function handleLogin(e) {
    e.preventDefault();
    const btn = document.getElementById('loginBtn');
    const error = document.getElementById('errorMsg');

    error.classList.remove('visible');
    btn.classList.add('loading');

    setTimeout(() => {
      btn.classList.remove('loading');
      error.classList.add('visible');
    }, 1800);
  }
</script>

</body>
</html>