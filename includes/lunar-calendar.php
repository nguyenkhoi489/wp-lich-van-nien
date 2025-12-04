<?php
/**
 * Lunar Calendar Calculation Functions
 * Based on Vietnamese lunar calendar algorithms
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WP_LVN_Lunar_Calendar {
    
    /**
     * Convert solar date to lunar date
     */
    public static function solar_to_lunar($day, $month, $year, $timezone = 7) {
        $dayNumber = self::jd_from_date($day, $month, $year);
        $k = intval(($dayNumber - 2415021.076998695) / 29.530588853);
        $monthStart = self::get_new_moon_day($k + 1, $timezone);
        
        if ($monthStart > $dayNumber) {
            $monthStart = self::get_new_moon_day($k, $timezone);
        }
        
        $a11 = self::get_lunar_month_11($year, $timezone);
        $b11 = $a11;
        
        if ($a11 >= $monthStart) {
            $lunarYear = $year;
            $a11 = self::get_lunar_month_11($year - 1, $timezone);
        } else {
            $lunarYear = $year + 1;
            $b11 = self::get_lunar_month_11($year + 1, $timezone);
        }
        
        $lunarDay = $dayNumber - $monthStart + 1;
        $diff = intval(($monthStart - $a11) / 29);
        $lunarLeap = 0;
        $lunarMonth = $diff + 11;
        
        if ($b11 - $a11 > 365) {
            $leapMonthDiff = self::get_leap_month_offset($a11, $timezone);
            if ($diff >= $leapMonthDiff) {
                $lunarMonth = $diff + 10;
                if ($diff == $leapMonthDiff) {
                    $lunarLeap = 1;
                }
            }
        }
        
        if ($lunarMonth > 12) {
            $lunarMonth = $lunarMonth - 12;
        }
        if ($lunarMonth >= 11 && $diff < 4) {
            $lunarYear -= 1;
        }
        
        return array(
            'day' => $lunarDay,
            'month' => $lunarMonth,
            'year' => $lunarYear,
            'leap' => $lunarLeap
        );
    }
    
    /**
     * Get Julian day number from date
     */
    public static function jd_from_date($day, $month, $year) {
        $a = intval((14 - $month) / 12);
        $y = $year + 4800 - $a;
        $m = $month + 12 * $a - 3;
        $jd = $day + intval((153 * $m + 2) / 5) + 365 * $y + intval($y / 4) - intval($y / 100) + intval($y / 400) - 32045;
        
        if ($jd < 2299161) {
            $jd = $day + intval((153 * $m + 2) / 5) + 365 * $y + intval($y / 4) - 32083;
        }
        
        return $jd;
    }
    
    /**
     * Get new moon day
     */
    private static function get_new_moon_day($k, $timezone) {
        $T = $k / 1236.85;
        $T2 = $T * $T;
        $T3 = $T2 * $T;
        $dr = M_PI / 180;
        $Jd1 = 2415020.75933 + 29.53058868 * $k + 0.0001178 * $T2 - 0.000000155 * $T3;
        $Jd1 = $Jd1 + 0.00033 * sin((166.56 + 132.87 * $T - 0.009173 * $T2) * $dr);
        $M = 359.2242 + 29.10535608 * $k - 0.0000333 * $T2 - 0.00000347 * $T3;
        $Mpr = 306.0253 + 385.81691806 * $k + 0.0107306 * $T2 + 0.00001236 * $T3;
        $F = 21.2964 + 390.67050646 * $k - 0.0016528 * $T2 - 0.00000239 * $T3;
        $C1 = (0.1734 - 0.000393 * $T) * sin($M * $dr) + 0.0021 * sin(2 * $dr * $M);
        $C1 = $C1 - 0.4068 * sin($Mpr * $dr) + 0.0161 * sin($dr * 2 * $Mpr);
        $C1 = $C1 - 0.0004 * sin($dr * 3 * $Mpr);
        $C1 = $C1 + 0.0104 * sin($dr * 2 * $F) - 0.0051 * sin($dr * ($M + $Mpr));
        $C1 = $C1 - 0.0074 * sin($dr * ($M - $Mpr)) + 0.0004 * sin($dr * (2 * $F + $M));
        $C1 = $C1 - 0.0004 * sin($dr * (2 * $F - $M)) - 0.0006 * sin($dr * (2 * $F + $Mpr));
        $C1 = $C1 + 0.0010 * sin($dr * (2 * $F - $Mpr)) + 0.0005 * sin($dr * (2 * $Mpr + $M));
        
        $deltat = 0;
        if ($T < -11) {
            $deltat = 0.001 + 0.000839 * $T + 0.0002261 * $T2 - 0.00000845 * $T3 - 0.000000081 * $T * $T3;
        } else {
            $deltat = -0.000278 + 0.000265 * $T + 0.000262 * $T2;
        };
        
        $JdNew = $Jd1 + $C1 - $deltat;
        
        return intval($JdNew + 0.5 + $timezone / 24);
    }
    
    /**
     * Get lunar month 11
     */
    private static function get_lunar_month_11($yy, $timezone) {
        $off = self::jd_from_date(31, 12, $yy) - 2415021;
        $k = intval($off / 29.530588853);
        $nm = self::get_new_moon_day($k, $timezone);
        $sunLong = self::get_sun_longitude($nm, $timezone);
        
        if ($sunLong >= 9) {
            $nm = self::get_new_moon_day($k - 1, $timezone);
        }
        
        return $nm;
    }
    
    /**
     * Get sun longitude
     */
    private static function get_sun_longitude($jdn, $timezone) {
        $T = ($jdn - 2451545.5 - $timezone / 24) / 36525;
        $T2 = $T * $T;
        $dr = M_PI / 180;
        $M = 357.52910 + 35999.05030 * $T - 0.0001559 * $T2 - 0.00000048 * $T * $T2;
        $L0 = 280.46645 + 36000.76983 * $T + 0.0003032 * $T2;
        $DL = (1.914600 - 0.004817 * $T - 0.000014 * $T2) * sin($dr * $M);
        $DL = $DL + (0.019993 - 0.000101 * $T) * sin($dr * 2 * $M) + 0.000290 * sin($dr * 3 * $M);
        $L = $L0 + $DL;
        $L = $L * $dr;
        $L = $L - M_PI * 2 * (intval($L / (M_PI * 2)));
        
        return intval($L / M_PI * 6);
    }
    
    /**
     * Get leap month offset
     */
    private static function get_leap_month_offset($a11, $timezone) {
        $k = intval(($a11 - 2415021.076998695) / 29.530588853 + 0.5);
        $last = 0;
        $i = 1;
        $arc = self::get_sun_longitude(self::get_new_moon_day($k + $i, $timezone), $timezone);
        
        do {
            $last = $arc;
            $i++;
            $arc = self::get_sun_longitude(self::get_new_moon_day($k + $i, $timezone), $timezone);
        } while ($arc != $last && $i < 14);
        
        return $i - 1;
    }
    
    /**
     * Get Can Chi (Heavenly Stems and Earthly Branches)
     */
    public static function get_can_chi($lunar_year) {
        $can = array("Giáp", "Ất", "Bính", "Đinh", "Mậu", "Kỷ", "Canh", "Tân", "Nhâm", "Quý");
        $chi = array("Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất", "Hợi");
        
        $can_index = ($lunar_year + 6) % 10;
        $chi_index = ($lunar_year + 8) % 12;
        
        return $can[$can_index] . ' ' . $chi[$chi_index];
    }
    
    /**
     * Get Can Chi for day
     */
    public static function get_day_can_chi($jd) {
        $can = array("Giáp", "Ất", "Bính", "Đinh", "Mậu", "Kỷ", "Canh", "Tân", "Nhâm", "Quý");
        $chi = array("Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất", "Hợi");
        
        return $can[($jd + 9) % 10] . ' ' . $chi[($jd + 1) % 12];
    }
    
    /**
     * Check if day is special (full moon, new moon, etc.)
     */
    public static function get_special_day($lunar_day, $lunar_month) {
        $special_days = array(
            1 => 'Mồng 1',
            14 => 'Ngày Vía',
            15 => 'Ngày Rằm',
            30 => 'Ngày Tết'
        );
        
        if (isset($special_days[$lunar_day])) {
            return $special_days[$lunar_day];
        }
        
        // Check for Vietnamese festivals
        if ($lunar_month == 1 && $lunar_day == 1) {
            return 'Tết Nguyên Đán';
        } elseif ($lunar_month == 1 && $lunar_day == 15) {
            return 'Tết Nguyên Tiêu';
        } elseif ($lunar_month == 3 && $lunar_day == 10) {
            return 'Giỗ Tổ Hùng Vương';
        } elseif ($lunar_month == 5 && $lunar_day == 5) {
            return 'Tết Đoan Ngọ';
        } elseif ($lunar_month == 7 && $lunar_day == 15) {
            return 'Vu Lan';
        } elseif ($lunar_month == 8 && $lunar_day == 15) {
            return 'Tết Trung Thu';
        }
        
        return '';
    }
    
    /**
     * Get auspicious hours (Giờ Hoàng Đạo)
     */
    public static function get_auspicious_hours($jd) {
        $chi_of_day = ($jd + 1) % 12;
        $lucky_hours = array(
            array(23, 1, 3, 5, 9, 11),   // Tý
            array(1, 3, 7, 9, 13, 15),   // Sửu
            array(1, 3, 5, 7, 11, 13),   // Dần
            array(3, 5, 7, 9, 13, 15),   // Mão
            array(1, 5, 7, 9, 11, 15),   // Thìn
            array(1, 3, 7, 9, 11, 13),   // Tỵ
            array(3, 5, 9, 11, 15, 17),  // Ngọ
            array(1, 5, 7, 11, 13, 17),  // Mùi
            array(1, 3, 5, 9, 13, 15),   // Thân
            array(1, 3, 5, 7, 11, 17),   // Dậu
            array(1, 3, 5, 7, 9, 15),    // Tuất
            array(3, 5, 7, 9, 11, 13)    // Hợi
        );
        
        return $lucky_hours[$chi_of_day];
    }
    
    /**
     * Format auspicious hours for display
     */
    public static function format_auspicious_hours($hours) {
        $chi = array("Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất", "Hợi");
        $formatted = array();
        
        foreach ($hours as $hour) {
            $period = intval($hour / 2);
            if ($period >= 12) {
                $period = $period - 12;
            }
            $formatted[] = $chi[$period] . ' (' . $hour . '-' . ($hour + 1) . 'h)';
        }
        
        return implode(', ', $formatted);
    }
}
