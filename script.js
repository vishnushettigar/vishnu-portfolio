const bars = document.querySelectorAll(".bars i");
const replay = document.querySelector('.trace button');
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function updateReplay() {
  replay.hidden = reducedMotion.matches;
  if (replay.hidden) bars.forEach(stopReplay);
}

function stopReplay(bar) {
  bar.getAnimations().forEach(animation => animation.cancel());
}

if (Element.prototype.animate && Element.prototype.getAnimations) {
  updateReplay();
  reducedMotion.addEventListener('change', updateReplay);

  replay.addEventListener('click', () => {
    bars.forEach(bar => {
      stopReplay(bar);
      const milliseconds = parseInt(bar.nextElementSibling.textContent, 10);
      bar.animate([{ transform: 'scaleX(0)' }, { transform: 'scaleX(1)' }], milliseconds * 5);
    });
  });
}
