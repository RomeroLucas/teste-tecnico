<style>
  .container {
    max-width: 640px;
    width: 100%;
    background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.35), inset 0 1px 0 rgba(255,255,255,0.06);
    text-align: center;
  }
  .badge {
    display: inline-block;
    padding: 6px 12px;
    font-size: 12px;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--muted);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 999px;
    margin-bottom: 12px;
    background: rgba(17,24,39,0.5);
  }
  h1 {
    margin: 0 0 8px;
    font-size: clamp(28px, 6vw, 40px);
    line-height: 1.1;
    letter-spacing: -0.02em;
  }
  p {
    margin: 0 0 24px;
    color: var(--muted);
    font-size: 16px;
    line-height: 1.6;
  }
  .actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
  }
  .btn {
    appearance: none;
    border: none;
    border-radius: 12px;
    padding: 12px 18px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 120ms ease, box-shadow 120ms ease, background 120ms ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  .btn-primary {
    background: var(--accent);
    color: white;
    box-shadow: 0 8px 20px rgba(59,130,246,0.35);
  }
  .btn-primary:hover { background: var(--accent-hover); transform: translateY(-1px); }
  .btn-secondary {
    background: rgba(255,255,255,0.08);
    color: var(--text);
    border: 1px solid rgba(255,255,255,0.12);
  }
  .btn-secondary:hover { transform: translateY(-1px); }
  .code {
    margin-top: 24px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace;
    font-size: 13px;
    color: #cbd5e1;
    background: rgba(2,6,23,0.7);
    border: 1px solid rgba(255,255,255,0.1);
    padding: 12px;
    border-radius: 8px;
    text-align: left;
    overflow: auto;
  }
  footer {
    margin-top: 18px;
    font-size: 12px;
    color: var(--muted);
  }
</style>

<main class="container" role="main" aria-labelledby="title">
    <span class="badge">Erro 404</span>
    <h1 id="title">Página não encontrada</h1>
    <p>A URL acessada não existe ou foi movida. Verifique o endereço ou entre novamente para continuar.</p>

    <div class="actions">
      <a class="btn btn-primary" href="index.php?p=login" aria-label="Ir para a página de login">
        Entrar
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 5l7 7-7 7M19 12H5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
      <a class="btn btn-secondary" href="index.php?p=dashboard" aria-label="Voltar para a página inicial">Voltar ao início</a>
    </div>

    <pre class="code" aria-label="Detalhes técnicos">
        GET /caminho/inexistente → 404 Not Found
        Referer: (vazio ou diferente)
        Solução: use o botão “Entrar” para autenticar e acessar suas rotas.
    </pre>

    <footer>Se você acredita que isso é um erro, entre em contato com o suporte.</footer>
</main>
