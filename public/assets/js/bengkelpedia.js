/* ==========================================================================
   Bengkelpedia UI Helpers
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Sidebar Toggle (Desktop collapse + Mobile drawer)
  const toggleBtn = document.getElementById('bpSidebarToggle');
  const backdrop = document.getElementById('bpSidebarBackdrop');

  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      if (window.innerWidth < 992) {
        document.body.classList.toggle('bp-sidebar-open');
      } else {
        document.body.classList.toggle('bp-sidebar-collapsed');
      }
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', () => {
      document.body.classList.remove('bp-sidebar-open');
    });
  }

  window.addEventListener('resize', () => {
    if (window.innerWidth >= 992) {
      document.body.classList.remove('bp-sidebar-open');
    }
  });

  // 2. Password Visibility Toggle
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = document.getElementById(targetId);
      const icon = btn.querySelector('i');
      if (!input) return;

      if (input.type === 'password') {
        input.type = 'text';
        if (icon) icon.className = 'bi bi-eye-slash';
      } else {
        input.type = 'password';
        if (icon) icon.className = 'bi bi-eye';
      }
    });
  });

  // 3. Live Image Upload Preview
  document.querySelectorAll('[data-preview-target]').forEach((input) => {
    input.addEventListener('change', (e) => {
      const file = e.target.files && e.target.files[0];
      const preview = document.querySelector(input.getAttribute('data-preview-target'));
      const placeholder = document.querySelector(input.getAttribute('data-preview-placeholder'));
      if (!file || !preview) return;

      const reader = new FileReader();
      reader.onload = (ev) => {
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
        if (placeholder) placeholder.classList.add('d-none');
      };
      reader.readAsDataURL(file);
    });
  });

  // 4. Table Live Search + Status Filter Chips
  document.querySelectorAll('[data-table-filter]').forEach((container) => {
    const tableSelector = container.getAttribute('data-table-filter');
    const table = document.querySelector(tableSelector);
    if (!table) return;

    const searchInput = container.querySelector('[data-filter-search]');
    const chips = container.querySelectorAll('[data-filter-status]');
    let currentStatus = 'all';

    const applyFilter = () => {
      const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
      const rows = table.querySelectorAll('tbody tr[data-filter-row]');
      let visibleCount = 0;

      rows.forEach((row) => {
        const text = row.innerText.toLowerCase();
        const status = (row.getAttribute('data-status') || '').toLowerCase();
        const matchesQuery = !query || text.includes(query);
        const matchesStatus = currentStatus === 'all' || status === currentStatus;
        const show = matchesQuery && matchesStatus;
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
      });

      const emptyRow = table.querySelector('tbody tr[data-empty-filter]');
      if (emptyRow) {
        emptyRow.classList.toggle('d-none', visibleCount > 0 || rows.length === 0);
      }
    };

    if (searchInput) {
      searchInput.addEventListener('input', applyFilter);
    }

    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        chips.forEach((c) => c.classList.remove('active'));
        chip.classList.add('active');
        currentStatus = (chip.getAttribute('data-filter-status') || 'all').toLowerCase();
        applyFilter();
      });
    });
  });

  // 5. Auto-dismiss success alerts after 5s
  document.querySelectorAll('.bp-alert.auto-dismiss').forEach((alertEl) => {
    setTimeout(() => {
      if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
        bsAlert.close();
      }
    }, 5000);
  });
});
