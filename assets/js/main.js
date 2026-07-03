document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-toast]').forEach((toast) => {
    const close = toast.querySelector('[data-close-toast]');
    const hide = () => toast.remove();
    close?.addEventListener('click', hide);
    window.setTimeout(hide, 4200);
  });

  const sidebar = document.querySelector('[data-sidebar]');
  document.querySelector('[data-sidebar-open]')?.addEventListener('click', () => sidebar?.classList.add('open'));
  document.querySelector('[data-sidebar-close]')?.addEventListener('click', () => sidebar?.classList.remove('open'));

  document.querySelectorAll('.js-validate').forEach((form) => {
    form.addEventListener('submit', (event) => {
      let valid = true;
      form.querySelectorAll('[required]').forEach((field) => {
        field.classList.remove('field-error');
        if (!field.value.trim()) {
          field.classList.add('field-error');
          valid = false;
        }
      });

      const password = form.querySelector('input[type="password"][minlength]');
      if (password && password.value && password.value.length < Number(password.minLength)) {
        password.classList.add('field-error');
        valid = false;
      }

      const borrowDate = form.querySelector('[name="borrow_date"]');
      const dueDate = form.querySelector('[name="due_date"]');
      if (borrowDate && dueDate && dueDate.value < borrowDate.value) {
        dueDate.classList.add('field-error');
        valid = false;
      }

      if (!valid) {
        event.preventDefault();
        const firstError = form.querySelector('.field-error');
        firstError?.focus();
      }
    });
  });

  document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm || 'Lanjutkan aksi ini?')) {
        event.preventDefault();
      }
    });
  });

  document.querySelectorAll('[data-confirm-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      document.getElementById(trigger.dataset.confirmOpen)?.classList.add('open');
    });
  });

  document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      trigger.closest('.modal')?.classList.remove('open');
    });
  });

  document.querySelectorAll('.modal').forEach((modal) => {
    modal.addEventListener('click', (event) => {
      if (event.target === modal) {
        modal.classList.remove('open');
      }
    });
  });

  if (window.Chart && document.querySelector('[data-chart="category"]')) {
    new Chart(document.querySelector('[data-chart="category"]'), {
      type: 'doughnut',
      data: {
        labels: ['Fiksi', 'Novel', 'Pendidikan', 'Pengembangan Diri', 'Sosial Politik'],
        datasets: [{
          data: [31, 20, 11, 7, 4],
          backgroundColor: ['#4c78c2', '#f4c20d', '#9b9b9b', '#f47b20', '#4fac5b']
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, resizeDelay: 150 }
    });

    new Chart(document.querySelector('[data-chart="borrow"]'), {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
          label: 'Peminjaman',
          data: [0, 0, 6, 12, 31, 59, 27, 26, 42, 15, 0, 0],
          backgroundColor: '#9de3ef',
          borderColor: '#23006d',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        resizeDelay: 150,
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { display: false } }
      }
    });
  }
});
