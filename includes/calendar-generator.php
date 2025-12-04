<?php

/**
 * Calendar Generator Class
 * Generates HTML for combined view: Single-day detail + Month grid
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WP_LVN_Calendar_Generator
{

    /**
     * Generate calendar HTML - Combined view
     */
    public function generate_calendar($month, $year, $day = null)
    {
        $month = intval($month);
        $year = intval($year);

        // If no day specified, use today
        if ($day === null) {
            $day = date('j');
        } else {
            $day = intval($day);
        }

        $today = array(
            'day'   => date('j'),
            'month' => date('n'),
            'year'  => date('Y')
        );

        $output = '<div class="lvn-calendar-wrapper">';

        // Part 1: Single-day detail view
        $output .= $this->generate_day_detail($day, $month, $year);

        // Part 2: Month calendar grid
        $output .= $this->generate_month_grid($month, $year, $today);

        $output .= '</div>';

        return $output;
    }

    /**
     * Generate single-day detail view (top section)
     */
    private function generate_day_detail($day, $month, $year)
    {
        // Get lunar info
        $lunar = WP_LVN_Lunar_Calendar::solar_to_lunar($day, $month, $year);
        $jd = WP_LVN_Lunar_Calendar::jd_from_date($day, $month, $year);
        $day_can_chi = WP_LVN_Lunar_Calendar::get_day_can_chi($jd);
        $year_can_chi = WP_LVN_Lunar_Calendar::get_can_chi($lunar['year']);

        // Month Can Chi
        $month_can_chi = $this->get_month_can_chi($lunar['month'], $lunar['year']);

        // Auspicious hours
        $auspicious_hours = WP_LVN_Lunar_Calendar::get_auspicious_hours($jd);
        $lucky_hours_text = $this->format_lucky_hours($auspicious_hours);

        // Day of week
        $day_of_week_names = array('Chủ Nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy');
        $day_of_week = date('w', mktime(0, 0, 0, $month, $day, $year));
        $day_of_week_name = $day_of_week_names[$day_of_week];

        // Previous and next day
        $prev_date = date('j/n/Y', strtotime("-1 day", mktime(0, 0, 0, $month, $day, $year)));
        $next_date = date('j/n/Y', strtotime("+1 day", mktime(0, 0, 0, $month, $day, $year)));

        // Zodiac animal
        $zodiac_animal = explode(' ', $day_can_chi)[1];

        // Special day check
        $special_day = WP_LVN_Lunar_Calendar::get_special_day($lunar['day'], $lunar['month']);
        $is_auspicious = !empty($special_day) || in_array($lunar['day'], [1, 15]);

        // Current hour Can Chi
        $hour_can_chi = $this->get_hour_can_chi();

        // Generate HTML
        $output = '<div id="cunghoangdao">';
        $output .= '<div class="hdngay">';

        $output .= '<div class="ngay_nd1">LỊCH VẠN SỰ THÁNG ' . $month . '/' . $year . '</div>';

        $output .= '<div class="ngay_nd2">';
        $output .= '<form>';
        $output .= '<span class="prev_date" data-date="' . $prev_date . '"> ‹ </span> ';
        $output .= '<span id="blue"> ' . $day . '</span>';
        $output .= '<span class="next_date" data-date="' . $next_date . '"> › </span> ';
        $output .= '</form>';
        $output .= '</div>';

        $output .= '<div class="ngay_nd3"><span style="color: gray;">' . ($is_auspicious ? 'Ngày hoàng đạo' : 'Ngày hoàng đạo') . '</span></div>';

        $output .= '<div class="ngay_nd4">Giờ Hoàng Đạo: ' . $lucky_hours_text . '</div>';

        $output .= '<div class="tt_ngay">';
        $output .= '<table width="100%" border="0" cellspacing="0" cellpadding="0"><tbody>';

        $output .= '<tr>';
        $output .= '<td class="tt_ngay_1">&nbsp;</td>';
        $output .= '<td class="tt_ngay_2"><div class="lvs_thu">' . $day_of_week_name . ' </div></td>';
        $output .= '<td class="tt_ngay_3"><span id="oclock"></span></td>';
        $output .= '<td class="tt_ngay_4"><div class="lvs_thu">Tháng ' . $lunar['month'] . '<div class="lvs_thu-al">Âm lịch</div></div></td>';
        $output .= '<td class="tt_ngay_1">&nbsp;</td>';
        $output .= '</tr>';

        $output .= '<tr><td height="1px"></td><td colspan="3" height="1px"></td><td height="1px"></td></tr>';

        $output .= '<tr>';
        $output .= '<td class="tt_ngay_1">&nbsp;</td>';
        $output .= '<td class="tt_ngay_2 kc_tt_ngay">Giờ ' . $hour_can_chi . '<br>Ngày ' . $day_can_chi . '<br>Tháng ' . $month_can_chi . '</td>';
        $output .= '<td class="tt_ngay_3"><div class="image_zodiac zodiac_' . $this->remove_vietnamese_accents($zodiac_animal) . '"></div></td>';
        $output .= '<td class="tt_ngay_4 kc_tt_ngay"><div class="lvs_am"> ' . $lunar['day'] . '</div>Năm ' . $year_can_chi . '</td>';
        $output .= '<td class="tt_ngay_1">&nbsp;</td>';
        $output .= '</tr>';

        $output .= '</tbody></table>';
        $output .= '</div>';

        $output .= '</div>';
        $output .= '</div>';

        return $output;
    }

    /**
     * Generate only month grid (for AJAX month navigation)
     */
    public function generate_month_grid_only($month, $year)
    {
        $today = array(
            'day'   => date('j'),
            'month' => date('n'),
            'year'  => date('Y')
        );
        
        return $this->generate_month_grid($month, $year, $today);
    }
    
    /**
     * Generate month grid view (bottom section)
     */
    public function generate_month_grid($month, $year, $today)
    {
        $prev_month = $month - 1;
        $prev_year = $year;
        if ($prev_month < 1) {
            $prev_month = 12;
            $prev_year--;
        }

        $next_month = $month + 1;
        $next_year = $year;
        if ($next_month > 12) {
            $next_month = 1;
            $next_year++;
        }

        $output = '<div class="lvn-month-grid">';

        // Header
        $output .= '<div class="lvn-grid-header">';
        $output .= '<button class="lvn-nav-btn" data-month="' . $prev_month . '" data-year="' . $prev_year . '">PREV</button>';
        $output .= '<div class="lvn-grid-title">LỊCHTHÁNG ' . $month . '/' . $year . '</div>';
        $output .= '<button class="lvn-nav-btn" data-month="' . $next_month . '" data-year="' . $next_year . '">NEXT</button>';
        $output .= '</div>';

        // Day headers
        $output .= '<div class="lvn-day-headers">';
        $day_names = array('THỨ 2', 'THỨ 3', 'THỨ 4', 'THỨ 5', 'THỨ 6', 'THỨ 7', 'CHỦ NHẬT');
        foreach ($day_names as $day_name) {
            $output .= '<div class="lvn-day-header">' . $day_name . '</div>';
        }
        $output .= '</div>';

        // Days grid
        $output .= '<div class="lvn-days">';

        $first_day = mktime(0, 0, 0, $month, 1, $year);
        $days_in_month = date('t', $first_day);
        $day_of_week = date('N', $first_day);

        // Empty cells
        for ($i = 1; $i < $day_of_week; $i++) {
            $output .= '<div class="lvn-day empty"></div>';
        }

        // Day cells
        for ($day = 1; $day <= $days_in_month; $day++) {
            $is_today = ($day == $today['day'] && $month == $today['month'] && $year == $today['year']);
            $current_date = mktime(0, 0, 0, $month, $day, $year);
            $is_sunday = (date('N', $current_date) == 7);

            $lunar = WP_LVN_Lunar_Calendar::solar_to_lunar($day, $month, $year);
            $jd = WP_LVN_Lunar_Calendar::jd_from_date($day, $month, $year);
            $day_can_chi = WP_LVN_Lunar_Calendar::get_day_can_chi($jd);

            $is_special = false;
            $special_label = '';
            if ($lunar['day'] == 1) {
                $is_special = true;
                $special_label = 'Mồng 1';
            } elseif ($lunar['day'] == 15) {
                $is_special = true;
                $special_label = 'Ngày rằm';
            }

            $special_day = WP_LVN_Lunar_Calendar::get_special_day($lunar['day'], $lunar['month']);
            if ($special_day) {
                $is_special = true;
                $special_label = $special_day;
            }

            $classes = array('lvn-day');
            if ($is_today) $classes[] = 'today';
            if ($is_sunday) $classes[] = 'sunday';
            if ($is_special) $classes[] = 'special';

            $output .= '<div class="' . implode(' ', $classes) . '" data-day="' . $day . '" data-month="' . $month . '" data-year="' . $year . '">';
            $output .= '<div class="solar-date">' . $day . '</div>';
            $output .= '<div class="lunar-date">' . $lunar['day'] . '</div>';
            $output .= '<div class="can-chi">' . $day_can_chi . '</div>';
            if ($special_label) {
                $output .= '<div class="special-label">' . $special_label . '</div>';
            }
            $output .= '</div>';
        }

        $total_cells = $day_of_week + $days_in_month - 1;
        $remaining = (7 - ($total_cells % 7)) % 7;
        for ($i = 0; $i < $remaining; $i++) {
            $output .= '<div class="lvn-day empty"></div>';
        }

        $output .= '</div>';
        $output .= '</div>';

        return $output;
    }
    private function remove_vietnamese_accents($str)
    {
        $accents = array(
            'a' => 'á|à|ạ|ả|ã|â|ấ|ầ|ậ|ẩ|ẫ|ă|ắ|ằ|ặ|ẳ|ẵ',
            'e' => 'é|è|ẹ|ẻ|ẽ|ê|ế|ề|ệ|ể|ễ',
            'i' => 'í|ì|ị|ỉ|ĩ',
            'o' => 'ó|ò|ọ|ỏ|õ|ô|ố|ồ|ộ|ổ|ỗ|ơ|ớ|ờ|ợ|ở|ỡ',
            'u' => 'ú|ù|ụ|ủ|ũ|ư|ứ|ừ|ự|ử|ữ',
            'y' => 'ý|ỳ|ỵ|ỷ|ỹ',
            'd' => 'đ',
            'A' => 'Á|À|Ạ|Ả|Ã|Â|Ấ|Ầ|Ậ|Ẩ|Ẫ|Ă|Ắ|Ằ|Ặ|Ẳ|Ẵ',
            'E' => 'É|È|Ẹ|Ẻ|Ẽ|Ê|Ế|Ề|Ệ|Ể|Ễ',
            'I' => 'Í|Ì|Ị|Ỉ|Ĩ',
            'O' => 'Ó|Ò|Ọ|Ỏ|Õ|Ô|Ố|Ồ|Ộ|Ổ|Ỗ|Ơ|Ớ|Ờ|Ợ|Ở|Ỡ',
            'U' => 'Ú|Ù|Ụ|Ủ|Ũ|Ư|Ứ|Ừ|Ự|Ử|Ữ',
            'Y' => 'Ý|Ỳ|Ỵ|Ỷ|Ỹ',
            'D' => 'Đ'
        );
        foreach ($accents as $nonAccent => $accent) {
            $str = preg_replace("/($accent)/u", $nonAccent, $str);
        }
        return $str;
    }
    private function format_lucky_hours($hours)
    {
        $chi = array("Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất", "Hợi");
        $formatted = array();

        foreach ($hours as $hour) {
            $period = intval($hour / 2);
            if ($period >= 12) $period = $period - 12;
            $next_hour = $hour + 1;
            if ($next_hour == 24) $next_hour = 0;
            $formatted[] = $chi[$period] . '(' . $hour . 'h - ' . $next_hour . 'h)';
        }

        $chunks = array_chunk($formatted, 2);
        $lines = [];

        foreach ($chunks as $chunk) {
            $lines[] = implode(', ', $chunk);
        }

        $stringText = implode('<br>', $lines);

        return $stringText;
    }

    private function get_month_can_chi($lunar_month, $lunar_year)
    {
        $can = array("Giáp", "Ất", "Bính", "Đinh", "Mậu", "Kỷ", "Canh", "Tân", "Nhâm", "Quý");
        $chi = array("Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất", "Hợi");

        $month_stem = ($lunar_year * 2 + $lunar_month) % 10;
        $month_branch = ($lunar_month + 2) % 12;

        return $can[$month_stem] . ' ' . $chi[$month_branch];
    }

    private function get_hour_can_chi()
    {
        $chi = array("Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất", "Hợi");
        $current_hour = intval(date('G'));

        if ($current_hour == 23) {
            $period = 0;
        } else {
            $period = intval(($current_hour + 1) / 2);
        }

        return $chi[$period];
    }
}
