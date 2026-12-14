// Menu do celular: abre e fecha ao tocar no botão "hambúrguer"
const cabecalho = document.querySelector('.cabecalho');
const botaoMenu = document.querySelector('.menu-botao');
const linksMenu = document.querySelectorAll('.menu a');

function alternarMenu(abrir) {
  cabecalho.classList.toggle('menu-aberto', abrir);
  botaoMenu.setAttribute('aria-expanded', abrir);
  botaoMenu.setAttribute('aria-label', abrir ? 'Fechar menu' : 'Abrir menu');
}

botaoMenu.addEventListener('click', function () {
  const estaAberto = cabecalho.classList.contains('menu-aberto');
  alternarMenu(!estaAberto);
});

// Ao tocar em um link, fecha o menu (senão ele fica cobrindo a tela)
linksMenu.forEach(function (link) {
  link.addEventListener('click', function () {
    alternarMenu(false);
  });
});

// Atualiza o ano do rodapé automaticamente
document.getElementById('ano').textContent = new Date().getFullYear();
