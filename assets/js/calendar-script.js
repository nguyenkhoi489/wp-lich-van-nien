/**
 * WP Lịch Vạn Niên - Combined View JavaScript
 * Day detail navigation + Month grid navigation + Real-time clock
 */

(function ($) {
    'use strict';

    $(document).ready(function () {
        initCalendar();
    });

    function initCalendar() {
        startClock();
        handleDayNavigation();
        handleMonthNavigation();
        handleDayClick();
    }

    /**
     * Real-time clock
     */
    function startClock() {
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            $('#oclock').text(hours + ':' + minutes + ':' + seconds);
        }
        updateClock();
        setInterval(updateClock, 1000);
    }

    /**
     * Day navigation (‹ ›)
     */
    function handleDayNavigation() {
        $(document).on('click', '.prev_date, .next_date', function (e) {
            e.preventDefault();

            const dateStr = $(this).data('date');
            if (!dateStr) return;

            const parts = dateStr.split('/');
            if (parts.length !== 3) return;

            const day = parseInt(parts[0]);
            const month = parseInt(parts[1]);
            const year = parseInt(parts[2]);

            loadCalendar(month, year, day);
        });
    }

    /**
     * Month navigation (PREV/NEXT)
     */
    function handleMonthNavigation() {
        $(document).on('click', '.lvn-nav-btn', function (e) {
            e.preventDefault();

            const month = $(this).data('month');
            const year = $(this).data('year');

            if (!month || !year) return;

            // Load only month grid (don't update single-day view)
            loadMonthGrid(month, year);
        });
    }

    /**
     * Click on day cell in grid
     */
    function handleDayClick() {
        $(document).on('click', '.lvn-day:not(.empty)', function (e) {
            e.preventDefault();

            const day = $(this).data('day');
            const month = $(this).data('month');
            const year = $(this).data('year');

            if (!day || !month || !year) return;

            loadCalendar(month, year, day);

            // Scroll to top to show day detail
            $('html, body').animate({
                scrollTop: $('#cunghoangdao').offset().top - 20
            }, 300);
        });
    }

    /**
     * Load calendar with specific day
     */
    function loadCalendar(month, year, day) {
        const $wrapper = $('.lvn-calendar-wrapper');
        $wrapper.css('opacity', '0.6');

        $.ajax({
            url: wpLvnAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'lvn_load_calendar',
                day: day,
                month: month,
                year: year,
                nonce: wpLvnAjax.nonce
            },
            success: function (response) {
                if (response.success) {
                    $wrapper.html(response.data.html);
                    initCalendar();
                }
            },
            error: function () {
                alert('Lỗi khi tải lịch. Vui lòng thử lại.');
            },
            complete: function () {
                $wrapper.css('opacity', '1');
            }
        });
    }

    /**
     * Load only month grid (for month navigation)
     */
    function loadMonthGrid(month, year) {
        const $grid = $('.lvn-month-grid');
        $grid.css('opacity', '0.6');

        $.ajax({
            url: wpLvnAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'lvn_load_month_grid',
                month: month,
                year: year,
                nonce: wpLvnAjax.nonce
            },
            success: function (response) {
                if (response.success) {
                    $grid.replaceWith(response.data.html);
                    // Re-bind event handlers for new grid
                    handleMonthNavigation();
                    handleDayClick();
                }
            },
            error: function () {
                alert('Lỗi khi tải lịch. Vui lòng thử lại.');
            },
            complete: function () {
                $('.lvn-month-grid').css('opacity', '1');
            }
        });
    }

})(jQuery);
