// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {

  // ===== SIDEBAR TOGGLE (MOBILE) =====
  const hamburger = document.querySelector('.hamburger');
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.createElement('div');
  overlay.className = 'sidebar-overlay';
  overlay.style.cssText = 'display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:99;';
  document.body.appendChild(overlay);

  if (hamburger) {
    hamburger.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
    });
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('open');
      overlay.style.display = 'none';
    });
  }

  // ===== NOTIFICATIONS DROPDOWN =====
  const notifBtn = document.querySelector('.notif-btn');
  const notifDropdown = document.querySelector('.notif-dropdown');

  if (notifBtn && notifDropdown) {
    notifBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      notifDropdown.classList.toggle('open');
      // Mark as read via AJAX
      if (notifDropdown.classList.contains('open')) {
        fetch('?action=mark_read', { method: 'POST' }).catch(() => {});
        const badge = notifBtn.querySelector('.notif-badge');
        if (badge) badge.style.display = 'none';
      }
    });
    document.addEventListener('click', () => {
      notifDropdown.classList.remove('open');
    });
    notifDropdown.addEventListener('click', (e) => e.stopPropagation());
  }

  // ===== MODAL =====
  window.openModal = function(id) {
    const overlay = document.getElementById(id);
    if (overlay) {
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  };

  window.closeModal = function(id) {
    const overlay = document.getElementById(id);
    if (overlay) {
      overlay.classList.remove('active');
      document.body.style.overflow = '';
    }
  };

  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
      if (e.target === this) {
        this.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  });

  document.querySelectorAll('[data-modal]').forEach(btn => {
    btn.addEventListener('click', () => openModal(btn.dataset.modal));
  });

  document.querySelectorAll('.modal-close').forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = btn.closest('.modal-overlay');
      if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  });

  // ===== TABS =====
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const tabGroup = this.closest('.tabs');
      const target = this.dataset.tab;
      tabGroup.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const container = tabGroup.nextElementSibling;
      if (container) {
        container.querySelectorAll('.tab-content').forEach(c => {
          c.style.display = c.id === target ? 'block' : 'none';
        });
      }
    });
  });

  // ===== CONFIRM DELETE =====
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function(e) {
      if (!confirm(this.dataset.confirm || 'Yakin ingin menghapus data ini?')) {
        e.preventDefault();
      }
    });
  });

  // ===== ALERT AUTO DISMISS =====
  document.querySelectorAll('.alert-auto').forEach(alert => {
    setTimeout(() => {
      alert.style.opacity = '0';
      alert.style.transition = 'opacity 0.5s';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });

  // ===== SEARCH FILTER =====
  const searchInputs = document.querySelectorAll('[data-search-target]');
  searchInputs.forEach(input => {
    input.addEventListener('input', function() {
      const targetId = this.dataset.searchTarget;
      const target = document.getElementById(targetId);
      if (!target) return;
      const q = this.value.toLowerCase();
      target.querySelectorAll('[data-searchable]').forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(q) ? '' : 'none';
      });
    });
  });

  // ===== TOOLTIPS =====
  document.querySelectorAll('[data-tooltip]').forEach(el => {
    el.addEventListener('mouseenter', function() {
      const tip = document.createElement('div');
      tip.className = 'tooltip-popup';
      tip.textContent = this.dataset.tooltip;
      tip.style.cssText = 'position:absolute;background:#1F2937;color:white;font-size:11px;padding:4px 10px;border-radius:6px;z-index:9999;white-space:nowrap;pointer-events:none;';
      document.body.appendChild(tip);
      const rect = this.getBoundingClientRect();
      tip.style.top = (rect.bottom + window.scrollY + 6) + 'px';
      tip.style.left = (rect.left + window.scrollX) + 'px';
      this._tooltip = tip;
    });
    el.addEventListener('mouseleave', function() {
      if (this._tooltip) { this._tooltip.remove(); this._tooltip = null; }
    });
  });

  // ===== PROGRESS ANIMATION =====
  document.querySelectorAll('.progress-fill').forEach(bar => {
    const target = bar.style.width;
    bar.style.width = '0%';
    requestAnimationFrame(() => {
      bar.style.width = target;
    });
  });

});

// ===== CHART HELPERS =====
function createDonutChart(canvasId, completed, total, color = '#6C3CE1') {
  const canvas = document.getElementById(canvasId);
  if (!canvas || !window.Chart) return;
  const incomplete = total - completed;
  new Chart(canvas, {
    type: 'doughnut',
    data: {
      labels: ['Selesai', 'Belum Selesai'],
      datasets: [{
        data: [completed, incomplete],
        backgroundColor: [color, '#E5E7EB'],
        borderWidth: 0,
        hoverOffset: 4
      }]
    },
    options: {
      cutout: '72%',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => `${ctx.label}: ${ctx.parsed} tugas`
          }
        }
      }
    }
  });
}

function createBarChart(canvasId, labels, data1, data2) {
  const canvas = document.getElementById(canvasId);
  if (!canvas || !window.Chart) return;
  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Tugas Diberikan',
          data: data1,
          backgroundColor: 'rgba(108,60,225,0.7)',
          borderRadius: 6
        },
        {
          label: 'Tugas Dikumpulkan',
          data: data2,
          backgroundColor: 'rgba(6,182,212,0.7)',
          borderRadius: 6
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { position: 'top' } },
      scales: {
        y: { beginAtZero: true, grid: { color: '#F3F4F6' } },
        x: { grid: { display: false } }
      }
    }
  });
}