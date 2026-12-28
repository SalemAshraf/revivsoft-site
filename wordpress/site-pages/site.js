/* Site pages: filters, question search, article contents list and two small calculators. */
(function () {
  var root = document.querySelector('.rvs');
  if (!root) { return; }
  var all = function (s, r) { return [].slice.call((r || root).querySelectorAll(s)); };
  var list = root.querySelector('[data-list]'), bar = root.querySelector('[data-filter]');
  var box = root.querySelector('[data-search]'), none = root.querySelector('.none');
  var value = '', word = '';
  function plain(s) { return s.toLowerCase().replace(/[\u064b-\u0652]/g, '').replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي'); }
  function apply() {
    var shown = 0;
    all('[data-c]', list).forEach(function (x) {
      var ok = (!value || x.getAttribute('data-c').split(' ').indexOf(value) > -1) && (!word || plain(x.textContent).indexOf(word) > -1);
      x.hidden = !ok;
      if (ok) { shown++; }
    });
    if (none) { none.hidden = shown > 0; }
  }
  if (bar && list) {
    all('button', bar).forEach(function (b, i, bs) {
      b.addEventListener('click', function () {
        var v = b.getAttribute('data-v');
        value = v === value ? '' : v;
        bs.forEach(function (x) { x.setAttribute('aria-pressed', String(x.getAttribute('data-v') === value)); });
        apply();
      });
    });
  }
  if (box) { box.addEventListener('input', function () { word = plain(box.value.trim()); apply(); }); }

  var links = all('.toc a[href^="#"]');
  if (links.length && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (e.isIntersecting) { links.forEach(function (l) { l.classList.toggle('on', l.getAttribute('href') === '#' + e.target.id); }); }
      });
    }, { rootMargin: '-15% 0px -70% 0px' });
    links.forEach(function (l) { var h = document.getElementById(l.getAttribute('href').slice(1)); if (h) { io.observe(h); } });
  }

  var calc = root.querySelector('[data-calc]');
  if (calc) {
    var num = function (n) { return Math.max(0, parseFloat(calc.querySelector('[name=' + n + ']').value) || 0); };
    var run = function () {
      var parcels = Math.round(num('n') * 30 * Math.min(100, num('c')) / 100 * Math.min(100, num('u')) / 100);
      calc.querySelector('[data-o=p]').textContent = parcels.toLocaleString('en');
      calc.querySelector('[data-o=m]').textContent = Math.round(parcels * num('r')).toLocaleString('en');
    };
    calc.addEventListener('input', run);
    run();
  }

  var shift = root.querySelector('[data-shift]');
  if (shift) {
    var names = shift.dataset.shift.split(','), days = shift.dataset.days.split(','), grid = shift.querySelector('.shgrid');
    var draw = function () {
      var n = +shift.querySelector('[name=s]:checked').value, turn = shift.querySelector('[name=r]:checked').value === '1', h = '';
      for (var w = 0; w < (turn ? 2 : 1); w++) {
        h += '<div><em>' + (turn ? shift.dataset.week + ' ' + (w + 1) : '') + '</em>' + days.map(function (d) { return '<em>' + d + '</em>'; }).join('') + '</div>';
        for (var g = 0; g <= n; g++) {
          h += '<div><b>' + shift.dataset.team + ' ' + (g + 1) + '</b>';
          for (var d = 0; d < 7; d++) {
            var off = d % (n + 1) === g, s = off ? -1 : (g + (turn ? w : 0) + (d % (n + 1) > g ? n - 1 : 0)) % n;
            h += off ? '<i></i>' : '<i class="x' + s + '">' + names[s] + '</i>';
          }
          h += '</div>';
        }
      }
      grid.innerHTML = h;
    };
    shift.addEventListener('change', draw);
    draw();
  }
})();
