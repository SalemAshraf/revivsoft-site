(function(){var w=document.querySelector('.rx-window');if(!w||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
function f(){w.style.setProperty('--tilt',1-Math.min(1,Math.max(0,scrollY/480)))}addEventListener('scroll',f,{passive:true});f()})();
