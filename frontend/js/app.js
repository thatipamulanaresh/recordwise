/* frontend/js/app.js */
/*
  Student Records Platform – Frontend JavaScript
  Features:
    • Form validation (HTML5 constraint API + custom checks)
    • Dynamic tables: search, filter, pagination (vanilla JS)
    • Chart rendering (Chart.js – CDN loaded in HTML)
    • Theme switching (dark / light) with localStorage persistence
    • Responsive sidebar toggle
    • Modal open/close handling
    • Toast notifications (auto‑dismiss)
*/

document.addEventListener('DOMContentLoaded', () => {
  initTheme();
  initSidebar();
  initForms();
  initDynamicTables();
  initCharts();
  initModals();
  initToasts();
});

/* ------------------------------------------------------------------ */
/* Theme Switching – stores user preference in localStorage */
function initTheme() {
  const stored = localStorage.getItem('theme') || 'light';
  setTheme(stored);
  const toggle = document.getElementById('themeToggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      const newTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
      setTheme(newTheme);
    });
  }
}

function setTheme(theme) {
  document.documentElement.dataset.theme = theme; // CSS uses [data-theme]
  localStorage.setItem('theme', theme);
  // optionally update meta tag for dark mode detection
}

/* ------------------------------------------------------------------ */
/* Responsive Sidebar – collapse/expand */
function initSidebar() {
  const toggle = document.getElementById('sidebarToggle');
  const sidebar = document.querySelector('.sidebar');
  if (!toggle || !sidebar) return;
  toggle.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
  });
}

/* ------------------------------------------------------------------ */
/* Form Validation – uses HTML5 constraints + custom rules */
function initForms() {
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', e => {
      e.preventDefault();
      if (validateForm(form)) {
        // placeholder: send via fetch API to backend
        submitForm(form);
      }
    });
  });
}

function validateForm(form) {
  let valid = true;
  const elements = Array.from(form.elements).filter(el => el.tagName !== 'BUTTON' && el.type !== 'submit');
  elements.forEach(el => {
    // reset previous error state
    el.classList.remove('input-error');
    const error = el.nextElementSibling;
    if (error && error.classList.contains('error-msg')) error.textContent = '';
    if (!el.checkValidity()) {
      valid = false;
      el.classList.add('input-error');
      if (error && error.classList.contains('error-msg')) {
        error.textContent = el.validationMessage;
      }
    }
    // Custom rules (example: email or numeric ID for student login)
    if (el.id === 'emailOrId' && el.value) {
      const isEmail = /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(el.value);
      const isNumeric = /^\d+$/.test(el.value);
      if (!isEmail && !isNumeric) {
        valid = false;
        el.classList.add('input-error');
        if (error && error.classList.contains('error-msg')) error.textContent = 'Enter a valid email or numeric ID.';
      }
    }
  });
  if (!valid) showToast('Please fix the highlighted fields.', 'warning');
  return valid;
}

function submitForm(form) {
  const action = form.getAttribute('action') || '#';
  const method = form.getAttribute('method') || 'POST';
  const data = new FormData(form);
  fetch(action, { method, body: data })
    .then(res => res.json())
    .then(json => {
      showToast(json.message || 'Operation successful', 'success');
      // optional: close modal, refresh table, etc.
    })
    .catch(err => {
      console.error(err);
      showToast('Server error – please try again.', 'danger');
    });
}

/* ------------------------------------------------------------------ */
/* Dynamic Tables – search, filter, pagination */
function initDynamicTables() {
  const tables = document.querySelectorAll('.dynamic-table');
  tables.forEach(table => {
    const tbody = table.querySelector('tbody');
    if (!tbody) return;
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const perPage = parseInt(table.dataset.perPage) || 10;
    let currentPage = 1;
    const searchInput = document.querySelector(`[data-table-search="${table.id}"]`);
    const filterSelect = document.querySelector(`[data-table-filter="${table.id}"]`);

    function render() {
      // filter by search
      let filtered = rows;
      if (searchInput && searchInput.value) {
        const term = searchInput.value.toLowerCase();
        filtered = filtered.filter(row => row.textContent.toLowerCase().includes(term));
      }
      // filter by select (expects data-filter-value on <tr>)
      if (filterSelect && filterSelect.value) {
        const val = filterSelect.value;
        filtered = filtered.filter(row => row.dataset.filterValue === val);
      }
      const total = filtered.length;
      const pages = Math.ceil(total / perPage) || 1;
      // clamp page number
      if (currentPage > pages) currentPage = pages;
      const start = (currentPage - 1) * perPage;
      const end = start + perPage;
      // hide all, then show slice
      rows.forEach(r => r.style.display = 'none');
      filtered.slice(start, end).forEach(r => r.style.display = 'table-row');
      renderPagination(pages);
    }

    function renderPagination(pages) {
      let container = table.parentElement.querySelector('.table-pagination');
      if (!container) {
        container = document.createElement('div');
        container.className = 'table-pagination';
        table.parentElement.appendChild(container);
      }
      container.innerHTML = '';
      for (let i = 1; i <= pages; i++) {
        const btn = document.createElement('button');
        btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
        btn.textContent = i;
        btn.addEventListener('click', () => { currentPage = i; render(); });
        container.appendChild(btn);
      }
    }

    if (searchInput) searchInput.addEventListener('input', () => { currentPage = 1; render(); });
    if (filterSelect) filterSelect.addEventListener('change', () => { currentPage = 1; render(); });

    render(); // initial render
  });
}

/* ------------------------------------------------------------------ */
/* Chart Rendering – expects <canvas data-chart-type="bar|line|pie" data-chart-labels="..." data-chart-values="..." */
function initCharts() {
  const canvases = document.querySelectorAll('canvas[data-chart-type]');
  if (!canvases.length) return;
  // Ensure Chart.js is loaded (it may be added via CDN in HTML)
  if (typeof Chart === 'undefined') {
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
    script.onload = () => renderAll();
    document.head.appendChild(script);
  } else {
    renderAll();
  }

  function renderAll() {
    canvases.forEach(drawChart);
  }

  function drawChart(canvas) {
    const type = canvas.dataset.chartType;
    const labels = JSON.parse(canvas.dataset.chartLabels || '[]');
    const values = JSON.parse(canvas.dataset.chartValues || '[]');
    const bg = canvas.dataset.chartBg ? JSON.parse(canvas.dataset.chartBg) : undefined;
    const chart = new Chart(canvas.getContext('2d'), {
      type,
      data: {
        labels,
        datasets: [{
          label: canvas.dataset.chartTitle || '',
          data: values,
          backgroundColor: bg || 'rgba(75,192,192,0.4)',
          borderColor: 'rgba(75,192,192,1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: type !== 'bar' }
        }
      }
    });
  }
}

/* ------------------------------------------------------------------ */
/* Modal Actions – data-modal-target="#modalId" on toggle buttons */
function initModals() {
  document.body.addEventListener('click', e => {
    const trigger = e.target.closest('[data-modal-open]');
    if (trigger) {
      e.preventDefault();
      const modalId = trigger.dataset.modalOpen;
      const modal = document.querySelector(modalId);
      if (modal) modal.classList.add('active');
    }
    const closeBtn = e.target.closest('[data-modal-close]');
    if (closeBtn) {
      const modal = closeBtn.closest('.modal');
      if (modal) modal.classList.remove('active');
    }
  });
}

/* ------------------------------------------------------------------ */
/* Toast Notifications – container #toastContainer */
function initToasts() {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
}

function showToast(message, type = 'info', duration = 4000) {
  const container = document.getElementById('toastContainer');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.textContent = message;
  container.appendChild(toast);
  setTimeout(() => {
    toast.classList.add('fade-out');
    toast.addEventListener('transitionend', () => toast.remove());
  }, duration);
}

/* ------------------------------------------------------------------ */
/* Utility – debounce for search inputs */
function debounce(fn, delay) {
  let timeout;
  return (...args) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => fn.apply(this, args), delay);
  };
}

/* End of app.js */
