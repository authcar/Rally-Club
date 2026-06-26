// CourtServe scroll/entrance animations — powered by Motion One (window.Motion)
// Loaded after public/assets/js/motion.min.js, which exposes the global `Motion`.
(function () {
  if (!window.Motion) {
    console.warn('[CourtServe] Motion not loaded — check the motion.min.js <script> tag.');
    return;
  }
  const { animate, inView, stagger } = window.Motion;

  // Respect users who prefer reduced motion.
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  // Fade + rise any element tagged data-animate when it scrolls into view.
  inView('[data-animate]', (el) => {
    animate(
      el,
      { opacity: [0, 1], transform: ['translateY(24px)', 'translateY(0px)'] },
      { duration: 0.6, easing: [0.22, 1, 0.36, 1] }
    );
  }, { margin: '0px 0px -10% 0px' });

  // Stagger children of any [data-animate-group] (e.g. the service/court cards).
  inView('[data-animate-group]', (group) => {
    const items = group.querySelectorAll(':scope > *');
    animate(
      items,
      { opacity: [0, 1], transform: ['translateY(28px)', 'translateY(0px)'] },
      { duration: 0.55, delay: stagger(0.1), easing: [0.22, 1, 0.36, 1] }
    );
  });
})();
