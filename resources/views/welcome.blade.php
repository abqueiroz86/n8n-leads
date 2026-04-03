<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Violino Academy — Login</title>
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
  --red:      #ef4444;
  --red-bg:   rgba(239,68,68,0.08);
  --radius:   12px;
  --radius-sm:8px;
}

html,body { height: 100%; }

body {
  font-family: 'Inter', sans-serif;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  display: grid;
  grid-template-columns: 1fr 1fr;
}

/* ── LEFT PANEL ── */
.left {
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 2.5rem;
  overflow: hidden;
  background: var(--bg2);
  border-right: 1px solid var(--border);
}

/* Subtle grid pattern */
.left::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(var(--border) 1px, transparent 1px),
    linear-gradient(90deg, var(--border) 1px, transparent 1px);
  background-size: 48px 48px;
  pointer-events: none;
}

/* Gold glow blob */
.left::after {
  content: '';
  position: absolute;
  width: 500px;
  height: 500px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(240,165,0,0.07) 0%, transparent 70%);
  bottom: -100px;
  left: -100px;
  pointer-events: none;
}

.left-top { position: relative; z-index: 1; }

.brand-mark {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 3rem;
}

.brand-dot {
  width: 36px; height: 36px;
  background: var(--gold-bg);
  border: 1px solid var(--gold-bdr);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
}

.brand-name {
  font-family: 'Syne', sans-serif;
  font-size: 1rem;
  font-weight: 600;
  color: var(--text);
  letter-spacing: -0.01em;
}
.brand-name span { color: var(--gold); }

.left-headline { position: relative; z-index: 1; }

.left-headline h1 {
  font-family: 'Syne', sans-serif;
  font-size: clamp(2rem, 3.5vw, 3rem);
  font-weight: 700;
  letter-spacing: -0.03em;
  line-height: 1.1;
  color: var(--text);
  margin-bottom: 1rem;
}

.left-headline h1 em {
  font-style: normal;
  color: var(--gold);
}

.left-headline p {
  font-size: 0.82rem;
  color: var(--text2);
  line-height: 1.7;
  max-width: 30ch;
}

/* Feature list */
.features {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin-top: 2rem;
}

.feature-item {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.78rem;
  color: var(--text2);
}

.feature-dot {
  width: 6px; height: 6px;
  border-radius: 50%;
  background: var(--gold);
  flex-shrink: 0;
  opacity: 0.7;
}

.left-bottom {
  position: relative;
  z-index: 1;
}

.stats-row {
  display: flex;
  gap: 2rem;
  padding-top: 1.5rem;
  border-top: 1px solid var(--border);
}

.stat { display: flex; flex-direction: column; gap: 3px; }

.stat-num {
  font-family: 'Syne', sans-serif;
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--gold);
  line-height: 1;
  letter-spacing: -0.02em;
}

.stat-label {
  font-size: 0.65rem;
  color: var(--text3);
  letter-spacing: 0.04em;
  text-transform: uppercase;
}

/* ── RIGHT PANEL ── */
.right {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2.5rem;
  background: var(--bg);
  position: relative;
}

/* Subtle center glow */
.right::before {
  content: '';
  position: absolute;
  width: 400px; height: 400px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(240,165,0,0.04) 0%, transparent 70%);
  top: 50%; left: 50%;
  transform: translate(-50%,-50%);
  pointer-events: none;
}

.login-box {
  width: 100%;
  max-width: 380px;
  position: relative;
  z-index: 1;
  animation: fadeUp 0.5s ease both;
}

.login-header { margin-bottom: 2rem; }

.login-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.65rem;
  font-weight: 500;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--gold);
  background: var(--gold-bg);
  border: 1px solid var(--gold-bdr);
  border-radius: 100px;
  padding: 3px 10px;
  margin-bottom: 1rem;
}

.login-eyebrow::before {
  content: '';
  width: 5px; height: 5px;
  border-radius: 50%;
  background: var(--gold);
}

.login-header h2 {
  font-family: 'Syne', sans-serif;
  font-size: 1.75rem;
  font-weight: 700;
  letter-spacing: -0.02em;
  color: var(--text);
  line-height: 1.2;
  margin-bottom: 6px;
}

.login-header p {
  font-size: 0.8rem;
  color: var(--text2);
  line-height: 1.6;
}

/* Form */
.form-group {
  margin-bottom: 1rem;
  position: relative;
}

.form-label {
  display: block;
  font-size: 0.65rem;
  font-weight: 500;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--text3);
  margin-bottom: 6px;
}

.form-input {
  width: 100%;
  padding: 10px 14px;
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  font-family: 'Inter', sans-serif;
  font-size: 0.85rem;
  color: var(--text);
  outline: none;
  transition: border-color 0.15s, background 0.15s;
}

.form-input::placeholder { color: var(--text3); }
.form-input:focus { border-color: var(--gold); background: var(--bg3); }
.form-input.has-icon { padding-right: 42px; }

.input-icon {
  position: absolute;
  right: 12px;
  bottom: 10px;
  background: none;
  border: none;
  cursor: pointer;
  color: var(--text3);
  display: flex;
  align-items: center;
  padding: 0;
  transition: color 0.15s;
}
.input-icon:hover { color: var(--text2); }

.form-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1.25rem;
}

.remember {
  display: flex;
  align-items: center;
  gap: 7px;
  cursor: pointer;
  font-size: 0.75rem;
  color: var(--text2);
  user-select: none;
}

.remember input[type=checkbox] {
  width: 15px; height: 15px;
  accent-color: var(--gold);
  cursor: pointer;
  border-radius: 3px;
}

.link {
  font-size: 0.75rem;
  color: var(--gold);
  text-decoration: none;
  transition: color 0.15s;
}
.link:hover { color: var(--gold2); }

/* Submit button */
.btn-login {
  width: 100%;
  padding: 11px;
  background: var(--gold);
  color: #000;
  border: none;
  border-radius: var(--radius-sm);
  font-family: 'Syne', sans-serif;
  font-size: 0.88rem;
  font-weight: 700;
  letter-spacing: 0.02em;
  cursor: pointer;
  transition: background 0.15s, transform 0.1s;
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-login:hover { background: var(--gold2); }
.btn-login:active { transform: scale(0.99); }

.btn-login.loading {
  pointer-events: none;
  color: transparent;
}

.btn-login.loading::after {
  content: '';
  position: absolute;
  width: 18px; height: 18px;
  border: 2px solid rgba(0,0,0,0.2);
  border-top-color: #000;
  border-radius: 50%;
  animation: spin 0.65s linear infinite;
}

/* Divider */
.divider {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin: 1.25rem 0;
}
.divider::before,.divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
}
.divider span {
  font-size: 0.65rem;
  color: var(--text3);
  letter-spacing: 0.05em;
  white-space: nowrap;
}

/* Error */
.error-msg {
  display: none;
  align-items: center;
  gap: 8px;
  font-size: 0.75rem;
  color: var(--red);
  background: var(--red-bg);
  border: 1px solid rgba(239,68,68,0.2);
  border-radius: var(--radius-sm);
  padding: 10px 12px;
  margin-top: 1rem;
}
.error-msg.visible { display: flex; }

/* Footer */
.login-footer {
  text-align: center;
  margin-top: 1.5rem;
  font-size: 0.72rem;
  color: var(--text3);
}

/* Animations */
@keyframes fadeUp { from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)} }
@keyframes spin   { to{transform:rotate(360deg)} }

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
  body { grid-template-columns: 1fr; }
  .left { display: none; }
  .right { padding: 2rem 1.5rem; align-items: flex-start; padding-top: 3rem; }
  .login-box { max-width: 100%; }
}

@media (max-width: 400px) {
  .right { padding: 1.5rem 1rem; }
  .login-header h2 { font-size: 1.5rem; }
}
</style>
</head>
<body>

<!-- LEFT -->
<div class="left">
  <div class="left-top">
    <div class="brand-mark">
      <div class="brand-dot">
        <svg width="18" height="18" viewBox="0 0 36 36" fill="none">
          <path d="M18 4C18 4 14 8 14 14C14 18 16 20 18 22C20 20 22 18 22 14C22 8 18 4 18 4Z" fill="#f0a500"/>
          <path d="M18 22L18 30" stroke="#f0a500" stroke-width="2" stroke-linecap="round"/>
          <path d="M14 27L22 27" stroke="#f0a500" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </div>
      <span class="brand-name">Violino <span>Academy</span></span>
    </div>

    <div class="left-headline">
      <h1>Painel de<br><em>Leads</em> &<br>Relatórios</h1>
      <p>Acompanhe em tempo real os contatos captados pelo atendimento automático via WhatsApp.</p>

      <div class="features">
        <div class="feature-item"><span class="feature-dot"></span>Gestão de leads e agendamentos</div>
        <div class="feature-item"><span class="feature-dot"></span>Relatórios de conversão</div>
        <div class="feature-item"><span class="feature-dot"></span>Histórico de atendimentos</div>
        <div class="feature-item"><span class="feature-dot"></span>Exportação de dados em CSV</div>
      </div>
    </div>
  </div>

  <div class="left-bottom">
    <div class="stats-row">
      <div class="stat">
        <span class="stat-num">18</span>
        <span class="stat-label">Leads</span>
      </div>
      <div class="stat">
        <span class="stat-num">8</span>
        <span class="stat-label">Convertidos</span>
      </div>
      <div class="stat">
        <span class="stat-num">44%</span>
        <span class="stat-label">Conversão</span>
      </div>
    </div>
  </div>
</div>

<!-- RIGHT -->
<div class="right">
  <div class="login-box">
    <div class="login-header">
      <div class="login-eyebrow">Área restrita</div>
      <h2>Bem-vindo<br>de volta</h2>
      <p>Acesse com suas credenciais para visualizar os relatórios.</p>
    </div>

    <form id="loginForm" onsubmit="handleLogin(event)" novalidate>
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
          class="form-input has-icon"
          type="password"
          id="password"
          placeholder="••••••••"
          autocomplete="current-password"
          required
        />
        <button type="button" class="input-icon" onclick="togglePass()" aria-label="Mostrar senha">
          <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
        </button>
      </div>

      <div class="form-footer">
        <label class="remember">
          <input type="checkbox" id="remember">
          Lembrar acesso
        </label>
        <a href="#" class="link">Esqueci a senha</a>
      </div>

      <button type="submit" class="btn-login" id="loginBtn">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Entrar no painel
      </button>

      <div class="error-msg" id="errorMsg">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        E-mail ou senha incorretos. Tente novamente.
      </div>
    </form>

    <div class="login-footer">
      © 2026 Violino Academy · Ribeirão Preto - SP
    </div>
  </div>
</div>

<script>
function togglePass() {
  const input = document.getElementById('password');
  const icon  = document.getElementById('eyeIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.innerHTML = `
      <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-6.5 0-10-8-10-8a18.45 18.45 0 0 1 5.06-5.94"/>
      <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 8 10 8a18.5 18.5 0 0 1-2.16 3.19"/>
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
  const btn   = document.getElementById('loginBtn');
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
