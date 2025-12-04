<?php
/**
 * Admin Settings Page
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="lvn-admin-wrapper">
        <div class="lvn-admin-main">
            <form method="post" action="options.php">
                <?php
                settings_fields('wp_lvn_settings');
                ?>
                
                <div class="lvn-admin-card">
                    <h2>⚙️ Cài đặt hiển thị</h2>
                    
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">Hiển thị âm lịch</th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="wp_lvn_show_lunar" value="1" <?php checked(get_option('wp_lvn_show_lunar', '1'), '1'); ?>>
                                        Hiển thị ngày âm lịch và Can Chi
                                    </label>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">Ngày đặc biệt</th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="wp_lvn_show_special_days" value="1" <?php checked(get_option('wp_lvn_show_special_days', '1'), '1'); ?>>
                                        Đánh dấu ngày rằm, mồng 1, ngày lễ
                                    </label>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">Giờ Hoàng Đạo</th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="wp_lvn_show_lucky_hours" value="1" <?php checked(get_option('wp_lvn_show_lucky_hours', '1'), '1'); ?>>
                                        Hiển thị giờ Hoàng Đạo khi click vào ngày
                                    </label>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">Ngày bắt đầu tuần</th>
                                <td>
                                    <select name="wp_lvn_start_day">
                                        <option value="0" <?php selected(get_option('wp_lvn_start_day', '0'), '0'); ?>>Thứ Hai</option>
                                        <option value="1" <?php selected(get_option('wp_lvn_start_day', '0'), '1'); ?>>Chủ Nhật</option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="lvn-admin-card">
                    <h2>🎨 Tùy chỉnh màu sắc</h2>
                    
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">Màu chủ đạo</th>
                                <td>
                                    <input type="text" name="wp_lvn_primary_color" value="<?php echo esc_attr(get_option('wp_lvn_primary_color', '#4F46E5')); ?>" class="lvn-color-picker" data-default-color="#4F46E5">
                                    <p class="description">Màu cho header và các phần tử chính</p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">Màu nhấn</th>
                                <td>
                                    <input type="text" name="wp_lvn_accent_color" value="<?php echo esc_attr(get_option('wp_lvn_accent_color', '#EC4899')); ?>" class="lvn-color-picker" data-default-color="#EC4899">
                                    <p class="description">Màu cho ngày đặc biệt và highlight</p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">Màu chữ</th>
                                <td>
                                    <input type="text" name="wp_lvn_text_color" value="<?php echo esc_attr(get_option('wp_lvn_text_color', '#1F2937')); ?>" class="lvn-color-picker" data-default-color="#1F2937">
                                    <p class="description">Màu chữ chính</p>
                                </td>
                            </tr>
                            
                            <tr>
                                <th scope="row">Màu nền</th>
                                <td>
                                    <input type="text" name="wp_lvn_bg_color" value="<?php echo esc_attr(get_option('wp_lvn_bg_color', '#FFFFFF')); ?>" class="lvn-color-picker" data-default-color="#FFFFFF">
                                    <p class="description">Màu nền của lịch</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="lvn-admin-card">
                    <h2>📋 Shortcode</h2>
                    <p>Sử dụng shortcode sau để hiển thị lịch vạn niên:</p>
                    <code style="display: block; padding: 15px; background: #f5f5f5; border-radius: 8px; font-size: 14px; margin: 10px 0;">
                        [lich_van_nien]
                    </code>
                    <p class="description">Bạn có thể thêm shortcode này vào bất kỳ trang hoặc bài viết nào.</p>
                </div>
                
                <?php submit_button('Lưu cài đặt', 'primary large'); ?>
            </form>
        </div>
        
        <div class="lvn-admin-sidebar">
            <div class="lvn-admin-card">
                <h3>📖 Hướng dẫn sử dụng</h3>
                <ul style="line-height: 1.8;">
                    <li>Thêm shortcode <code>[lich_van_nien]</code> vào trang</li>
                    <li>Tùy chỉnh màu sắc phù hợp với theme</li>
                    <li>Bật/tắt hiển thị âm lịch và ngày đặc biệt</li>
                    <li>Click vào ngày để xem chi tiết</li>
                </ul>
            </div>
            
            <div class="lvn-admin-card">
                <h3>✨ Tính năng</h3>
                <ul style="line-height: 1.8;">
                    <li>✅ Lịch dương và âm lịch</li>
                    <li>✅ Can Chi năm, tháng, ngày</li>
                    <li>✅ Ngày rằm, mồng 1</li>
                    <li>✅ Giờ Hoàng Đạo</li>
                    <li>✅ Responsive design</li>
                    <li>✅ Dark mode support</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.lvn-admin-wrapper {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 20px;
    margin-top: 20px;
}

.lvn-admin-main {
    min-width: 0;
}

.lvn-admin-card {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.lvn-admin-card h2 {
    margin-top: 0;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
}

.lvn-admin-card h3 {
    margin-top: 0;
    font-size: 16px;
}

.lvn-admin-sidebar {
    position: sticky;
    top: 32px;
    align-self: start;
}

@media (max-width: 1024px) {
    .lvn-admin-wrapper {
        grid-template-columns: 1fr;
    }
    
    .lvn-admin-sidebar {
        position: static;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Initialize color pickers
    $('.lvn-color-picker').wpColorPicker();
});
</script>
