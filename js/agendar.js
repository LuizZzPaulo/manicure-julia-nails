// Página de agendamento: busca opções na API, mostra horários livres e envia o pedido.
const form = document.getElementById('form-agendar');
const caixaHoras = document.getElementById('opcoes-hora');
const mensagem = document.getElementById('mensagem');
const escolha = { servico: null, profissional: null, data: null, hora: null };
const carregadoEm = Date.now(); // usado pela API para notar envios instantâneos (robôs)

// Se veio de "Agendar com Bruno" no site, já deixa o profissional marcado
const profissionalDaUrl = new URLSearchParams(location.search).get('profissional');

function mostrarMensagem(texto) {
  mensagem.textContent = texto;
  mensagem.hidden = !texto;
}

// Cria um grupo de botões de escolha (radio) a partir de uma lista
function criarOpcoes(caixa, nomeCampo, itens, rotulo) {
  caixa.innerHTML = '';
  itens.forEach(function (item) {
    const label = document.createElement('label');
    label.className = 'opcao';
    const input = document.createElement('input');
    input.type = 'radio';
    input.name = nomeCampo;
    input.value = item.valor;
    const texto = document.createElement('span');
    texto.innerHTML = rotulo(item); // rótulos montados só com dados escapados abaixo
    label.append(input, texto);
    caixa.append(label);
  });
}

// Evita que um texto vindo do banco seja interpretado como HTML
function escapar(texto) {
  const div = document.createElement('div');
  div.textContent = texto;
  return div.innerHTML;
}

async function carregarDados() {
  const resposta = await fetch('api/dados.php');
  const dados = await resposta.json();

  criarOpcoes(document.getElementById('opcoes-servico'), 'servico',
    dados.servicos.map(s => ({ ...s, valor: s.id })),
    s => `<strong>${escapar(s.nome)}</strong><small>${s.duracao_min} min · R$ ${s.preco.toFixed(0)}</small>`);

  criarOpcoes(document.getElementById('opcoes-profissional'), 'profissional',
    dados.profissionais.map(b => ({ ...b, valor: b.id })),
    b => `<strong>${escapar(b.nome)}</strong><small>${escapar(b.especialidade)}</small>`);

  criarOpcoes(document.getElementById('opcoes-dia'), 'data',
    dados.dias.map(d => ({ ...d, valor: d.data })),
    d => `<strong>${escapar(d.semana)}</strong><small>${d.dia}</small>`);

  if (profissionalDaUrl) {
    const marcado = form.querySelector(`input[name="profissional"][value="${Number(profissionalDaUrl)}"]`);
    if (marcado) { marcado.checked = true; escolha.profissional = marcado.value; }
  }
}

async function carregarHorarios() {
  escolha.hora = null;
  if (!escolha.servico || !escolha.profissional || !escolha.data) return;

  caixaHoras.innerHTML = '<p class="aviso">Buscando horários…</p>';
  const url = `api/horarios.php?profissional=${escolha.profissional}&servico=${escolha.servico}&data=${escolha.data}`;
  const dados = await (await fetch(url)).json();

  if (!dados.horarios || dados.horarios.length === 0) {
    caixaHoras.innerHTML = '<p class="aviso">Sem horários livres nesse dia. Tente outro dia ou profissional.</p>';
    return;
  }
  criarOpcoes(caixaHoras, 'hora', dados.horarios.map(h => ({ valor: h })), h => h.valor);
}

// Sempre que o cliente muda uma escolha, guarda e (se preciso) recarrega os horários
form.addEventListener('change', function (evento) {
  const campo = evento.target.name;
  if (!(campo in escolha)) return;
  escolha[campo] = evento.target.value;
  mostrarMensagem('');
  if (campo !== 'hora') carregarHorarios();
});

// Máscara simples de telefone: (11) 99999-9999
form.telefone.addEventListener('input', function () {
  const n = this.value.replace(/\D/g, '').slice(0, 11);
  this.value = n.length > 6 ? `(${n.slice(0, 2)}) ${n.slice(2, n.length - 4)}-${n.slice(-4)}`
    : n.length > 2 ? `(${n.slice(0, 2)}) ${n.slice(2)}` : n;
});

form.addEventListener('submit', async function (evento) {
  evento.preventDefault(); // não recarrega a página
  if (!escolha.hora) return mostrarMensagem('Escolha um horário.');

  const botao = form.querySelector('button');
  botao.disabled = true;
  botao.textContent = 'Enviando…';

  try {
    const resposta = await fetch('api/agendar.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        ...escolha,
        nome: form.nome.value,
        telefone: form.telefone.value,
        contato_empresa: form.contato_empresa.value, // campo-armadilha: deve ficar vazio
        carregado_em: carregadoEm,
      }),
    });
    const dados = await resposta.json();

    if (!resposta.ok) {
      mostrarMensagem(dados.erro);
      if (resposta.status === 409) carregarHorarios(); // horário foi ocupado: atualiza a lista
      return;
    }

    const a = dados.agendamento;
    form.hidden = true;
    const caixa = document.getElementById('confirmacao');
    caixa.innerHTML = `
      <p class="confirmacao__icone">✔</p>
      <h2>Horário confirmado!</h2>
      <p><strong>${escapar(a.servico)}</strong> com <strong>${escapar(a.profissional)}</strong></p>
      <p>${a.data} às ${a.hora} · R$ ${a.preco.toFixed(0)}</p>
      <a href="index.html#ao-vivo" class="botao">Voltar ao site</a>`;
    caixa.hidden = false;
    window.scrollTo(0, 0);
  } catch (erro) {
    mostrarMensagem('Não foi possível conectar. Verifique sua internet e tente de novo.');
  } finally {
    botao.disabled = false;
    botao.textContent = 'Confirmar agendamento';
  }
});

carregarDados().catch(() => mostrarMensagem('Não foi possível carregar a agenda. Tente recarregar a página.'));
