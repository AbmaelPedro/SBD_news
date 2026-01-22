// public/assets/js/main.js
const drawer = document.getElementById('drawer');
const toggle = document.getElementById('menuToggle');
if (toggle) toggle.addEventListener('click', () => drawer.classList.toggle('open'));

// Busca com AJAX
const btnBuscar = document.getElementById('btnBuscar');
const q = document.getElementById('q');
const lista = document.getElementById('listaNoticias');

if (btnBuscar && q && lista) {
  btnBuscar.addEventListener('click', async () => {
    const termo = q.value.trim();
    if (!termo) return;
    const res = await fetch(`/api/noticias.php?search=${encodeURIComponent(termo)}`);
    const data = await res.json();
    lista.innerHTML = data.map(n => `
      <article class="card">
        ${n.imagem_url ? `<img src="${n.imagem_url}" alt="${n.titulo}">` : ''}
        <div class="card-body">
          <div class="card-meta">${n.categoria} • ${n.publicado_em_fmt}</div>
          <h2 class="card-title"><a href="noticia.php?s=${encodeURIComponent(n.slug)}">${n.titulo}</a></h2>
          <p>${n.resumo ?? ''}</p>
        </div>
      </article>
    `).join('');
  });
}
