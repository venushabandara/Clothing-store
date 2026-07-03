document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.nav');
  if (toggle && nav) toggle.addEventListener('click', () => nav.classList.toggle('open'));

  document.querySelectorAll('[data-confirm]').forEach(button => {
    button.addEventListener('click', event => {
      if (!confirm(button.dataset.confirm || 'Are you sure?')) event.preventDefault();
    });
  });

  const qtyInputs = document.querySelectorAll('input[type="number"][min="1"]');
  qtyInputs.forEach(input => input.addEventListener('input', () => {
    if (Number(input.value) < 1) input.value = 1;
  }));
});
