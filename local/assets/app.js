/**
 * Local Dev Dashboard Client Script
 */

document.addEventListener('DOMContentLoaded', () => {
  initTabs();
  initSearch();
});

// Tab Switching
function initTabs() {
  const tabBtns = document.querySelectorAll('.tab-btn');
  const tabPanels = document.querySelectorAll('.tab-panel');

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-tab');

      tabBtns.forEach(b => b.classList.remove('active'));
      tabPanels.forEach(p => p.classList.remove('active'));

      btn.classList.add('active');
      const activePanel = document.getElementById(`tab-${target}`);
      if (activePanel) {
        activePanel.classList.add('active');
      }
    });
  });
}

// Search Filtering
function initSearch() {
  const pluginSearch = document.getElementById('plugin-search');
  if (pluginSearch) {
    pluginSearch.addEventListener('input', (e) => {
      const query = e.target.value.toLowerCase().trim();
      const cards = document.querySelectorAll('#plugins-list .plugin-card');
      
      cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(query)) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  }

  const themeSearch = document.getElementById('theme-search');
  if (themeSearch) {
    themeSearch.addEventListener('input', (e) => {
      const query = e.target.value.toLowerCase().trim();
      const cards = document.querySelectorAll('#themes-list .theme-card');
      
      cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(query)) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    });
  }
}

// Toast Notifications
function showToast(message, type = 'success') {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `
    <span>${type === 'success' ? '✅' : '⚠️'}</span>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}

// API Call helper
async function callAction(action, data = {}) {
  const formData = new FormData();
  formData.append('action', action);
  for (const key in data) {
    formData.append(key, data[key]);
  }

  try {
    const res = await fetch('index.php', {
      method: 'POST',
      body: formData
    });
    return await res.json();
  } catch (err) {
    return { success: false, message: 'Lỗi kết nối máy chủ: ' + err.message };
  }
}

// Plugin Single Action
async function togglePlugin(pluginFile, activate, btn) {
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Đang xử lý...';

  const result = await callAction(activate ? 'activate_plugin' : 'deactivate_plugin', {
    plugin: pluginFile
  });

  if (result.success) {
    showToast(result.message, 'success');
    setTimeout(() => window.location.reload(), 600);
  } else {
    showToast(result.message || 'Thao tác thất bại!', 'error');
    btn.disabled = false;
    btn.innerHTML = originalText;
  }
}

// ==========================================
// Plugin Bulk Actions & Filtering
// ==========================================
function filterPlugins(type, btn) {
  const filterBtns = document.querySelectorAll('#tab-plugins .theme-filter-pills .filter-pill');
  filterBtns.forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');

  const cards = document.querySelectorAll('#plugins-list .plugin-card');
  cards.forEach(card => {
    const status = card.getAttribute('data-status');
    if (type === 'all' || status === type) {
      card.style.display = 'flex';
    } else {
      card.style.display = 'none';
    }
  });
}

function toggleSelectAllPlugins(isChecked) {
  const visibleCheckboxes = document.querySelectorAll('#plugins-list .plugin-card:not([style*="display: none"]) .plugin-item-checkbox');
  visibleCheckboxes.forEach(cb => {
    cb.checked = isChecked;
  });
  updatePluginSelectedCount();
}

function updatePluginSelectedCount() {
  const selected = document.querySelectorAll('#plugins-list .plugin-item-checkbox:checked');
  const count = selected.length;
  const countEl = document.getElementById('plugin-selected-count');
  if (countEl) countEl.textContent = count;

  const btnActivate = document.getElementById('btn-bulk-activate');
  const btnDeactivate = document.getElementById('btn-bulk-deactivate');
  const selectAll = document.getElementById('select-all-plugins');

  if (btnActivate) btnActivate.disabled = (count === 0);
  if (btnDeactivate) btnDeactivate.disabled = (count === 0);

  const allVisible = document.querySelectorAll('#plugins-list .plugin-card:not([style*="display: none"]) .plugin-item-checkbox');
  if (selectAll && allVisible.length > 0) {
    selectAll.checked = (count === allVisible.length);
  }
}

async function bulkTogglePlugins(activate, btn) {
  const selectedCbs = document.querySelectorAll('#plugins-list .plugin-item-checkbox:checked');
  const plugins = Array.from(selectedCbs).map(cb => cb.value);

  if (plugins.length === 0) {
    showToast('Vui lòng chọn ít nhất một plugin để thao tác!', 'error');
    return;
  }

  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Đang xử lý...';

  const formData = new FormData();
  formData.append('action', activate ? 'bulk_activate_plugins' : 'bulk_deactivate_plugins');
  plugins.forEach(p => formData.append('plugins[]', p));

  try {
    const res = await fetch('index.php', { method: 'POST', body: formData });
    const result = await res.json();
    if (result.success) {
      showToast(result.message, 'success');
      setTimeout(() => window.location.reload(), 600);
    } else {
      showToast(result.message || 'Lỗi thao tác hàng loạt!', 'error');
      btn.disabled = false;
      btn.innerHTML = originalText;
    }
  } catch (err) {
    showToast('Lỗi kết nối: ' + err.message, 'error');
    btn.disabled = false;
    btn.innerHTML = originalText;
  }
}

async function toggleAllGlobalPlugins(activate, btn) {
  const confirmMsg = activate 
    ? 'Bạn có chắc chắn muốn KÍCH HOẠT TOÀN BỘ tất cả plugin trong kho không?' 
    : 'Bạn có chắc chắn muốn TẮT TOÀN BỘ plugin không?';
    
  if (!confirm(confirmMsg)) {
    return;
  }

  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Đang xử lý...';

  const result = await callAction(activate ? 'activate_all_plugins' : 'deactivate_all_plugins');

  if (result.success) {
    showToast(result.message, 'success');
    setTimeout(() => window.location.reload(), 700);
  } else {
    showToast(result.message || 'Lỗi thao tác!', 'error');
    btn.disabled = false;
    btn.innerHTML = originalText;
  }
}


// Theme Actions
async function activateTheme(stylesheet, btn) {
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Đang kích hoạt...';

  const result = await callAction('activate_theme', {
    theme: stylesheet
  });

  if (result.success) {
    showToast(result.message, 'success');
    setTimeout(() => window.location.reload(), 600);
  } else {
    showToast(result.message || 'Kích hoạt theme thất bại!', 'error');
    btn.disabled = false;
    btn.innerHTML = originalText;
  }
}

// Create Starter Theme
async function createStarterTheme(btn) {
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Đang tạo theme mẫu...';

  const result = await callAction('create_starter_theme');

  if (result.success) {
    showToast(result.message, 'success');
    setTimeout(() => window.location.reload(), 800);
  } else {
    showToast(result.message || 'Tạo theme thất bại!', 'error');
    btn.disabled = false;
    btn.innerHTML = originalText;
  }
}

// Flush Cache
async function flushCache(btn) {
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Đang dọn dẹp...';

  const result = await callAction('flush_cache');

  if (result.success) {
    showToast(result.message, 'success');
  } else {
    showToast(result.message || 'Lỗi khi xóa cache!', 'error');
  }

  btn.disabled = false;
  btn.innerHTML = originalText;
}

// ==========================================
// Theme Filters & Live Preview Studio
// ==========================================
let currentPreviewSlug = '';

function filterThemes(type, btn) {
  const filterBtns = document.querySelectorAll('.theme-filter-pills .filter-pill');
  filterBtns.forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');

  const cards = document.querySelectorAll('#themes-list .theme-card');
  cards.forEach(card => {
    const status = card.getAttribute('data-status');
    if (type === 'all' || status === type) {
      card.style.display = 'flex';
    } else {
      card.style.display = 'none';
    }
  });
}

function openLivePreview(slug, name) {
  currentPreviewSlug = slug;
  const modal = document.getElementById('live-preview-modal');
  const iframe = document.getElementById('preview-iframe');
  const titleEl = document.getElementById('preview-modal-title');
  const slugEl = document.getElementById('preview-modal-slug');
  const selectEl = document.getElementById('modal-theme-select');
  const tabLink = document.getElementById('modal-open-tab');

  titleEl.textContent = name || slug;
  slugEl.textContent = `previewing: ${slug}`;
  if (selectEl) selectEl.value = slug;

  const previewUrl = `/?preview_theme=${encodeURIComponent(slug)}`;
  iframe.src = previewUrl;
  tabLink.href = previewUrl;

  modal.classList.add('is-open');
  document.body.style.overflow = 'hidden';
}

function closeLivePreview() {
  const modal = document.getElementById('live-preview-modal');
  const iframe = document.getElementById('preview-iframe');
  modal.classList.remove('is-open');
  iframe.src = 'about:blank';
  document.body.style.overflow = '';
}

function switchModalTheme(slug) {
  if (!slug) return;
  const selectEl = document.getElementById('modal-theme-select');
  const option = selectEl.options[selectEl.selectedIndex];
  const name = option ? option.text : slug;
  openLivePreview(slug, name);
}

function setViewport(width, btn) {
  const shell = document.getElementById('preview-frame-shell');
  const buttons = document.querySelectorAll('.viewport-switcher .vp-btn');
  buttons.forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');

  shell.style.width = width;
}

async function activateFromModal() {
  if (!currentPreviewSlug) return;
  const btn = document.getElementById('modal-activate-btn');
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '⏳ Đang kích hoạt...';

  const result = await callAction('activate_theme', {
    theme: currentPreviewSlug
  });

  if (result.success) {
    showToast(result.message, 'success');
    setTimeout(() => {
      window.location.reload();
    }, 600);
  } else {
    showToast(result.message || 'Lỗi khi kích hoạt theme!', 'error');
    btn.disabled = false;
    btn.innerHTML = originalText;
  }
}

// Global Keyboard Escape for Modal
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    const modal = document.getElementById('live-preview-modal');
    if (modal && modal.classList.contains('is-open')) {
      closeLivePreview();
    }
  }
});

