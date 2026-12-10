// Buscador "en vivo" (lee el hash de la URL y lo pinta como HTML)
document.addEventListener('DOMContentLoaded', function () {
  var hash = location.hash;
  if (hash.indexOf('#q=') === 0) {
    var q = decodeURIComponent(hash.slice(3));
    var box = document.getElementById('live-results');
    if (box) {
      box.innerHTML = '<p class="muted">Resultados en vivo para: ' + q + '</p>';
    }
  }
});
