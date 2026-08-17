<?php
/**
 * Local Developer Dashboard & Control Hub
 * Dedicated for Local WordPress Development
 */

// Load WordPress Core Environment
require_once dirname(__DIR__) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/theme.php';

// Handle 1-Click Auto-Login
if (isset($_GET['autologin'])) {
    $admin_user = get_user_by('login', 'admin');
    if (!$admin_user) {
        $users = get_users(array('role' => 'administrator', 'number' => 1));
        if (!empty($users)) {
            $admin_user = $users[0];
        }
    }
    
    if ($admin_user) {
        wp_clear_auth_cookie();
        wp_set_current_user($admin_user->ID, $admin_user->user_login);
        wp_set_auth_cookie($admin_user->ID, true);
        do_action('wp_login', $admin_user->user_login, $admin_user);
        
        $redirect_to = isset($_GET['redirect']) ? sanitize_text_field($_GET['redirect']) : admin_url();
        wp_safe_redirect($redirect_to);
        exit;
    }
}

// Handle AJAX Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');
    $action = sanitize_text_field($_POST['action']);

    if ($action === 'activate_plugin') {
        $plugin = sanitize_text_field($_POST['plugin'] ?? '');
        $result = activate_plugin($plugin);
        if (is_wp_error($result)) {
            echo json_encode(['success' => false, 'message' => $result->get_error_message()]);
        } else {
            echo json_encode(['success' => true, 'message' => 'Đã kích hoạt plugin thành công!']);
        }
        exit;
    }

    if ($action === 'deactivate_plugin') {
        $plugin = sanitize_text_field($_POST['plugin'] ?? '');
        deactivate_plugins(array($plugin));
        echo json_encode(['success' => true, 'message' => 'Đã tắt plugin thành công!']);
        exit;
    }

    if ($action === 'bulk_activate_plugins') {
        $plugins = isset($_POST['plugins']) ? (array)$_POST['plugins'] : [];
        $activated_count = 0;
        foreach ($plugins as $p) {
            $p = sanitize_text_field($p);
            if (!empty($p)) {
                $res = activate_plugin($p);
                if (!is_wp_error($res)) {
                    $activated_count++;
                }
            }
        }
        echo json_encode(['success' => true, 'message' => "Đã kích hoạt hàng loạt thành công {$activated_count} plugin!"]);
        exit;
    }

    if ($action === 'bulk_deactivate_plugins') {
        $plugins = isset($_POST['plugins']) ? (array)$_POST['plugins'] : [];
        $clean_plugins = [];
        foreach ($plugins as $p) {
            $clean_plugins[] = sanitize_text_field($p);
        }
        deactivate_plugins($clean_plugins);
        echo json_encode(['success' => true, 'message' => "Đã tắt hàng loạt thành công " . count($clean_plugins) . " plugin!"]);
        exit;
    }

    if ($action === 'activate_all_plugins') {
        $all_available = get_plugins();
        $count = 0;
        foreach (array_keys($all_available) as $plugin_file) {
            $res = activate_plugin($plugin_file);
            if (!is_wp_error($res)) {
                $count++;
            }
        }
        echo json_encode(['success' => true, 'message' => "Đã kích hoạt toàn bộ {$count} plugin thành công!"]);
        exit;
    }

    if ($action === 'deactivate_all_plugins') {
        $all_available = get_plugins();
        $deact = [];
        foreach (array_keys($all_available) as $plugin_file) {
            // keep local-dev-utilities active for preview & toolbar support if desired, or deactivate all
            $deact[] = $plugin_file;
        }
        deactivate_plugins($deact);
        echo json_encode(['success' => true, 'message' => "Đã tắt toàn bộ plugin thành công!"]);
        exit;
    }

    if ($action === 'activate_theme') {
        $theme_slug = sanitize_text_field($_POST['theme'] ?? '');
        switch_theme($theme_slug);
        echo json_encode(['success' => true, 'message' => 'Đã kích hoạt theme ' . esc_html($theme_slug) . ' thành công!']);
        exit;
    }

    if ($action === 'create_starter_theme') {
        $theme_dir = WP_CONTENT_DIR . '/themes/local-starter-theme';
        if (!file_exists($theme_dir)) {
            wp_mkdir_p($theme_dir);
            
            // style.css
            $style_css = "/*\nTheme Name: Local Starter Theme\nTheme URI: http://wordpress.local\nAuthor: Local Developer\nDescription: Theme mẫu khởi tạo cho môi trường phát triển Local.\nVersion: 1.0.0\nText Domain: local-starter\n*/\n\nbody { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; margin: 0; padding: 40px; background: #f8fafc; color: #1e293b; }\n.container { max-width: 900px; margin: 0 auto; background: white; padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }\nh1 { color: #0284c7; margin-bottom: 8px; }\np { line-height: 1.6; color: #64748b; }\n.btn { display: inline-block; padding: 10px 20px; background: #0284c7; color: white; border-radius: 8px; text-decoration: none; font-weight: 600; margin-top: 20px; }\n";
            file_put_contents($theme_dir . '/style.css', $style_css);

            // index.php
            $index_php = "<?php get_header(); ?>\n<div class=\"container\">\n  <h1><?php bloginfo('name'); ?></h1>\n  <p><?php bloginfo('description'); ?></p>\n  <hr style=\"border: none; border-top: 1px solid #e2e8f0; margin: 24px 0;\">\n  <div class=\"posts-list\">\n    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>\n      <article style=\"margin-bottom: 24px;\">\n        <h2><a href=\"<?php the_permalink(); ?>\" style=\"color: #0f172a; text-decoration: none;\"><?php the_title(); ?></a></h2>\n        <div style=\"font-size: 14px; color: #94a3b8; margin-bottom: 10px;\">Đăng ngày: <?php the_date(); ?></div>\n        <div><?php the_excerpt(); ?></div>\n      </article>\n    <?php endwhile; else: ?>\n      <p>Chưa có bài viết nào.</p>\n    <?php endif; ?>\n  </div>\n  <a href=\"/local/\" class=\"btn\">⬅ Quay lại Local Dev Hub</a>\n</div>\n<?php get_footer(); ?>";
            file_put_contents($theme_dir . '/index.php', $index_php);

            // header.php
            $header_php = "<!DOCTYPE html>\n<html <?php language_attributes(); ?>>\n<head>\n  <meta charset=\"<?php bloginfo('charset'); ?>\">\n  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n  <title><?php wp_title('|', true, 'right'); ?></title>\n  <?php wp_head(); ?>\n</head>\n<body <?php body_class(); ?>>\n";
            file_put_contents($theme_dir . '/header.php', $header_php);

            // footer.php
            $footer_php = "<?php wp_footer(); ?>\n</body>\n</html>";
            file_put_contents($theme_dir . '/footer.php', $footer_php);

            // functions.php
            $functions_php = "<?php\nfunction local_starter_setup() {\n    add_theme_support('title-tag');\n    add_theme_support('post-thumbnails');\n    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));\n}\nadd_action('after_setup_theme', 'local_starter_setup');\n\nfunction local_starter_scripts() {\n    wp_enqueue_style('local-starter-style', get_stylesheet_uri());\n}\nadd_action('wp_enqueue_scripts', 'local_starter_scripts');\n";
            file_put_contents($theme_dir . '/functions.php', $functions_php);

            // Activate new theme
            switch_theme('local-starter-theme');

            echo json_encode(['success' => true, 'message' => 'Đã tạo và kích hoạt theme mẫu "Local Starter Theme" thành công!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Thư mục theme local-starter-theme đã tồn tại.']);
        }
        exit;
    }

    if ($action === 'flush_cache') {
        global $wpdb;
        // Delete all transients
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE ('_transient_%') OR option_name LIKE ('_site_transient_%')");
        wp_cache_flush();
        echo json_encode(['success' => true, 'message' => 'Đã dọn sạch Transients & Flush Cache thành công!']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ']);
    exit;
}

// Fetch all plugins
$all_plugins = get_plugins();
$active_plugins = get_option('active_plugins', array());
$active_plugin_count = 0;
foreach ($all_plugins as $plugin_file => $plugin_data) {
    if (in_array($plugin_file, $active_plugins) || is_plugin_active_for_network($plugin_file)) {
        $active_plugin_count++;
    }
}

// Fetch all themes
$all_themes = wp_get_themes();
$current_theme = wp_get_theme();
$active_theme_slug = get_stylesheet();

// Debug log content
$debug_log_path = WP_CONTENT_DIR . '/debug.log';
$debug_log_content = '';
if (file_exists($debug_log_path)) {
    $debug_log_content = file_get_contents($debug_log_path);
    // Limit to last 50KB if too large
    if (strlen($debug_log_content) > 50000) {
        $debug_log_content = "... [Nội dung log trước đó đã được rút gọn] ...\n\n" . substr($debug_log_content, -50000);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Local Dev Hub - <?php bloginfo('name'); ?></title>
  <link rel="stylesheet" href="assets/app.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>⚡</text></svg>">
</head>
<body>

  <div class="app-container">
    
    <!-- Top Header -->
    <header class="top-header">
      <div class="brand-section">
        <div class="logo-badge">⚡</div>
        <div class="brand-info">
          <h1>WordPress Local Hub</h1>
          <div class="brand-meta">
            <span class="badge-tag local">🟢 Local Environment</span>
            <span class="badge-tag version">WP v<?php echo esc_html($GLOBALS['wp_version']); ?></span>
            <span>📍 <?php echo esc_html(home_url()); ?></span>
          </div>
        </div>
      </div>
      <div class="header-actions">
        <a href="index.php?autologin=1" class="btn btn-primary" title="Đăng nhập tự động tài khoản admin (admin | 1)">
          <span>🔑</span> Vào WP-Admin (1-Click)
        </a>
        <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" class="btn btn-secondary">
          <span>🌐</span> Xem Website
        </a>
      </div>
    </header>

    <!-- Quick Access Navigation Bar -->
    <section class="quick-access-bar">
      <a href="index.php?autologin=1" class="quick-card">
        <div class="quick-card-icon icon-admin">⚡</div>
        <div>
          <div class="quick-card-title">WP-Admin (Auto Login)</div>
          <div class="quick-card-desc">User: <b>admin</b> | Pass: <b>1</b></div>
        </div>
      </a>

      <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank" class="quick-card">
        <div class="quick-card-icon icon-site">🌐</div>
        <div>
          <div class="quick-card-title">Trang người dùng</div>
          <div class="quick-card-desc">Xem giao diện Frontend</div>
        </div>
      </a>

      <a href="index.php?autologin=1&redirect=<?php echo urlencode(admin_url('plugins.php')); ?>" class="quick-card">
        <div class="quick-card-icon icon-plugins">🔌</div>
        <div>
          <div class="quick-card-title">Kho Plugin Admin</div>
          <div class="quick-card-desc"><?php echo count($all_plugins); ?> plugin hiện có</div>
        </div>
      </a>

      <a href="index.php?autologin=1&redirect=<?php echo urlencode(admin_url('themes.php')); ?>" class="quick-card">
        <div class="quick-card-icon icon-themes">🎨</div>
        <div>
          <div class="quick-card-title">Kho Theme Admin</div>
          <div class="quick-card-desc"><?php echo count($all_themes); ?> theme hiện có</div>
        </div>
      </a>

      <a href="http://127.0.0.1/phpmyadmin" target="_blank" class="quick-card">
        <div class="quick-card-icon icon-db">🗄️</div>
        <div>
          <div class="quick-card-title">Database / phpMyAdmin</div>
          <div class="quick-card-desc">DB: <b><?php echo DB_NAME; ?></b></div>
        </div>
      </a>
    </section>

    <!-- Navigation Tabs -->
    <nav class="tabs-nav">
      <button class="tab-btn active" data-tab="plugins">
        <span>🔌</span> Kho Plugin 
        <span class="tab-count"><?php echo $active_plugin_count . '/' . count($all_plugins); ?></span>
      </button>
      <button class="tab-btn" data-tab="themes">
        <span>🎨</span> Kho Theme 
        <span class="tab-count"><?php echo count($all_themes); ?></span>
      </button>
      <button class="tab-btn" data-tab="ui-libs">
        <span>⚡</span> UI Libraries 
        <span class="status-pill active" style="font-size: 10px; padding: 2px 6px;">5 Sẵn Sàng</span>
      </button>
      <button class="tab-btn" data-tab="tools">
        <span>⚙️</span> Thông số & Công cụ Dev
      </button>
      <button class="tab-btn" data-tab="logs">
        <span>📝</span> Debug Log
      </button>
    </nav>

    <!-- Tab 1: Plugins Manager & Bulk Operations -->
    <section id="tab-plugins" class="tab-panel active">
      <div class="section-toolbar">
        <div>
          <h2 style="font-size: 18px; font-weight: 700;">Quản lý & Thao tác Plugin Hàng Loạt</h2>
          <p style="font-size: 13px; color: var(--text-secondary);">Bật, tắt hoặc chuyển đổi hàng loạt plugin tức thì chỉ với 1 cú click.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <div class="theme-filter-pills">
            <button class="filter-pill active" onclick="filterPlugins('all', this)">Tất cả (<?php echo count($all_plugins); ?>)</button>
            <button class="filter-pill" onclick="filterPlugins('active', this)">Đang bật (<?php echo $active_plugin_count; ?>)</button>
            <button class="filter-pill" onclick="filterPlugins('inactive', this)">Đang tắt (<?php echo max(0, count($all_plugins) - $active_plugin_count); ?>)</button>
          </div>
          <input type="text" id="plugin-search" class="search-input" placeholder="🔍 Tìm kiếm plugin...">
        </div>
      </div>

      <!-- Bulk Actions Bar -->
      <div class="bulk-action-bar">
        <div class="bulk-left">
          <label class="custom-checkbox-label">
            <input type="checkbox" id="select-all-plugins" onchange="toggleSelectAllPlugins(this.checked)">
            <span class="custom-checkbox-ui"></span>
            <span style="font-weight: 600;">Chọn tất cả</span>
          </label>
          <span class="bulk-selected-badge" id="bulk-selected-badge">Đã chọn: <b id="plugin-selected-count">0</b></span>
        </div>

        <div class="bulk-right">
          <button class="btn btn-sm btn-success" id="btn-bulk-activate" onclick="bulkTogglePlugins(true, this)" disabled>
            ⚡ Bật các mục đã chọn
          </button>
          <button class="btn btn-sm btn-danger" id="btn-bulk-deactivate" onclick="bulkTogglePlugins(false, this)" disabled>
            🛑 Tắt các mục đã chọn
          </button>
          <div class="bulk-divider"></div>
          <button class="btn btn-sm btn-secondary" onclick="toggleAllGlobalPlugins(true, this)" title="Kích hoạt toàn bộ plugin trong kho">
            🚀 Bật TOÀN BỘ
          </button>
          <button class="btn btn-sm btn-secondary" onclick="toggleAllGlobalPlugins(false, this)" title="Tắt toàn bộ plugin trong kho">
            💤 Tắt TOÀN BỘ
          </button>
        </div>
      </div>

      <div id="plugins-list" class="items-grid">
        <?php if (empty($all_plugins)): ?>
          <div class="empty-state">
            <div class="empty-icon">🔌</div>
            <div class="empty-title">Chưa có plugin nào</div>
            <div class="empty-desc">Thư mục <code>wp-content/plugins/</code> hiện đang trống.</div>
          </div>
        <?php else: ?>
          <?php foreach ($all_plugins as $plugin_file => $plugin_data): 
            $is_active = is_plugin_active($plugin_file);
          ?>
            <div class="plugin-card <?php echo $is_active ? 'active-item' : ''; ?>" 
                 data-file="<?php echo esc_attr($plugin_file); ?>"
                 data-status="<?php echo $is_active ? 'active' : 'inactive'; ?>"
                 data-name="<?php echo esc_attr(strtolower($plugin_data['Name'])); ?>">
              <div>
                <div class="item-top">
                  <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <label class="card-check-label" onclick="event.stopPropagation()">
                      <input type="checkbox" class="plugin-item-checkbox" value="<?php echo esc_attr($plugin_file); ?>" onchange="updatePluginSelectedCount()">
                      <span class="custom-checkbox-ui"></span>
                    </label>
                    <div>
                      <div class="item-title"><?php echo esc_html($plugin_data['Name']); ?></div>
                      <div class="item-meta">v<?php echo esc_html($plugin_data['Version']); ?> | Tác giả: <?php echo strip_tags($plugin_data['Author']); ?></div>
                    </div>
                  </div>
                  <span class="status-badge <?php echo $is_active ? 'active' : 'inactive'; ?>">
                    <?php echo $is_active ? '🟢 Đang bật' : '⚪ Đang tắt'; ?>
                  </span>
                </div>
                <div class="item-description">
                  <?php echo wp_strip_all_tags($plugin_data['Description'] ?: 'Không có mô tả chi tiết.'); ?>
                </div>
              </div>
              <div class="item-footer">
                <span style="font-family: var(--font-mono); font-size: 11px;"><?php echo esc_html($plugin_file); ?></span>
                <?php if ($is_active): ?>
                  <button class="btn btn-sm btn-danger" onclick="togglePlugin('<?php echo esc_js($plugin_file); ?>', false, this)">
                    🛑 Tắt
                  </button>
                <?php else: ?>
                  <button class="btn btn-sm btn-success" onclick="togglePlugin('<?php echo esc_js($plugin_file); ?>', true, this)">
                    ⚡ Kích hoạt
                  </button>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <!-- Tab 2: Themes Manager & Live Preview Hub -->
    <section id="tab-themes" class="tab-panel">
      <div class="section-toolbar">
        <div>
          <h2 style="font-size: 18px; font-weight: 700;">Kho Theme & Live Preview Studio</h2>
          <p style="font-size: 13px; color: var(--text-secondary);">Xem trước trực tiếp mọi giao diện (Live Preview) trên Desktop / Tablet / Mobile và chuyển đổi không cần vào wp-admin.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
          <div class="theme-filter-pills">
            <button class="filter-pill active" onclick="filterThemes('all', this)">Tất cả (<?php echo count($all_themes); ?>)</button>
            <button class="filter-pill" onclick="filterThemes('active', this)">Đang kích hoạt (1)</button>
            <button class="filter-pill" onclick="filterThemes('inactive', this)">Chưa kích hoạt (<?php echo max(0, count($all_themes) - 1); ?>)</button>
          </div>
          <button class="btn btn-secondary btn-sm" onclick="createStarterTheme(this)">
            ✨ Tạo Starter Theme
          </button>
          <input type="text" id="theme-search" class="search-input" placeholder="🔍 Tìm kiếm theme...">
        </div>
      </div>

      <div id="themes-list" class="items-grid">
        <?php if (empty($all_themes)): ?>
          <div class="empty-state">
            <div class="empty-icon">🎨</div>
            <div class="empty-title">Chưa có theme nào trong thư mục <code>wp-content/themes</code></div>
            <div class="empty-desc">Bạn có thể tạo nhanh một Theme mẫu (Starter Theme) để bắt đầu code ngay.</div>
            <button class="btn btn-primary" onclick="createStarterTheme(this)">✨ Tạo Starter Theme ngay</button>
          </div>
        <?php else: ?>
          <?php 
          $theme_colors = [
            'linear-gradient(135deg, #0ea5e9, #3b82f6)',
            'linear-gradient(135deg, #8b5cf6, #ec4899)',
            'linear-gradient(135deg, #10b981, #06b6d4)',
            'linear-gradient(135deg, #f59e0b, #ef4444)',
            'linear-gradient(135deg, #6366f1, #a855f7)',
            'linear-gradient(135deg, #14b8a6, #3b82f6)',
          ];
          $color_idx = 0;
          foreach ($all_themes as $theme_slug => $theme): 
            $is_current = ($theme_slug === $active_theme_slug);
            $screenshot = $theme->get_screenshot();
            $theme_name = $theme->get('Name') ?: $theme_slug;
            $theme_ver = $theme->get('Version') ?: '1.0.0';
            $theme_author = strip_tags($theme->get('Author') ?: 'Tác giả ẩn danh');
            $theme_desc = wp_strip_all_tags($theme->get('Description') ?: 'Giao diện tùy chỉnh WordPress.');
            $theme_dir = $theme->get_stylesheet_directory();
            $php_files = glob($theme_dir . '/*.php') ?: [];
            $php_count = count($php_files);
            $bg_gradient = $theme_colors[$color_idx % count($theme_colors)];
            $color_idx++;
          ?>
            <div class="theme-card <?php echo $is_current ? 'active-theme' : ''; ?>" 
                 data-slug="<?php echo esc_attr($theme_slug); ?>"
                 data-name="<?php echo esc_attr(strtolower($theme_name)); ?>"
                 data-status="<?php echo $is_current ? 'active' : 'inactive'; ?>">
              
              <div class="theme-preview">
                <?php if ($screenshot): ?>
                  <img src="<?php echo esc_url($screenshot); ?>" alt="<?php echo esc_attr($theme_name); ?>" loading="lazy">
                <?php else: ?>
                  <div class="theme-custom-cover" style="background: <?php echo $bg_gradient; ?>;">
                    <div class="cover-icon">🎨</div>
                    <div class="cover-title"><?php echo esc_html($theme_name); ?></div>
                    <div class="cover-slug"><?php echo esc_html($theme_slug); ?></div>
                  </div>
                <?php endif; ?>
                
                <div class="preview-overlay">
                  <button class="btn btn-primary btn-sm" onclick="openLivePreview('<?php echo esc_js($theme_slug); ?>', '<?php echo esc_js($theme_name); ?>')">
                    👁️ Xem trực tiếp (Live Preview)
                  </button>
                  <a href="<?php echo esc_url(home_url('/?preview_theme=' . urlencode($theme_slug))); ?>" target="_blank" class="btn btn-secondary btn-sm" title="Mở trong tab mới">
                    🔗 Mở tab mới
                  </a>
                </div>
              </div>

              <div class="theme-body">
                <div>
                  <div class="item-top">
                    <div>
                      <div class="item-title"><?php echo esc_html($theme_name); ?></div>
                      <div class="item-meta">v<?php echo esc_html($theme_ver); ?> | Tác giả: <?php echo esc_html($theme_author); ?></div>
                    </div>
                    <?php if ($is_current): ?>
                      <span class="status-badge active">⭐ Đang kích hoạt</span>
                    <?php else: ?>
                      <span class="status-badge inactive">⚪ Chưa kích hoạt</span>
                    <?php endif; ?>
                  </div>

                  <div class="item-description">
                    <?php echo esc_html(mb_strimwidth($theme_desc, 0, 110, '...')); ?>
                  </div>

                  <div class="theme-stats-bar">
                    <span class="stat-pill">📁 <code><?php echo esc_html($theme_slug); ?></code></span>
                    <span class="stat-pill">📄 <?php echo $php_count; ?> PHP templates</span>
                  </div>
                </div>

                <div class="item-footer theme-actions-row">
                  <button class="btn btn-sm btn-outline-cyan" onclick="openLivePreview('<?php echo esc_js($theme_slug); ?>', '<?php echo esc_js($theme_name); ?>')">
                    👁️ Preview
                  </button>

                  <?php if ($is_current): ?>
                    <button class="btn btn-sm btn-secondary" disabled style="opacity: 0.7; cursor: default;">
                      ✓ Đang kích hoạt
                    </button>
                  <?php else: ?>
                    <button class="btn btn-sm btn-primary" onclick="activateTheme('<?php echo esc_js($theme_slug); ?>', this)">
                      ⚡ Kích hoạt theme
                    </button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>

    <!-- Interactive Live Preview Modal -->
    <div id="live-preview-modal" class="preview-modal-root">
      <div class="preview-modal-backdrop" onclick="closeLivePreview()"></div>
      <div class="preview-modal-window">
        <!-- Top Toolbar -->
        <div class="preview-toolbar">
          <div class="preview-left">
            <span class="preview-logo">🎨</span>
            <div>
              <div class="preview-title" id="preview-modal-title">Theme Live Preview</div>
              <div class="preview-slug" id="preview-modal-slug">previewing: ...</div>
            </div>
          </div>

          <!-- Viewport Devices Switcher -->
          <div class="viewport-switcher">
            <button class="vp-btn active" data-vp="100%" onclick="setViewport('100%', this)" title="Desktop (Toàn màn hình)">
              🖥️ Desktop
            </button>
            <button class="vp-btn" data-vp="1024px" onclick="setViewport('1024px', this)" title="Laptop (1024px)">
              💻 Laptop
            </button>
            <button class="vp-btn" data-vp="768px" onclick="setViewport('768px', this)" title="Tablet (768px)">
              📱 Tablet
            </button>
            <button class="vp-btn" data-vp="375px" onclick="setViewport('375px', this)" title="Mobile (375px)">
              📲 Mobile
            </button>
          </div>

          <!-- Quick Theme Select & Actions -->
          <div class="preview-right">
            <select id="modal-theme-select" class="preview-select" onchange="switchModalTheme(this.value)">
              <?php foreach ($all_themes as $slug => $theme): ?>
                <option value="<?php echo esc_attr($slug); ?>" <?php selected($slug, $active_theme_slug); ?>>
                  <?php echo esc_html($theme->get('Name')); ?> (<?php echo esc_html($slug); ?>)
                </option>
              <?php endforeach; ?>
            </select>

            <button id="modal-activate-btn" class="btn btn-sm btn-primary" onclick="activateFromModal()">
              ⚡ Kích hoạt theme này
            </button>

            <a id="modal-open-tab" href="#" target="_blank" class="btn btn-sm btn-secondary" title="Mở sang tab mới">
              🔗 Mở tab mới
            </a>

            <button class="modal-close-btn" onclick="closeLivePreview()" title="Đóng (ESC)">✕</button>
          </div>
        </div>

        <!-- Frame Container -->
        <div class="preview-frame-container">
          <div class="preview-frame-shell" id="preview-frame-shell">
            <iframe id="preview-iframe" src="about:blank" frameborder="0"></iframe>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab UI Libraries: Tailwind, DaisyUI, Motion, Three.js, Spline -->
    <section id="tab-ui-libs" class="tab-panel">
      <div class="section-toolbar">
        <div>
          <h2 style="font-size: 18px; font-weight: 700;">Thư Viện Giao Diện Toàn Cục (Global UI Runtime)</h2>
          <p style="font-size: 13px; color: var(--text-secondary);">Tất cả các thư viện này đã được nhúng tự động. Bất kỳ theme nào được push lên hoặc kích hoạt đều có thể sử dụng ngay lập tức!</p>
        </div>
        <span class="status-badge active" style="font-size: 13px; padding: 6px 14px;">
          🟢 Auto-Injected Trên Mọi Theme
        </span>
      </div>

      <div class="items-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        <!-- 1. Tailwind CSS -->
        <div class="plugin-card active-item">
          <div>
            <div class="item-top">
              <div>
                <div class="item-title" style="display: flex; align-items: center; gap: 8px;">
                  <span>🌊</span> Tailwind CSS v3/v4 JIT
                </div>
                <div class="item-meta">Full Utilities + Forms + Typography + Aspect Ratio</div>
              </div>
              <span class="status-badge active">Sẵn Sàng</span>
            </div>
            <div class="item-description">
              Bộ Utility Classes toàn diện. Không cần chạy <code>npm run build</code> cho từng theme, bạn có thể viết ngay các class:
              <pre style="background: #0f172a; padding: 8px 12px; border-radius: 8px; font-size: 11px; margin-top: 8px; color: #38bdf8;"><code>&lt;div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-8 bg-slate-900 text-white rounded-2xl shadow-2xl"&gt;...&lt;/div&gt;</code></pre>
            </div>
          </div>
        </div>

        <!-- 2. DaisyUI -->
        <div class="plugin-card active-item">
          <div>
            <div class="item-top">
              <div>
                <div class="item-title" style="display: flex; align-items: center; gap: 8px;">
                  <span>🌼</span> DaisyUI 4
                </div>
                <div class="item-meta">UI Components Library for Tailwind CSS</div>
              </div>
              <span class="status-badge active">Sẵn Sàng</span>
            </div>
            <div class="item-description">
              Hàng trăm component có sẵn: Button, Modal, Card, Navbar, Dropdown, Accordion, Timeline, Tabs, v.v.
              <pre style="background: #0f172a; padding: 8px 12px; border-radius: 8px; font-size: 11px; margin-top: 8px; color: #a78bfa;"><code>&lt;button class="btn btn-primary btn-wide"&gt;Click Me&lt;/button&gt;
&lt;div class="badge badge-accent"&gt;New Feature&lt;/div&gt;</code></pre>
            </div>
          </div>
        </div>

        <!-- 3. Framer Motion / Motion for Web -->
        <div class="plugin-card active-item">
          <div>
            <div class="item-top">
              <div>
                <div class="item-title" style="display: flex; align-items: center; gap: 8px;">
                  <span>✨</span> Motion (Framer Motion Web)
                </div>
                <div class="item-meta">window.Motion & window.motion Animation Engine</div>
              </div>
              <span class="status-badge active">Sẵn Sàng</span>
            </div>
            <div class="item-description">
              Hiệu ứng hoạt họa, cuộn trang (scroll), stagger, và cử chỉ kéo thả cực mượt:
              <pre style="background: #0f172a; padding: 8px 12px; border-radius: 8px; font-size: 11px; margin-top: 8px; color: #34d399;"><code>motion.animate('#my-element', 
  { opacity: [0, 1], y: [30, 0] }, 
  { duration: 0.8, easing: [0.16, 1, 0.3, 1] }
);</code></pre>
            </div>
          </div>
        </div>

        <!-- 4. Three.js -->
        <div class="plugin-card active-item">
          <div>
            <div class="item-top">
              <div>
                <div class="item-title" style="display: flex; align-items: center; gap: 8px;">
                  <span>🎲</span> Three.js 3D WebGL
                </div>
                <div class="item-meta">window.THREE | WebGL 3D Canvas Engine</div>
              </div>
              <span class="status-badge active">Sẵn Sàng</span>
            </div>
            <div class="item-description">
              Dựng hoạt cảnh 3D không gian, hạt tương tác (particles), hiệu ứng ánh sáng và mô hình 3D:
              <pre style="background: #0f172a; padding: 8px 12px; border-radius: 8px; font-size: 11px; margin-top: 8px; color: #f59e0b;"><code>const scene = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(75, w / h, 0.1, 1000);
const renderer = new THREE.WebGLRenderer({ alpha: true });</code></pre>
            </div>
          </div>
        </div>

        <!-- 5. Spline 3D Viewer -->
        <div class="plugin-card active-item">
          <div>
            <div class="item-top">
              <div>
                <div class="item-title" style="display: flex; align-items: center; gap: 8px;">
                  <span>🌀</span> Spline 3D Viewer
                </div>
                <div class="item-meta">&lt;spline-viewer&gt; Web Component</div>
              </div>
              <span class="status-badge active">Sẵn Sàng</span>
            </div>
            <div class="item-description">
              Nhúng trực tiếp mô hình Spline 3D tương tác với chuột & chuyển động vào bất kỳ file PHP hay HTML nào:
              <pre style="background: #0f172a; padding: 8px 12px; border-radius: 8px; font-size: 11px; margin-top: 8px; color: #ec4899;"><code>&lt;spline-viewer url="https://prod.spline.design/6Wq1Q7YGyM-iab9i/scene.splinecode"&gt;&lt;/spline-viewer&gt;</code></pre>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Tab 3: System Diagnostics & Tools -->
    <section id="tab-tools" class="tab-panel">
      <div class="section-toolbar">
        <div>
          <h2 style="font-size: 18px; font-weight: 700;">Thông số môi trường & Công cụ Dev</h2>
          <p style="font-size: 13px; color: var(--text-secondary);">Xem chi tiết cấu hình máy chủ cục bộ ServBay & WordPress.</p>
        </div>
        <button class="btn btn-secondary" onclick="flushCache(this)">
          🧹 Xóa sạch Cache & Transients
        </button>
      </div>

      <div class="sys-info-grid">
        <div class="sys-card">
          <span class="sys-label">Phiên bản PHP</span>
          <span class="sys-val" style="color: #38bdf8;"><?php echo PHP_VERSION; ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Phiên bản WordPress</span>
          <span class="sys-val" style="color: #60a5fa;"><?php echo $GLOBALS['wp_version']; ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Cơ sở dữ liệu (MySQL / MariaDB)</span>
          <span class="sys-val"><?php global $wpdb; echo esc_html($wpdb->db_version()); ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Tên Database</span>
          <span class="sys-val"><?php echo DB_NAME; ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Tài khoản Database</span>
          <span class="sys-val"><?php echo DB_USER; ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Tiền tố bảng (Table Prefix)</span>
          <span class="sys-val"><?php echo esc_html($wpdb->prefix); ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Giới hạn bộ nhớ (PHP Memory Limit)</span>
          <span class="sys-val"><?php echo ini_get('memory_limit'); ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Max Execution Time</span>
          <span class="sys-val"><?php echo ini_get('max_execution_time'); ?>s</span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Giới hạn tải lên (Upload Max Filesize)</span>
          <span class="sys-val"><?php echo ini_get('upload_max_filesize'); ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Debug Mode (WP_DEBUG)</span>
          <span class="sys-val" style="color: <?php echo WP_DEBUG ? '#34d399' : '#f43f5e'; ?>;">
            <?php echo WP_DEBUG ? 'BẬT (Enabled)' : 'TẮT (Disabled)'; ?>
          </span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Đường dẫn gốc (ABSPATH)</span>
          <span class="sys-val" style="font-size: 12px;"><?php echo ABSPATH; ?></span>
        </div>
        <div class="sys-card">
          <span class="sys-label">Theme đang hoạt động</span>
          <span class="sys-val" style="color: #fbbf24;"><?php echo esc_html($active_theme_slug ?: 'Chưa chọn'); ?></span>
        </div>
      </div>
    </section>

    <!-- Tab 4: Debug Logs -->
    <section id="tab-logs" class="tab-panel">
      <div class="section-toolbar">
        <div>
          <h2 style="font-size: 18px; font-weight: 700;">WordPress Debug Log (`wp-content/debug.log`)</h2>
          <p style="font-size: 13px; color: var(--text-secondary);">Ghi nhận các lỗi, cảnh báo PHP trong quá trình lập trình.</p>
        </div>
        <button class="btn btn-secondary btn-sm" onclick="window.location.reload()">
          🔄 Làm mới Log
        </button>
      </div>

      <div class="terminal-box">
        <?php if (!empty($debug_log_content)): ?>
          <?php echo esc_html($debug_log_content); ?>
        <?php else: ?>
          <span style="color: #34d399;">✨ Tuyệt vời! Hiện tại không có lỗi nào được ghi nhận trong <code>wp-content/debug.log</code>.</span>
        <?php endif; ?>
      </div>
    </section>

  </div>

  <script src="assets/app.js"></script>
</body>
</html>
