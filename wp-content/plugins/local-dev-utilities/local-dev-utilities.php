<?php
/**
 * Plugin Name: Local Dev Utilities & Theme Previewer
 * Plugin URI: http://wordpress.local
 * Description: Bộ công cụ hỗ trợ debug, chuyển đổi theme tức thì, xem trước (Live Preview) mọi theme không cần vào Admin.
 * Version: 1.2.0
 * Author: Antigravity Local Dev
 * Author URI: http://wordpress.local
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle Theme Preview & Switching without modifying database options
 */
class LocalDevThemePreviewer {
    private static $preview_theme = null;

    public static function init() {
        // Check for theme preview parameter via GET or Cookie
        if (isset($_GET['preview_theme'])) {
            $slug = sanitize_key($_GET['preview_theme']);
            if ($slug === 'reset') {
                setcookie('local_preview_theme', '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN);
                self::$preview_theme = null;
            } else {
                $theme = wp_get_theme($slug);
                if ($theme->exists()) {
                    self::$preview_theme = $slug;
                    setcookie('local_preview_theme', $slug, time() + 86400, COOKIEPATH, COOKIE_DOMAIN);
                }
            }
        } elseif (!empty($_COOKIE['local_preview_theme'])) {
            $slug = sanitize_key($_COOKIE['local_preview_theme']);
            $theme = wp_get_theme($slug);
            if ($theme->exists()) {
                self::$preview_theme = $slug;
            }
        }

        // Apply theme override filters if preview theme is active
        if (self::$preview_theme) {
            add_filter('template', [__CLASS__, 'filter_template']);
            add_filter('stylesheet', [__CLASS__, 'filter_stylesheet']);
        }

        // Handle AJAX quick theme activation
        add_action('wp_ajax_local_dev_quick_activate', [__CLASS__, 'ajax_quick_activate']);
        add_action('wp_ajax_nopriv_local_dev_quick_activate', [__CLASS__, 'ajax_quick_activate']);

        // Start output buffering on template redirect to inject bar before </body> regardless of wp_footer call
        add_action('template_redirect', [__CLASS__, 'start_buffer'], 1);

        // Fallback injection on wp_footer
        add_action('wp_footer', [__CLASS__, 'render_frontend_bar'], 9999);

        // Admin bar shortcut
        add_action('admin_bar_menu', [__CLASS__, 'admin_bar_links'], 100);
    }

    public static function start_buffer() {
        if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
            return;
        }
        ob_start([__CLASS__, 'inject_into_html']);
    }

    public static function inject_into_html($html) {
        // If not HTML response, return unmodified
        if (stripos($html, '</body>') === false) {
            return $html;
        }

        // If head assets are not present (theme didn't call wp_head)
        if (stripos($html, 'local-tailwind') === false && stripos($html, 'tailwind.js') === false) {
            $plugin_url = plugin_dir_url(__FILE__);
            $head_inject = "\n<!-- Antigravity Global UI Assets Fallback -->\n" .
                '<link rel="stylesheet" id="local-daisyui" href="' . esc_url($plugin_url . 'assets/libs/daisyui.css') . '">' . "\n" .
                '<script id="local-tailwind" src="' . esc_url($plugin_url . 'assets/libs/tailwind.js') . '"></script>' . "\n" .
                '<script id="local-motion" src="' . esc_url($plugin_url . 'assets/libs/motion.js') . '"></script>' . "\n" .
                '<script id="local-threejs" src="' . esc_url($plugin_url . 'assets/libs/three.min.js') . '"></script>' . "\n" .
                '<script id="local-spline" type="module" src="' . esc_url($plugin_url . 'assets/libs/spline-viewer.js') . '"></script>' . "\n";
            
            if (stripos($html, '</head>') !== false) {
                $html = str_ireplace('</head>', $head_inject . "</head>", $html);
            } elseif (stripos($html, '<body') !== false) {
                $html = preg_replace('/(<body[^>]*>)/i', "$1" . $head_inject, $html, 1);
            }
        }

        // If bar already injected
        if (strpos($html, 'id="local-dev-bar"') === false) {
            $bar_content = self::get_frontend_bar_html();
            $html = str_ireplace('</body>', $bar_content . "\n</body>", $html);
        }

        return $html;
    }

    public static function get_preview_theme() {
        return self::$preview_theme;
    }

    public static function filter_template($template) {
        $theme = wp_get_theme(self::$preview_theme);
        return $theme->get_template();
    }

    public static function filter_stylesheet($stylesheet) {
        $theme = wp_get_theme(self::$preview_theme);
        return $theme->get_stylesheet();
    }

    public static function ajax_quick_activate() {
        $theme_slug = sanitize_key($_POST['theme'] ?? '');
        $theme = wp_get_theme($theme_slug);
        if ($theme->exists()) {
            switch_theme($theme_slug);
            // Clear preview cookie so active theme is native
            setcookie('local_preview_theme', '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN);
            wp_send_json_success(['message' => "Đã kích hoạt theme {$theme->get('Name')} thành công!"]);
        } else {
            wp_send_json_error(['message' => 'Theme không tồn tại.']);
        }
    }

    public static function admin_bar_links($admin_bar) {
        if (!is_admin_bar_showing()) {
            return;
        }
        $admin_bar->add_node([
            'id'    => 'local_env_indicator',
            'title' => '<span style="background: #10b981; color: white; padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 11px;">🟢 LOCAL DEV HUB</span>',
            'href'  => home_url('/local/'),
            'meta'  => ['title' => 'Mở Dashboard Quản lý Theme & Dev Hub']
        ]);
    }

    public static function render_frontend_bar() {
        echo self::get_frontend_bar_html();
    }

    public static function get_frontend_bar_html() {
        // Do not render if in admin or excluded
        if (is_admin()) {
            return '';
        }

        $all_themes = wp_get_themes();
        $active_slug = get_stylesheet();
        $is_preview = !empty(self::$preview_theme) && self::$preview_theme !== $active_slug;
        $current_slug = self::$preview_theme ?: $active_slug;
        $current_theme = wp_get_theme($current_slug);

        global $template;
        $current_template_file = !empty($template) ? basename((string)$template) : 'index.php';
        $exec_time = timer_stop(0, 3);
        $mem_usage = round(memory_get_peak_usage() / 1024 / 1024, 1);
        $theme_options = '';
        foreach ($all_themes as $slug => $theme) {
            $selected = ($slug === $current_slug) ? 'selected' : '';
            $active_mark = ($slug === $active_slug) ? ' ⭐ [Active]' : '';
            $theme_options .= '<option value="' . esc_attr($slug) . '" ' . $selected . '>' . esc_html($theme->get('Name')) . ' (' . esc_html($slug) . ')' . $active_mark . '</option>';
        }

        $preview_badge = $is_preview ? '<span class="preview-badge">LIVE PREVIEW</span>' : '';
        $preview_class = $is_preview ? 'is-preview-mode' : '';
        $actions_btn = '';
        if ($is_preview) {
            $actions_btn = '<button type="button" class="bar-btn btn-activate" onclick="localDevActivateCurrentTheme(\'' . esc_js($current_slug) . '\')">⚡ Kích hoạt theme này</button>' .
                           '<button type="button" class="bar-btn btn-reset" onclick="localDevResetPreview()">🔄 Về theme gốc</button>';
        } else {
            $actions_btn = '<span class="active-indicator">✅ Đang hoạt động mặc định</span>';
        }

        $ajax_url = admin_url('admin-ajax.php');
        $home_url = home_url('/local/');
        $theme_name_esc = esc_html($current_theme->get('Name'));

        return <<<HTML
        <!-- Local Dev Theme Switcher & Dashboard Bar -->
        <div id="local-dev-bar" class="local-dev-bar-root {$preview_class}">
            <div class="local-bar-toggle" id="local-bar-toggle" title="Thu gọn / Mở rộng Dev Bar">
                <span class="bar-icon">🎨</span>
                <span class="bar-label">{$theme_name_esc}</span>
                {$preview_badge}
            </div>

            <div class="local-bar-content" id="local-bar-content">
                <div class="bar-header">
                    <div class="bar-title">
                        <span class="hub-logo">⚡</span>
                        <strong>Theme Dashboard & Switcher</strong>
                    </div>
                    <div class="bar-badges">
                        <span class="info-pill" title="Template file hiện tại">📄 {$current_template_file}</span>
                        <span class="info-pill" title="Thời gian nạp trang">⏱️ {$exec_time}s</span>
                        <span class="info-pill" title="Bộ nhớ tiêu thụ">💾 {$mem_usage}MB</span>
                    </div>
                </div>

                <div class="bar-actions">
                    <div class="switcher-wrapper">
                        <label for="local-theme-switcher" class="switcher-label">Chọn Theme Xem Nhanh:</label>
                        <select id="local-theme-switcher" class="theme-select" onchange="localDevSwitchTheme(this.value)">
                            {$theme_options}
                        </select>
                    </div>

                    <div class="btn-group">
                        {$actions_btn}
                        <a href="{$home_url}" class="bar-btn btn-hub" target="_blank">
                            🚀 Mở Hub Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .local-dev-bar-root {
                position: fixed;
                bottom: 16px;
                right: 16px;
                z-index: 999999;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                font-size: 13px;
                color: #f8fafc;
            }
            .local-dev-bar-root * { box-sizing: border-box; }
            .local-bar-toggle {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #0f172a;
                border: 1px solid rgba(56, 189, 248, 0.4);
                color: #f8fafc;
                padding: 8px 16px;
                border-radius: 50px;
                cursor: pointer;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
                transition: all 0.2s ease;
                user-select: none;
                margin-left: auto;
                float: right;
            }
            .local-bar-toggle:hover {
                transform: translateY(-2px);
                border-color: #38bdf8;
                box-shadow: 0 12px 30px rgba(56, 189, 248, 0.3);
            }
            .local-dev-bar-root.is-preview-mode .local-bar-toggle {
                border-color: #f59e0b;
                background: #1e1b4b;
            }
            .preview-badge {
                background: #f59e0b;
                color: #000;
                font-size: 10px;
                font-weight: 800;
                padding: 2px 6px;
                border-radius: 4px;
                letter-spacing: 0.5px;
            }
            .local-bar-content {
                display: none;
                clear: both;
                margin-top: 10px;
                background: rgba(15, 23, 42, 0.95);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.12);
                border-radius: 14px;
                padding: 16px 20px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
                min-width: 360px;
                max-width: 520px;
            }
            .local-dev-bar-root.is-open .local-bar-content {
                display: block;
                animation: localDevFadeUp 0.2s ease;
            }
            @keyframes localDevFadeUp {
                from { opacity: 0; transform: translateY(8px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .bar-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 12px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                padding-bottom: 10px;
                gap: 10px;
                flex-wrap: wrap;
            }
            .bar-title {
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                color: #38bdf8;
            }
            .bar-badges {
                display: flex;
                gap: 6px;
            }
            .info-pill {
                background: rgba(255, 255, 255, 0.06);
                padding: 3px 8px;
                border-radius: 6px;
                font-size: 11px;
                color: #94a3b8;
                font-family: monospace;
            }
            .bar-actions {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .switcher-wrapper {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }
            .switcher-label {
                font-size: 11px;
                color: #94a3b8;
                font-weight: 500;
            }
            .theme-select {
                background: #1e293b;
                color: #f8fafc;
                border: 1px solid rgba(255, 255, 255, 0.15);
                border-radius: 8px;
                padding: 8px 12px;
                font-size: 13px;
                width: 100%;
                outline: none;
                cursor: pointer;
            }
            .theme-select:focus {
                border-color: #38bdf8;
            }
            .btn-group {
                display: flex;
                align-items: center;
                gap: 8px;
                flex-wrap: wrap;
            }
            .bar-btn {
                padding: 6px 12px;
                border-radius: 6px;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                border: none;
                text-decoration: none;
                transition: all 0.15s ease;
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }
            .btn-activate {
                background: linear-gradient(135deg, #06b6d4, #3b82f6);
                color: #fff;
            }
            .btn-activate:hover { opacity: 0.9; transform: translateY(-1px); }
            .btn-reset {
                background: rgba(239, 68, 68, 0.2);
                color: #fca5a5;
                border: 1px solid rgba(239, 68, 68, 0.3);
            }
            .btn-reset:hover { background: rgba(239, 68, 68, 0.35); }
            .btn-hub {
                background: #334155;
                color: #f8fafc;
            }
            .btn-hub:hover { background: #475569; }
            .active-indicator {
                font-size: 12px;
                color: #34d399;
                font-weight: 600;
            }
        </style>

        <script>
            (function() {
                const root = document.getElementById('local-dev-bar');
                const toggleBtn = document.getElementById('local-bar-toggle');
                if (toggleBtn && root) {
                    toggleBtn.addEventListener('click', function(e) {
                        root.classList.toggle('is-open');
                    });
                }

                window.localDevSwitchTheme = function(slug) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('preview_theme', slug);
                    window.location.href = url.toString();
                };

                window.localDevResetPreview = function() {
                    const url = new URL(window.location.href);
                    url.searchParams.set('preview_theme', 'reset');
                    window.location.href = url.toString();
                };

                window.localDevActivateCurrentTheme = function(slug) {
                    const fd = new FormData();
                    fd.append('action', 'local_dev_quick_activate');
                    fd.append('theme', slug);

                    fetch('{$ajax_url}', {
                        method: 'POST',
                        body: fd
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.data.message);
                            const url = new URL(window.location.href);
                            url.searchParams.delete('preview_theme');
                            window.location.href = url.toString();
                        } else {
                            alert(data.data.message || 'Lỗi kích hoạt theme!');
                        }
                    })
                    .catch(err => alert('Lỗi kết nối: ' + err.message));
                };
            })();
        </script>
HTML;
    }
}

/**
 * Global UI Libraries Auto-Loader
 * Provides Tailwind CSS, DaisyUI, Motion (Framer Motion Web), Three.js, and Spline 3D Viewer
 * across ALL themes on local development automatically.
 */
class LocalDevUILibraryLoader {
    private static $plugin_url;
    private static $plugin_dir;

    public static function init() {
        self::$plugin_url = plugin_dir_url(__FILE__);
        self::$plugin_dir = plugin_dir_path(__FILE__);

        // Enqueue on standard WordPress hook
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_assets'], 5);

        // Header and Footer buffer fallbacks for themes without wp_head/wp_footer
        add_action('wp_head', [__CLASS__, 'render_head_scripts'], 1);
        add_action('wp_footer', [__CLASS__, 'render_footer_scripts'], 999);

        // AJAX toggle settings
        add_action('wp_ajax_local_dev_toggle_ui_lib', [__CLASS__, 'ajax_toggle_lib']);
    }

    public static function get_options() {
        $defaults = [
            'tailwind' => true,
            'daisyui'  => true,
            'motion'   => true,
            'threejs'  => true,
            'spline'   => true,
        ];
        $saved = get_option('local_dev_ui_libs', []);
        return wp_parse_args($saved, $defaults);
    }

    public static function enqueue_assets() {
        if (is_admin()) return;

        $opts = self::get_options();

        // 1. DaisyUI CSS
        if (!empty($opts['daisyui'])) {
            wp_enqueue_style('local-daisyui', self::$plugin_url . 'assets/libs/daisyui.css', [], '4.12.24');
        }

        // 2. Tailwind CSS (JIT Engine)
        if (!empty($opts['tailwind'])) {
            wp_enqueue_script('local-tailwind', self::$plugin_url . 'assets/libs/tailwind.js', [], '3.4.1', false);
        }

        // 3. Motion (Framer Motion for Web)
        if (!empty($opts['motion'])) {
            wp_enqueue_script('local-motion', self::$plugin_url . 'assets/libs/motion.js', [], '11.18.2', false);
        }

        // 4. Three.js
        if (!empty($opts['threejs'])) {
            wp_enqueue_script('local-threejs', self::$plugin_url . 'assets/libs/three.min.js', [], 'r128', false);
        }

        // 5. Spline Viewer (Module)
        if (!empty($opts['spline'])) {
            wp_enqueue_script('local-spline', self::$plugin_url . 'assets/libs/spline-viewer.js', [], '1.9.75', true);
        }
    }

    public static function render_head_scripts() {
        $opts = self::get_options();
        ?>
        <?php if (!empty($opts['tailwind'])): ?>
        <script>
            // Tailwind Configuration & DaisyUI Plugin Setup
            if (typeof tailwind !== 'undefined') {
                tailwind.config = {
                    darkMode: 'class',
                    theme: {
                        extend: {
                            colors: {
                                brand: {
                                    50: '#f0f9ff',
                                    100: '#e0f2fe',
                                    500: '#0ea5e9',
                                    600: '#0284c7',
                                    700: '#0369a1',
                                    900: '#0c4a6e',
                                },
                                dark: {
                                    bg: '#090d16',
                                    card: '#0f172a',
                                    border: '#1e293b'
                                }
                            },
                            fontFamily: {
                                sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
                                mono: ['JetBrains Mono', 'Fira Code', 'monospace']
                            },
                            animation: {
                                'fade-in': 'fadeIn 0.5s ease-out forwards',
                                'slide-up': 'slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                                'pulse-glow': 'pulseGlow 2s infinite',
                            },
                            keyframes: {
                                fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                                slideUp: { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                                pulseGlow: {
                                    '0%, 100%': { boxShadow: '0 0 15px rgba(14, 165, 233, 0.4)' },
                                    '50%': { boxShadow: '0 0 30px rgba(14, 165, 233, 0.8)' }
                                }
                            }
                        }
                    }
                };
            }
        </script>
        <?php endif; ?>
        <?php
    }

    public static function render_footer_scripts() {
        ?>
        <script>
            (function() {
                // Ensure Motion helper is available as window.Motion & window.motion
                if (typeof Motion !== 'undefined') {
                    window.motion = Motion;
                }
                
                // Helper helper for 3D and Animation status in console
                console.log('%c🚀 [Antigravity UI Runtime Active]', 'background: #0284c7; color: white; padding: 4px 8px; border-radius: 4px; font-weight: bold;', {
                    TailwindCSS: typeof tailwind !== 'undefined',
                    DaisyUI: true,
                    Motion: typeof Motion !== 'undefined',
                    ThreeJS: typeof THREE !== 'undefined',
                    SplineViewer: customElements.get('spline-viewer') !== undefined
                });
            })();
        </script>
        <?php
    }

    public static function ajax_toggle_lib() {
        $lib = sanitize_key($_POST['lib'] ?? '');
        $status = !empty($_POST['status']);
        
        $opts = self::get_options();
        if (isset($opts[$lib])) {
            $opts[$lib] = $status;
            update_option('local_dev_ui_libs', $opts);
            wp_send_json_success(['message' => "Đã cập nhật trạng thái thư viện {$lib}!"]);
        }
        wp_send_json_error(['message' => 'Thư viện không hợp lệ']);
    }
}

add_action('plugins_loaded', ['LocalDevThemePreviewer', 'init']);
add_action('plugins_loaded', ['LocalDevUILibraryLoader', 'init']);

