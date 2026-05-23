'use strict';

function showToast(message, icon = '✨') {
  const container = document.getElementById('toastContainer');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = 'toast-msg';
  toast.innerHTML = `<span>${icon}</span> ${message}`;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3800);
}

function initPasswordStrength() {
  const input = document.getElementById('password');
  const bar   = document.getElementById('pwStrengthBar');
  if (!input || !bar) return;

  input.addEventListener('input', () => {
    const v = input.value;
    let score = 0;
    if (v.length >= 8)                    score++;
    if (/[A-Z]/.test(v))                  score++;
    if (/[0-9]/.test(v))                  score++;
    if (/[^A-Za-z0-9]/.test(v))           score++;

    const colors = ['#E8B4C8', '#DCC6FF', '#B9A3FF', '#8BC8F7'];
    const widths  = ['25%', '50%', '75%', '100%'];
    bar.style.width      = v.length ? widths[score - 1] || '10%' : '0';
    bar.style.background = v.length ? colors[score - 1] || colors[0] : '';
  });
}

function initConfirmPassword() {
  const pw  = document.getElementById('password');
  const cpw = document.getElementById('confirm_password');
  const msg = document.getElementById('pwMatchMsg');
  if (!pw || !cpw) return;

  cpw.addEventListener('input', () => {
    if (!msg) return;
    if (cpw.value === '') { msg.textContent = ''; return; }
    if (pw.value === cpw.value) {
      msg.textContent = '✓ Password match';
      msg.style.color = '#9A7ADA';
    } else {
      msg.textContent = '✗ Password does not match';
      msg.style.color = '#E8B4C8';
    }
  });
}

function initFilterTabs() {
  const tabs  = document.querySelectorAll('.filter-tab');
  const items = document.querySelectorAll('.task-item');
  if (!tabs.length) return;

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const filter = tab.dataset.filter;
      let visible = 0;

      items.forEach(item => {
        const status = item.dataset.status;
        const show =
          filter === 'all'     ||
          (filter === 'done'    && status === '1') ||
          (filter === 'pending' && status === '0');

        item.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      const emptyState = document.getElementById('emptyState');
      if (emptyState) emptyState.style.display = visible === 0 ? '' : 'none';
    });
  });
}

function animateTasks() {
  document.querySelectorAll('.task-item').forEach((item, i) => {
    item.style.animationDelay = `${i * 0.06}s`;
  });
}

function autoDismissAlerts() {
  document.querySelectorAll('.alert-custom').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .4s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 420);
    }, 4000);
  });
}

function cyclePlaceholders() {
  const input = document.getElementById('taskInput');
  if (!input) return;
  const hints = [
    'Add a new task…',
    'What do you want to accomplish?',
    'Type something to do today…',
    'Stay productive! Add a task…',
  ];
  let i = 0;
  setInterval(() => {
    i = (i + 1) % hints.length;
    input.placeholder = hints[i];
  }, 4000);
}

document.addEventListener('DOMContentLoaded', () => {
  initPasswordStrength();
  initConfirmPassword();
  initFilterTabs();
  animateTasks();
  autoDismissAlerts();
  cyclePlaceholders();
});