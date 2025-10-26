const mensagem = document.querySelector('.mensagem');
const h3 = mensagem.querySelector('h3');

let lastText = localStorage.getItem('mensagemText') || h3.textContent;

h3.textContent = lastText;

function checkChange() {
  if (h3.textContent !== lastText) {
    lastText = h3.textContent;

    localStorage.setItem('mensagemText', lastText);

    mensagem.classList.add('show');

    clearTimeout(mensagem.hideTimeout);
    mensagem.hideTimeout = setTimeout(() => {
      mensagem.classList.remove('show');
    }, 7000);
  }
}

setInterval(checkChange, 500);

if (lastText) {
  mensagem.classList.add('show');
  setTimeout(() => {
    mensagem.classList.remove('show');
  }, 7000);
}