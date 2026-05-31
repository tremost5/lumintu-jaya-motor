document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
      if (!confirm(button.dataset.confirm || 'Lanjutkan?')) {
        event.preventDefault();
      }
    });
  });

  const modal = document.getElementById('premiumModal');
  document.querySelectorAll('.premium-link, [data-premium-lock]').forEach((link) => {
    link.addEventListener('click', (event) => {
      if (link.dataset.premiumOpen === '1') {
        return;
      }
      event.preventDefault();
      if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      }
    });
  });

  document.querySelectorAll('[data-premium-close]').forEach((button) => {
    button.addEventListener('click', () => {
      if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }
    });
  });
});
