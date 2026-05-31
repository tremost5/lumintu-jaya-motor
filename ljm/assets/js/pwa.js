if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/ljm/sw.js', { scope: '/ljm/' }).catch(() => {});
  });
}
