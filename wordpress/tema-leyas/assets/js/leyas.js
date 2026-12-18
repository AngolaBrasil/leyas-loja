/* Tema Leyas: sem dependências. Rolagem suave até o topo ao abrir abas da página de produto em telas pequenas. */
(function () {
  'use strict';
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('.wc-tabs a');
    if (a && window.innerWidth < 768) {
      var panel = document.querySelector(a.getAttribute('href'));
      if (panel) { setTimeout(function () { panel.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 50); }
    }
  });
})();
