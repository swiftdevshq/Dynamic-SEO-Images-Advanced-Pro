<?php
/**
 * Plugin Name: Dynamic SEO Images Advanced Pro 5.2
 * Description: Smart dynamic images with advanced auto-sizing, intelligent spacing, professional typography + category targeting (invert mode) - SOLID COLORS
 * Version: 5.2
 */

// ============================================
// SETTINGS PAGE
// ============================================

add_action('admin_menu', 'dsi_menu');
function dsi_menu() {
    add_options_page('Dynamic Images', 'Dynamic Images', 'manage_options', 'dsi', 'dsi_settings_page');
}

function dsi_settings_page() {

    // Save settings
    if (isset($_POST['dsi_save']) && check_admin_referer('dsi_settings')) {

        update_option('dsi_enabled', isset($_POST['enabled']) ? '1' : '0');
        update_option('dsi_font', sanitize_text_field($_POST['font']));
        update_option('dsi_watermark', isset($_POST['watermark']) ? '1' : '0');
        update_option('dsi_quality', intval($_POST['quality']));
        update_option('dsi_add_inline', isset($_POST['add_inline']) ? '1' : '0');

        // Spacing controls
        update_option('dsi_padding_horizontal', intval($_POST['padding_horizontal']));
        update_option('dsi_padding_vertical', intval($_POST['padding_vertical']));
        update_option('dsi_line_spacing', floatval($_POST['line_spacing']));
        update_option('dsi_min_font_size', intval($_POST['min_font_size']));
        update_option('dsi_max_lines', intval($_POST['max_lines']));

        // Text color
        update_option('dsi_text_color', sanitize_hex_color($_POST['text_color']));

        // Background mode
        update_option('dsi_bg_mode', sanitize_text_field($_POST['bg_mode']));

        // Preset colors
        if (isset($_POST['preset_mode']) && $_POST['preset_mode'] === 'custom') {
            update_option('dsi_gradient_mode', 'custom');
            update_option('dsi_bg_1', sanitize_hex_color($_POST['bg_1']));
            update_option('dsi_bg_2', sanitize_hex_color($_POST['bg_2']));
            update_option('dsi_bg_3', sanitize_hex_color($_POST['bg_3']));
        } else {
            update_option('dsi_gradient_mode', sanitize_text_field($_POST['preset_mode']));
        }

        // Custom color override
        update_option('dsi_use_custom_colors', isset($_POST['use_custom_colors']) ? '1' : '0');
        if (isset($_POST['use_custom_colors']) && $_POST['use_custom_colors']) {
            update_option('dsi_custom_bg_1', sanitize_hex_color($_POST['custom_bg_1']));
            update_option('dsi_custom_bg_2', sanitize_hex_color($_POST['custom_bg_2']));
            update_option('dsi_custom_bg_3', sanitize_hex_color($_POST['custom_bg_3']));
        }

        // ✅ Category targeting + invert mode
        update_option('dsi_all_categories', isset($_POST['dsi_all_categories']) ? '1' : '0');
        update_option('dsi_category_invert', isset($_POST['dsi_category_invert']) ? '1' : '0');

        $cats = array();
        if (!empty($_POST['dsi_categories']) && is_array($_POST['dsi_categories'])) {
            $cats = array_map('intval', $_POST['dsi_categories']);
            $cats = array_values(array_filter($cats));
        }
        update_option('dsi_categories', $cats);

        // Increment cache buster
        $cache_buster = intval(get_option('dsi_cache_buster', 0)) + 1;
        update_option('dsi_cache_buster', $cache_buster);

        echo '<div class="notice notice-success"><p><strong>✓ Settings saved!</strong></p></div>';
    }

    // Get current settings
    $enabled = get_option('dsi_enabled', '0');
    $font = get_option('dsi_font', 'Poppins:700');
    $text_color = get_option('dsi_text_color', '#FFFFFF');
    $gradient_mode = get_option('dsi_gradient_mode', 'blue');
    $bg_mode = get_option('dsi_bg_mode', 'gradient');
    $use_custom_colors = get_option('dsi_use_custom_colors', '0');
    $custom_bg_1 = get_option('dsi_custom_bg_1', '#667eea');
    $custom_bg_2 = get_option('dsi_custom_bg_2', '#764ba2');
    $custom_bg_3 = get_option('dsi_custom_bg_3', '#f093fb');
    $watermark = get_option('dsi_watermark', '1');
    $quality = get_option('dsi_quality', 85);
    $add_inline = get_option('dsi_add_inline', '1');

    // Spacing settings
    $padding_h = get_option('dsi_padding_horizontal', 80);
    $padding_v = get_option('dsi_padding_vertical', 60);
    $line_spacing = get_option('dsi_line_spacing', 1.4);
    $min_font_size = get_option('dsi_min_font_size', 24);
    $max_lines = get_option('dsi_max_lines', 4);

    // ✅ Category settings
    $all_categories = get_option('dsi_all_categories', '1'); // default ON (backward compatible)
    $category_invert = get_option('dsi_category_invert', '0');
    $selected_categories = get_option('dsi_categories', array());
    if (!is_array($selected_categories)) $selected_categories = array();

    // Font stats
    $upload = wp_upload_dir();
    $font_dir = $upload['basedir'] . '/dsi-fonts';
    $font_size = 0;
    if (file_exists($font_dir)) {
        foreach (glob($font_dir . '/*.ttf') as $f) {
            $font_size += filesize($f);
        }
    }

    // Color presets (Solid Palettes)
    $presets = array(
        'blue'   => array('name' => '🔵 Blue Premium',   'colors' => array('#667eea', '#764ba2', '#f093fb')),
        'green'  => array('name' => '💚 Green Nature',    'colors' => array('#11998e', '#38ef7d', '#84fab0')),
        'sunset' => array('name' => '🌅 Sunset Warm',     'colors' => array('#fa709a', '#fee140', '#ffb347')),
        'ocean'  => array('name' => '🌊 Ocean Cool',      'colors' => array('#0093E9', '#80D0C7', '#00D4FF')),
        'forest' => array('name' => '🌲 Forest Dark',     'colors' => array('#134e5e', '#71b280', '#9ACD32')),
        'purple' => array('name' => '💜 Purple Royal',    'colors' => array('#667eea', '#764ba2', '#f093fb')),
        'dark'   => array('name' => '⬛ Dark Modern',     'colors' => array('#1a1a2e', '#16213e', '#0f3460')),
        'coral'  => array('name' => '🪸 Coral Fresh',     'colors' => array('#ff6e7f', '#ffa34d', '#ffb700')),
    );

    ?>
    <div class="wrap" style="max-width: 1100px;">
        <h1>🎨 Dynamic SEO Images Pro v5.2 (Solid Colors)</h1>

        <!-- Status Card -->
        <div style="background: #667eea; color: white; padding: 20px; border-radius: 8px; margin: 20px 0; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h2 style="color: white; margin-top: 0; margin-bottom: 15px;">📊 System Status</h2>
            <table style="width: 100%; color: white; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0;"><strong>Status:</strong></td>
                    <td style="padding: 8px 0;"><?php echo $enabled === '1' ? '✅ ENABLED' : '⚪ DISABLED (Manual Control)'; ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Storage Used:</strong></td>
                    <td style="padding: 8px 0;"><?php echo round($font_size/1024, 1); ?> KB (fonts only)</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Image Files:</strong></td>
                    <td style="padding: 8px 0;">0 (all dynamic)</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Browser Cache:</strong></td>
                    <td style="padding: 8px 0;">1 year (Immutable)</td>
                </tr>
            </table>
        </div>

        <!-- Help Section -->
        <div style="background: #f0f6ff; border-left: 4px solid #0073aa; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <h3 style="margin-top: 0;">📌 Smart Features v5.2</h3>
            <p>✨ <strong>Solid Color Backgrounds:</strong> Clean, modern look using solid color palettes.</p>
            <p>📏 <strong>Smart spacing:</strong> Control horizontal/vertical padding and line spacing</p>
            <p>🎯 <strong>Maximum lines:</strong> Control text overflow with configurable line limits</p>
            <p style="color: #666; font-size: 12px; margin: 0;">💡 Tip: The plugin rotates through 3 colors in the palette based on Post ID for variety.</p>
        </div>

        <form method="post" action="">
            <?php wp_nonce_field('dsi_settings'); ?>

            <!-- General Settings -->
            <table class="form-table">
                <tr>
                    <th colspan="2"><h2>⚙️ General Settings</h2></th>
                </tr>
                <tr>
                    <th>Enable Generation</th>
                    <td>
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="enabled" value="1" <?php checked($enabled, '1'); ?> style="width: 20px; height: 20px; cursor: pointer;">
                            <span>Start generating images for allowed posts</span>
                        </label>
                        <p class="description">⚠️ <strong>Manual Control:</strong> By default OFF. Enable only when settings are finalized.</p>
                    </td>
                </tr>
                <tr>
                    <th>Auto-Insert Inline</th>
                    <td>
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="add_inline" value="1" <?php checked($add_inline, '1'); ?> style="width: 20px; height: 20px; cursor: pointer;">
                            <span>Automatically insert images in post content</span>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th>Show Watermark</th>
                    <td>
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="watermark" value="1" <?php checked($watermark, '1'); ?> style="width: 20px; height: 20px; cursor: pointer;">
                            <span>Display site name on images</span>
                        </label>
                    </td>
                </tr>
            </table>

            <!-- ✅ Category Targeting (Normal + Invert Mode) -->
            <?php
            $cats_list = get_categories(array('hide_empty' => false));
            ?>
            <table class="form-table">
                <tr>
                    <th colspan="2"><h2>🏷️ Category Targeting</h2></th>
                </tr>
                <tr>
                    <th>Enable for ALL Categories</th>
                    <td>
                        <label style="display:flex;align-items:center;gap:10px;">
                            <input type="checkbox"
                                   name="dsi_all_categories"
                                   value="1"
                                   <?php checked($all_categories, '1'); ?>
                                   style="width:20px;height:20px;cursor:pointer;"
                                   onchange="dsiToggleCatOptions(this.checked)">
                            <span>Run Dynamic Images for every category</span>
                        </label>
                        <p class="description">If ON, category selection is ignored (works for all posts).</p>
                    </td>
                </tr>

                <tr id="dsi_cat_mode_row" style="display: <?php echo ($all_categories === '1') ? 'none' : 'table-row'; ?>;">
                    <th>Mode</th>
                    <td>
                        <label style="display:flex;align-items:center;gap:10px; margin-bottom:10px;">
                            <input type="checkbox"
                                   name="dsi_category_invert"
                                   value="1"
                                   <?php checked($category_invert, '1'); ?>
                                   style="width:20px;height:20px;cursor:pointer;"
                                   onchange="dsiUpdateCatModeHelp(this.checked)">
                            <span><strong>Invert mode:</strong> Disable selected categories</span>
                        </label>
                        <p class="description" id="dsi_cat_mode_help">
                            <?php echo ($category_invert === '1')
                                ? 'Invert mode ON: plugin works for all categories EXCEPT those selected below.'
                                : 'Invert mode OFF: plugin works ONLY for categories selected below.'; ?>
                        </p>
                    </td>
                </tr>

                <tr id="dsi_cat_list_row" style="display: <?php echo ($all_categories === '1') ? 'none' : 'table-row'; ?>;">
                    <th><?php echo ($category_invert === '1') ? 'Disabled Categories' : 'Enabled Categories'; ?></th>
                    <td>
                        <div style="margin-bottom:10px; display:flex; gap:10px; flex-wrap:wrap;">
                            <button type="button" class="button" onclick="dsiSelectAllCats(true)">✅ Select All</button>
                            <button type="button" class="button" onclick="dsiSelectAllCats(false)">❌ Deselect All</button>
                            <span style="color:#666; font-size:12px;">Bulk select/deselect.</span>
                        </div>

                        <div style="max-height:240px; overflow:auto; border:1px solid #ddd; padding:10px; border-radius:6px; background:#fff;">
                            <?php if ($cats_list): ?>
                                <?php foreach ($cats_list as $c): ?>
                                    <label style="display:flex;align-items:center;gap:10px; padding:6px 0; border-bottom:1px dashed #eee;">
                                        <input class="dsi-cat-checkbox"
                                               type="checkbox"
                                               name="dsi_categories[]"
                                               value="<?php echo (int) $c->term_id; ?>"
                                               <?php checked(in_array((int)$c->term_id, $selected_categories, true)); ?>
                                               style="width:18px;height:18px;cursor:pointer;">
                                        <span><?php echo esc_html($c->name); ?></span>
                                        <span style="color:#999; font-size:12px;">(ID: <?php echo (int) $c->term_id; ?>)</span>
                                    </label>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No categories found.</p>
                            <?php endif; ?>
                        </div>

                        <p class="description">
                            <?php echo ($category_invert === '1')
                                ? 'Selected categories will be DISABLED (plugin will not run on posts in these categories).'
                                : 'Selected categories will be ENABLED (plugin will run only on posts in these categories).'; ?>
                        </p>
                    </td>
                </tr>
            </table>

            <!-- Typography & Spacing Settings -->
            <table class="form-table">
                <tr>
                    <th colspan="2"><h2>📏 Typography & Spacing Controls</h2></th>
                </tr>
                <tr>
                    <th>Font Family</th>
                    <td>
                        <select name="font" style="width: 300px; padding: 8px;">
                            <option value="Poppins:700" <?php selected($font, 'Poppins:700'); ?>>Poppins Bold (Modern)</option>
                            <option value="Inter:700" <?php selected($font, 'Inter:700'); ?>>Inter Bold (Clean)</option>
                            <option value="Montserrat:700" <?php selected($font, 'Montserrat:700'); ?>>Montserrat Bold (Bold)</option>
                            <option value="Roboto:700" <?php selected($font, 'Roboto:700'); ?>>Roboto Bold (Professional)</option>
                            <option value="Oswald:700" <?php selected($font, 'Oswald:700'); ?>>Oswald Bold (Strong)</option>
                            <option value="Playfair Display:700" <?php selected($font, 'Playfair Display:700'); ?>>Playfair Display (Elegant)</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Horizontal Padding</th>
                    <td>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <input type="range" name="padding_horizontal" value="<?php echo esc_attr($padding_h); ?>" min="40" max="200"
                                   style="width: 300px; cursor: pointer;"
                                   oninput="document.getElementById('padding_h_value').textContent = this.value + 'px'">
                            <span id="padding_h_value" style="min-width: 60px; font-weight: bold;"><?php echo esc_html($padding_h); ?>px</span>
                        </div>
                        <p class="description">Space on left and right sides (40-200px). Higher = more whitespace around text.</p>
                    </td>
                </tr>
                <tr>
                    <th>Vertical Padding</th>
                    <td>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <input type="range" name="padding_vertical" value="<?php echo esc_attr($padding_v); ?>" min="40" max="150"
                                   style="width: 300px; cursor: pointer;"
                                   oninput="document.getElementById('padding_v_value').textContent = this.value + 'px'">
                            <span id="padding_v_value" style="min-width: 60px; font-weight: bold;"><?php echo esc_html($padding_v); ?>px</span>
                        </div>
                        <p class="description">Space on top and bottom (40-150px). Higher = more breathing room.</p>
                    </td>
                </tr>
                <tr>
                    <th>Line Spacing</th>
                    <td>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <input type="range" name="line_spacing" value="<?php echo esc_attr($line_spacing); ?>" min="1.0" max="2.0" step="0.1"
                                   style="width: 300px; cursor: pointer;"
                                   oninput="document.getElementById('line_spacing_value').textContent = this.value + 'x'">
                            <span id="line_spacing_value" style="min-width: 60px; font-weight: bold;"><?php echo esc_html($line_spacing); ?>x</span>
                        </div>
                        <p class="description">Space between lines (1.0-2.0x). Recommended: 1.4-1.6 for readability.</p>
                    </td>
                </tr>
                <tr>
                    <th>Minimum Font Size</th>
                    <td>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <input type="range" name="min_font_size" value="<?php echo esc_attr($min_font_size); ?>" min="16" max="40"
                                   style="width: 300px; cursor: pointer;"
                                   oninput="document.getElementById('min_font_value').textContent = this.value + 'px'">
                            <span id="min_font_value" style="min-width: 60px; font-weight: bold;"><?php echo esc_html($min_font_size); ?>px</span>
                        </div>
                        <p class="description">Smallest allowed font size for long titles. Prevents text from becoming too small.</p>
                    </td>
                </tr>
                <tr>
                    <th>Maximum Lines</th>
                    <td>
                        <select name="max_lines" style="width: 150px; padding: 8px;">
                            <option value="2" <?php selected($max_lines, 2); ?>>2 lines</option>
                            <option value="3" <?php selected($max_lines, 3); ?>>3 lines</option>
                            <option value="4" <?php selected($max_lines, 4); ?>>4 lines</option>
                            <option value="5" <?php selected($max_lines, 5); ?>>5 lines</option>
                            <option value="6" <?php selected($max_lines, 6); ?>>6 lines</option>
                        </select>
                        <p class="description">Maximum number of lines before text is truncated with "..."</p>
                    </td>
                </tr>
                <tr>
                    <th>Text Color</th>
                    <td>
                        <input type="color" name="text_color" value="<?php echo esc_attr($text_color); ?>" style="width: 100px; height: 40px; cursor: pointer;">
                        <span class="description" style="margin-left: 10px;">White for dark backgrounds, dark for light</span>
                    </td>
                </tr>
            </table>

            <!-- Background Settings -->
            <table class="form-table">
                <tr>
                    <th colspan="2"><h2>🖼️ Background Settings</h2></th>
                </tr>
                <tr>
                    <th>Background Mode</th>
                    <td>
                        <label style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                            <input type="radio" name="bg_mode" value="gradient" <?php checked($bg_mode, 'gradient'); ?> style="width: 18px; height: 18px; cursor: pointer;">
                            <span>Use Solid Color Background</span>
                        </label>
                        <p class="description" style="margin-top: 8px;">Clean solid colors selected from the palettes below.</p>
                    </td>
                </tr>
            </table>

            <!-- Color Settings -->
            <table class="form-table">
                <tr>
                    <th colspan="2"><h2>🌈 Color Settings</h2></th>
                </tr>
                <tr>
                    <th>Use Custom Colors?</th>
                    <td>
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="use_custom_colors" value="1" <?php checked($use_custom_colors, '1'); ?>
                                   style="width: 20px; height: 20px; cursor: pointer;"
                                   onchange="toggleColorSections(this.checked)">
                            <span>Override preset with custom colors</span>
                        </label>
                        <p class="description">Enable this to use your own custom color scheme</p>
                    </td>
                </tr>
            </table>

            <!-- Custom Colors -->
            <div id="custom_colors_section" style="display: <?php echo ($use_custom_colors === '1') ? 'block' : 'none'; ?>; margin-top: 10px;">
                <table class="form-table">
                    <tr>
                        <th colspan="2"><h2>🎯 Custom Color Scheme</h2></th>
                    </tr>
                    <tr>
                        <th>Color 1</th>
                        <td><input type="color" name="custom_bg_1" value="<?php echo esc_attr($custom_bg_1); ?>" style="width: 100px; height: 40px; cursor: pointer;"></td>
                    </tr>
                    <tr>
                        <th>Color 2</th>
                        <td><input type="color" name="custom_bg_2" value="<?php echo esc_attr($custom_bg_2); ?>" style="width: 100px; height: 40px; cursor: pointer;"></td>
                    </tr>
                    <tr>
                        <th>Color 3</th>
                        <td><input type="color" name="custom_bg_3" value="<?php echo esc_attr($custom_bg_3); ?>" style="width: 100px; height: 40px; cursor: pointer;"></td>
                    </tr>
                </table>
            </div>

            <!-- Preset Colors -->
            <div id="preset_colors_section" style="display: <?php echo ($use_custom_colors !== '1') ? 'block' : 'none'; ?>; margin-top: 10px;">
                <table class="form-table">
                    <tr>
                        <th colspan="2"><h2>🌈 Color Palettes</h2></th>
                    </tr>
                    <tr>
                        <th>Select Palette</th>
                        <td>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                                <?php foreach ($presets as $key => $preset): ?>
                                    <label style="padding: 12px; border: 2px solid <?php echo ($gradient_mode === $key) ? '#0073aa' : '#ddd'; ?>; border-radius: 6px; cursor: pointer; background: <?php echo ($gradient_mode === $key) ? '#f0f6ff' : 'white'; ?>; transition: all 0.2s;">
                                        <input type="radio" name="preset_mode" value="<?php echo esc_attr($key); ?>" <?php checked($gradient_mode, $key); ?> style="margin-right: 8px;">
                                        
                                        <span style="display: inline-flex; width: 45px; height: 20px; border-radius: 3px; overflow: hidden; vertical-align: middle; margin-right: 8px; border: 1px solid #ccc;">
                                            <span style="flex:1; background: <?php echo esc_attr($preset['colors'][0]); ?>"></span>
                                            <span style="flex:1; background: <?php echo esc_attr($preset['colors'][1]); ?>"></span>
                                            <span style="flex:1; background: <?php echo esc_attr($preset['colors'][2]); ?>"></span>
                                        </span>
                                        
                                        <?php echo esc_html($preset['name']); ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Performance -->
            <table class="form-table">
                <tr>
                    <th colspan="2"><h2>⚡ Performance</h2></th>
                </tr>
                <tr>
                    <th>Image Quality</th>
                    <td>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <input type="range" name="quality" value="<?php echo esc_attr($quality); ?>" min="60" max="100"
                                   style="width: 200px; cursor: pointer;"
                                   oninput="document.getElementById('quality_value').textContent = this.value + '%'">
                            <span id="quality_value" style="min-width: 50px; font-weight: bold;"><?php echo esc_html($quality); ?>%</span>
                        </div>
                        <p class="description">85% recommended. Lower = smaller files, faster loading.</p>
                    </td>
                </tr>
            </table>

            <!-- Save Button -->
            <p class="submit" style="padding: 20px 0;">
                <input type="submit" name="dsi_save" class="button button-primary button-large" value="💾 Save Settings" style="padding: 10px 30px; font-size: 16px;">
            </p>
        </form>

        <hr>

        <!-- Preview Section -->
        <h2>👁️ Live Preview</h2>
        <?php
        $latest = get_posts(array('numberposts' => 1, 'post_type' => 'post'));
        if ($latest):
            $post = $latest[0];
            $slug = $post->post_name;
            $cache_buster = get_option('dsi_cache_buster', 0);
            $timestamp = $cache_buster;
        ?>
            <div style="background: white; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
                <h3><?php echo esc_html($post->post_title); ?> <span style="color: #999; font-size: 12px;">(Latest Post)</span></h3>

                <p style="margin: 20px 0 10px 0;"><strong>📌 Featured Image (1200×630):</strong></p>
                <img src="<?php echo esc_url(home_url('/post-images/' . $slug . '-featured.jpg?v=' . $timestamp)); ?>"
                     style="max-width: 100%; max-height: 400px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 20px;"
                     alt="Featured preview"
                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22315%22%3E%3Crect fill=%22%23ddd%22 width=%22600%22 height=%22315%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23999%22 font-size=%2220%22%3EPreview unavailable (disabled or filtered by category)%3C/text%3E%3C/svg%3E';">

                <p style="margin: 20px 0 10px 0;"><strong>📱 Inline Image (800×450):</strong></p>
                <img src="<?php echo esc_url(home_url('/post-images/' . $slug . '-inline.jpg?v=' . $timestamp)); ?>"
                     style="max-width: 100%; max-height: 300px; border: 1px solid #ddd; border-radius: 4px;"
                     alt="Inline preview"
                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22225%22%3E%3Crect fill=%22%23ddd%22 width=%22400%22 height=%22225%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23999%22 font-size=%2216%22%3EPreview unavailable (disabled or filtered by category)%3C/text%3E%3C/svg%3E';">
            </div>
        <?php else: ?>
            <div style="background: #fff8e1; border-left: 4px solid #ffc107; padding: 15px; border-radius: 4px;">
                <strong>⚠️ No posts found:</strong> Create a post first to see previews.
            </div>
        <?php endif; ?>
    </div>

    <script>
    function toggleColorSections(useCustom) {
        document.getElementById('custom_colors_section').style.display = useCustom ? 'block' : 'none';
        document.getElementById('preset_colors_section').style.display = useCustom ? 'none' : 'block';
    }

    function dsiToggleCatOptions(isAll) {
        document.getElementById('dsi_cat_mode_row').style.display = isAll ? 'none' : 'table-row';
        document.getElementById('dsi_cat_list_row').style.display = isAll ? 'none' : 'table-row';
    }

    function dsiSelectAllCats(checked) {
        document.querySelectorAll('.dsi-cat-checkbox').forEach(cb => cb.checked = checked);
    }

    function dsiUpdateCatModeHelp(invert) {
        var help = document.getElementById('dsi_cat_mode_help');
        help.textContent = invert
            ? 'Invert mode ON: plugin works for all categories EXCEPT those selected below.'
            : 'Invert mode OFF: plugin works ONLY for categories selected below.';
    }
    </script>
    <?php
}

// ============================================
// FONT MANAGEMENT
// ============================================

function dsi_get_font($font_setting) {
    $parts = explode(':', $font_setting);
    $name = isset($parts[0]) ? $parts[0] : 'Poppins';
    $weight = isset($parts[1]) ? $parts[1] : '700';

    $upload = wp_upload_dir();
    $dir = $upload['basedir'] . '/dsi-fonts';

    if (!file_exists($dir)) {
        wp_mkdir_p($dir);
    }

    $filename = sanitize_file_name($name) . '-' . sanitize_file_name($weight) . '.ttf';
    $path = $dir . '/' . $filename;

    if (file_exists($path)) {
        return $path;
    }

    $css_url = 'https://fonts.googleapis.com/css2?family=' . str_replace(' ', '+', $name) . ':wght@' . $weight;
    $css_resp = wp_remote_get($css_url, array('timeout' => 15));
    if (is_wp_error($css_resp)) return null;

    $css = wp_remote_retrieve_body($css_resp);

    if (preg_match('/url\((https:\/\/[^\)]+\.ttf)\)/', $css, $matches)) {
        $ttf_resp = wp_remote_get($matches[1], array('timeout' => 30));
        if (is_wp_error($ttf_resp)) return null;

        $ttf = wp_remote_retrieve_body($ttf_resp);
        if ($ttf) {
            file_put_contents($path, $ttf);
            return $path;
        }
    }

    return null;
}

// ============================================
// URL REWRITING
// ============================================

add_action('init', 'dsi_rewrites');
function dsi_rewrites() {
    add_rewrite_rule(
        '^post-images/([^/]+)-(featured|inline)\.jpg$',
        'index.php?dsi_slug=$matches[1]&dsi_type=$matches[2]',
        'top'
    );

    if (!get_option('dsi_flushed_v50') || get_option('dsi_flushed_v50') !== '1') {
        flush_rewrite_rules();
        update_option('dsi_flushed_v50', '1');
    }
}

add_filter('query_vars', 'dsi_query_vars');
function dsi_query_vars($vars) {
    $vars[] = 'dsi_slug';
    $vars[] = 'dsi_type';
    return $vars;
}

add_filter('redirect_canonical', 'dsi_no_trailing_slash');
function dsi_no_trailing_slash($redirect) {
    if (get_query_var('dsi_slug') && get_query_var('dsi_type')) {
        return false;
    }
    return $redirect;
}

// ============================================
// ✅ CATEGORY LOGIC (NORMAL + INVERT MODE)
// ============================================

function dsi_post_allowed_for_generation($post_id) {

    // master enable
    if (get_option('dsi_enabled', '0') !== '1') return false;

    // all categories -> allow
    if (get_option('dsi_all_categories', '1') === '1') return true;

    $invert = (get_option('dsi_category_invert', '0') === '1');

    $list = get_option('dsi_categories', array());
    if (!is_array($list)) $list = array();

    // none selected -> allow all (safe default)
    if (empty($list)) return true;

    $post_cats = wp_get_post_categories($post_id);

    if (empty($post_cats)) {
        // no categories:
        // normal mode -> not allowed
        // invert mode -> allowed
        return $invert ? true : false;
    }

    $hit = !empty(array_intersect($list, $post_cats));

    // normal mode: allow if hit
    if (!$invert) return $hit;

    // invert mode: deny if hit
    return !$hit;
}

// ============================================
// ADVANCED IMAGE GENERATION WITH SMART SPACING
// ============================================

add_action('template_redirect', 'dsi_generate');
function dsi_generate() {
    $slug = get_query_var('dsi_slug');
    $type = get_query_var('dsi_type');

    if (!$slug || !$type) return;
    if (!in_array($type, array('featured', 'inline'), true)) return;

    // must be enabled (category logic also checks this)
    if (get_option('dsi_enabled', '0') !== '1') {
        status_header(404);
        exit;
    }

    $post = get_page_by_path($slug, OBJECT, 'post');
    if (!$post || $post->post_status != 'publish') {
        status_header(404);
        exit;
    }

    // ✅ category filter
    if (!dsi_post_allowed_for_generation($post->ID)) {
        status_header(404);
        exit;
    }

    // Rate limiting
    $key = 'dsi_' . md5($slug . $type . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $count = get_transient($key);
    if ($count && $count > 10) {
        status_header(429);
        exit;
    }
    set_transient($key, ($count ?: 0) + 1, 60);

    // Cache headers
    $modified = strtotime($post->post_modified);
    $etag = md5($slug . $type . $modified);

    header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $modified) . ' GMT');
    header('ETag: "' . $etag . '"');

    if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE'])) {
        $if_modified = strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']);
        if ($if_modified >= $modified) {
            status_header(304);
            exit;
        }
    }

    if (isset($_SERVER['HTTP_IF_NONE_MATCH'])) {
        if (trim($_SERVER['HTTP_IF_NONE_MATCH'], '"') == $etag) {
            status_header(304);
            exit;
        }
    }

    dsi_create_image($post, $type);
    exit;
}

// ============================================
// ADVANCED FONT SIZING WITH INTELLIGENT CONSTRAINTS
// ============================================

function dsi_calculate_optimal_fontsize($title, $font_path, $img_width, $img_height, $type) {
    $padding_h = intval(get_option('dsi_padding_horizontal', 80));
    $padding_v = intval(get_option('dsi_padding_vertical', 60));
    $min_font_size = intval(get_option('dsi_min_font_size', 24));
    $max_lines = intval(get_option('dsi_max_lines', 4));
    $line_spacing = floatval(get_option('dsi_line_spacing', 1.4));

    $available_width = $img_width - ($padding_h * 2);
    $available_height = $img_height - ($padding_v * 2);

    $start_size = ($type === 'featured') ? 72 : 56;
    $font_size = $start_size;

    while ($font_size >= $min_font_size) {
        $lines = dsi_wrap_text_smart($title, $font_path, $font_size, $available_width);
        $line_height = intval($font_size * $line_spacing);
        $total_text_height = count($lines) * $line_height;

        if (count($lines) <= $max_lines && $total_text_height <= $available_height) {
            return array(
                'font_size' => $font_size,
                'lines' => $lines,
                'line_height' => $line_height,
                'total_height' => $total_text_height
            );
        }

        $font_size -= 2;
    }

    $lines_all = dsi_wrap_text_smart($title, $font_path, $min_font_size, $available_width);
    $lines = array_slice($lines_all, 0, $max_lines);

    if (count($lines_all) > $max_lines) {
        $lines[$max_lines - 1] = rtrim($lines[$max_lines - 1]) . '...';
    }

    $line_height = intval($min_font_size * $line_spacing);

    return array(
        'font_size' => $min_font_size,
        'lines' => $lines,
        'line_height' => $line_height,
        'total_height' => count($lines) * $line_height
    );
}

function dsi_wrap_text_smart($text, $font_path, $font_size, $max_width) {
    $words = preg_split('/\s+/', trim($text));
    $lines = array();
    $current_line = '';

    foreach ($words as $word) {
        if ($word === '') continue;

        $test_line = trim($current_line . ' ' . $word);

        if ($font_path && file_exists($font_path)) {
            $bbox = imagettfbbox($font_size, 0, $font_path, $test_line);
            $width = abs($bbox[4] - $bbox[0]);
        } else {
            $width = strlen($test_line) * ($font_size * 0.6);
        }

        if ($width <= $max_width) {
            $current_line = $test_line;
        } else {
            if ($current_line) $lines[] = $current_line;
            $current_line = $word;
        }
    }

    if ($current_line) $lines[] = $current_line;

    return $lines;
}

// ============================================
// IMAGE CREATION WITH SOLID COLOR BACKGROUND
// ============================================

function dsi_create_image($post, $type) {
    list($w, $h) = ($type === 'featured') ? array(1200, 630) : array(800, 450);

    $text_hex = get_option('dsi_text_color', '#FFFFFF');
    $quality = intval(get_option('dsi_quality', 85));
    $bg_mode = get_option('dsi_bg_mode', 'gradient');
    $padding_h = intval(get_option('dsi_padding_horizontal', 80));
    $padding_v = intval(get_option('dsi_padding_vertical', 60));

    $img = imagecreatetruecolor($w, $h);

    // Create solid color background
    dsi_create_solid_background($img, $w, $h, $post);

    $font = dsi_get_font(get_option('dsi_font', 'Poppins:700'));

    $title = html_entity_decode($post->post_title, ENT_QUOTES, 'UTF-8');
    $text_data = dsi_calculate_optimal_fontsize($title, $font, $w, $h, $type);

    list($tr, $tg, $tb) = sscanf($text_hex, '#%02x%02x%02x');
    $text_color = imagecolorallocate($img, $tr, $tg, $tb);
    $shadow_color = imagecolorallocatealpha($img, 0, 0, 0, 60);

    $y_start = intval(($h - $text_data['total_height']) / 2);

    foreach ($text_data['lines'] as $i => $line) {
        $y = $y_start + ($i * $text_data['line_height']) + $text_data['font_size'];

        if ($font && file_exists($font)) {
            $bbox = imagettfbbox($text_data['font_size'], 0, $font, $line);
            $text_width = abs($bbox[4] - $bbox[0]);
            $x = intval(($w - $text_width) / 2);

            imagettftext($img, $text_data['font_size'], 0, $x + 3, $y + 3, $shadow_color, $font, $line);
            imagettftext($img, $text_data['font_size'], 0, $x, $y, $text_color, $font, $line);
        } else {
            $x = intval(($w - (strlen($line) * $text_data['font_size'] * 0.6)) / 2);
            imagestring($img, 5, $x, $y - 10, $line, $text_color);
        }
    }

    if (get_option('dsi_watermark', '1') === '1') {
        $site = get_bloginfo('name');
        $wm_size = 18;
        $wm_y = $h - $padding_v + 20;

        if ($font && file_exists($font)) {
            $wm_alpha = imagecolorallocatealpha($img, $tr, $tg, $tb, 40);
            imagettftext($img, $wm_size, 0, $padding_h, $wm_y, $wm_alpha, $font, $site);
        }
    }

    $accent = imagecolorallocatealpha($img, 255, 255, 255, 90);
    imagefilledrectangle($img, 0, 0, 8, $h, $accent);

    header('Content-Type: image/jpeg');
    header('Cache-Control: public, max-age=31536000, immutable');
    header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
    header('X-Content-Type-Options: nosniff');

    imagejpeg($img, null, $quality);
    imagedestroy($img);
}

function dsi_create_solid_background($img, $w, $h, $post) {
    $presets = array(
        'blue'   => array('#667eea', '#764ba2', '#f093fb'),
        'green'  => array('#11998e', '#38ef7d', '#84fab0'),
        'sunset' => array('#fa709a', '#fee140', '#ffb347'),
        'ocean'  => array('#0093E9', '#80D0C7', '#00D4FF'),
        'forest' => array('#134e5e', '#71b280', '#9ACD32'),
        'purple' => array('#667eea', '#764ba2', '#f093fb'),
        'dark'   => array('#1a1a2e', '#16213e', '#0f3460'),
        'coral'  => array('#ff6e7f', '#ffa34d', '#ffb700'),
    );

    if (get_option('dsi_use_custom_colors', '0') === '1') {
        $colors = array(
            get_option('dsi_custom_bg_1', '#667eea'),
            get_option('dsi_custom_bg_2', '#764ba2'),
            get_option('dsi_custom_bg_3', '#f093fb')
        );
    } else {
        $gradient_mode = get_option('dsi_gradient_mode', 'blue');
        $colors = isset($presets[$gradient_mode]) ? $presets[$gradient_mode] : $presets['blue'];
    }

    // Select one color based on Post ID to provide variety without gradients
    $idx = $post->ID % 3;
    list($r, $g, $b) = sscanf($colors[$idx], '#%02x%02x%02x');
    
    $bg = imagecolorallocate($img, $r, $g, $b);
    imagefill($img, 0, 0, $bg);
}

// ============================================
// WORDPRESS INTEGRATION
// ============================================

add_filter('post_thumbnail_html', 'dsi_featured', 10, 2);
function dsi_featured($html, $post_id) {
    if ($html) return $html;

    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'post' || $post->post_status !== 'publish') return $html;

    if (!dsi_post_allowed_for_generation($post_id)) return $html;

    $url = home_url('/post-images/' . $post->post_name . '-featured.jpg');
    return sprintf(
        '<img src="%s" alt="%s" class="wp-post-image" loading="lazy" width="1200" height="630">',
        esc_url($url), esc_attr($post->post_title)
    );
}

add_filter('has_post_thumbnail', 'dsi_has_thumb', 10, 2);
function dsi_has_thumb($has, $post_id) {
    if ($has) return $has;

    $post = get_post($post_id);
    if (!$post || $post->post_type !== 'post' || $post->post_status !== 'publish') return $has;

    if (!dsi_post_allowed_for_generation($post_id)) return $has;

    return true;
}

add_filter('the_content', 'dsi_inline', 20);
function dsi_inline($content) {
    if (!is_singular('post')) return $content;
    if (get_option('dsi_enabled', '0') !== '1') return $content;
    if (get_option('dsi_add_inline', '0') !== '1') return $content;
    if (strpos($content, '<img') !== false) return $content;

    global $post;
    if (!$post || !dsi_post_allowed_for_generation($post->ID)) return $content;

    $paras = preg_split('/(<\/p>)/i', $content, -1, PREG_SPLIT_DELIM_CAPTURE);

    if (count($paras) > 6) {
        $url = home_url('/post-images/' . $post->post_name . '-inline.jpg');
        $img = sprintf(
            '<figure class="wp-block-image aligncenter"><img src="%s" alt="%s" loading="lazy" width="800" height="450"></figure>',
            esc_url($url), esc_attr($post->post_title)
        );

        array_splice($paras, 4, 0, $img);
        $content = implode('', $paras);
    }

    return $content;
}

// ============================================
// SEO & META TAGS
// ============================================

add_action('wp_head', 'dsi_seo', 5);
function dsi_seo() {
    if (!is_singular('post') || get_option('dsi_enabled', '0') !== '1') return;

    global $post;
    if (!$post || !dsi_post_allowed_for_generation($post->ID)) return;

    $url = home_url('/post-images/' . $post->post_name . '-featured.jpg');

    echo '<meta property="og:image" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image:width" content="1200">' . "\n";
    echo '<meta property="og:image:height" content="630">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($url) . '">' . "\n";

    $inline_url = home_url('/post-images/' . $post->post_name . '-inline.jpg');
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->post_title,
        'image' => array(
            array('@type' => 'ImageObject', 'url' => $url, 'width' => 1200, 'height' => 630),
            array('@type' => 'ImageObject', 'url' => $inline_url, 'width' => 800, 'height' => 450)
        ),
        'author' => array('@type' => 'Person', 'name' => get_the_author_meta('display_name', $post->post_author)),
        'datePublished' => get_the_date('c'),
        'dateModified' => get_the_modified_date('c')
    );

    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
}

// ============================================
// PLUGIN CLEANUP
// ============================================

register_deactivation_hook(__FILE__, 'dsi_deactivate');
function dsi_deactivate() {
    delete_option('dsi_flushed_v50');
    flush_rewrite_rules();
}
