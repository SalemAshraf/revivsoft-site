/* Product pages: feature tabs and the "is this for you" checker. */
(function () {
  var root = document.querySelector('.rvp');
  if (!root) { return; }
  var tabs = [].slice.call(root.querySelectorAll('[role=tab]'));
  function pick(t, focus) {
    tabs.forEach(function (x) {
      var on = x === t;
      x.setAttribute('aria-selected', on);
      x.tabIndex = on ? 0 : -1;
      document.getElementById(x.getAttribute('aria-controls')).hidden = !on;
    });
    if (focus) { t.focus({ preventScroll: true }); }
    var l = t.parentNode, a = t.getBoundingClientRect(), b = l.getBoundingClientRect();
    if (l.scrollWidth > l.clientWidth) { l.scrollBy({ left: a.left + a.width / 2 - b.left - b.width / 2, behavior: 'smooth' }); }
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { pick(t); });
    t.addEventListener('keydown', function (e) {
      var fwd = document.documentElement.dir === 'rtl' ? 'ArrowLeft' : 'ArrowRight';
      var n = 0;
      if (e.key === 'ArrowDown' || e.key === fwd) { n = 1; }
      else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft' || e.key === 'ArrowRight') { n = -1; }
      if (n) { e.preventDefault(); pick(tabs[(i + n + tabs.length) % tabs.length], true); }
    });
  });
  var fit = root.querySelector('.fit');
  if (!fit) { return; }
  var boxes = [].slice.call(fit.querySelectorAll('input')), txt = fit.dataset.t.split('|');
  var ft = fit.querySelector('.ft'), first = ft.textContent, num = fit.querySelector('.fn'), ring = fit.querySelector('.fr');
  function upd() {
    var n = boxes.filter(function (b) { return b.checked; }).length, k = n === 0 ? 0 : (n < 3 ? 1 : 2);
    num.textContent = num.textContent.replace(/^\d/, n);
    ring.style.strokeDasharray = (n * 52.78) + ' 264';
    ring.style.strokeOpacity = n ? 1 : 0;
    ft.textContent = k ? txt[k] : first;
    [0, 1, 2].forEach(function (i) { fit.querySelector('.f' + i).hidden = i !== k; });
  }
  boxes.forEach(function (b) { b.addEventListener('change', upd); });
  upd();
})();
