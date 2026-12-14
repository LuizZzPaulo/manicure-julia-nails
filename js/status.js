// Banner "ao vivo" simplificado para 1 profissional só.
const caixa = document.getElementById('status-profissional');

const TEXTOS = { livre: 'Livre agora', atendendo: 'Atendendo', fechado: 'Fechado agora' };

async function atualizarStatus() {
  try {
    const dados = await (await fetch('api/status.php')).json();
    const p = dados.profissionais[0];
    if (!p) return;

    const situacao = p.estado === 'atendendo' ? `${TEXTOS.atendendo} até ${p.atendendo_ate}` : TEXTOS[p.estado];
    caixa.innerHTML = `
      <span class="ponto-vivo" aria-hidden="true"></span>
      <div class="status-card__texto">
        <strong>${situacao}</strong>
        <span>Próximo horário livre: ${p.proximo_livre ?? 'sem vagas esta semana'}</span>
      </div>
      <a href="agendar.html" class="botao botao--pequeno">Agendar</a>`;
  } catch (erro) {
    caixa.innerHTML = '<p class="aviso">Agenda indisponível no momento.</p>';
  }
}

atualizarStatus();
setInterval(atualizarStatus, 30000);
document.addEventListener('visibilitychange', () => { if (!document.hidden) atualizarStatus(); });
