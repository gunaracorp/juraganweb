/* JuraganWebsite — interaksi ringan, tanpa framework */
(function () {
  'use strict';

  // Menu mobile
  var btn = document.getElementById('menu-btn');
  var menu = document.getElementById('mobile-menu');
  if (btn && menu) {
    btn.addEventListener('click', function () { menu.classList.toggle('hidden'); });
  }

  // Auto-dismiss flash
  var flash = document.getElementById('flash');
  if (flash) setTimeout(function () { flash.style.transition = 'opacity .4s'; flash.style.opacity = '0'; setTimeout(function(){flash.remove()},400); }, 6000);

  // Filter paket (pricing)
  document.querySelectorAll('[data-filter]').forEach(function (b) {
    b.addEventListener('click', function () {
      var cat = b.getAttribute('data-filter');
      document.querySelectorAll('[data-filter]').forEach(function (x) {
        var on = x === b;
        x.classList.toggle('bg-primary', on);
        x.classList.toggle('text-primary-foreground', on);
        x.classList.toggle('border-transparent', on);
      });
      document.querySelectorAll('[data-cat]').forEach(function (sec) {
        sec.classList.toggle('hidden', !(cat === 'all' || sec.getAttribute('data-cat') === cat));
      });
    });
  });

  // Table pembelian — tandai baris
  document.querySelectorAll('form[data-redirect]').forEach(function (f) {
    f.addEventListener('submit', function () {
      var b = f.querySelector('button[type=submit]');
      if (b) { b.disabled = true; b.textContent = 'Memproses…'; }
    });
  });
})();
