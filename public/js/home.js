// Curtir: troca o coração e ajusta o número (por enquanto só visual)
document.querySelectorAll('.curtir').forEach((btn) => {
  btn.addEventListener('click', () => {
    const ativo = btn.getAttribute('aria-pressed') === 'true';
    const n = btn.querySelector('.n');
    btn.setAttribute('aria-pressed', String(!ativo));
    btn.querySelector('.ico').textContent = ativo ? '♡' : '♥';
    n.textContent = parseInt(n.textContent, 10) + (ativo ? -1 : 1);
  });
});

// Seguir: alterna o texto do botão (por enquanto só visual)
document.querySelectorAll('.seguir').forEach((btn) => {
  btn.addEventListener('click', () => {
    const seguindo = btn.classList.toggle('seguindo');
    btn.textContent = seguindo ? 'Seguindo' : 'Seguir';
  });
});
