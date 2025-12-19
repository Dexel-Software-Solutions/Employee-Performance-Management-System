<?php
/**
 * Calendar Helper Functions
 * Generates dynamic calendar based on server date . 
 */

/**
 * Generate calendar HTML for a given month and year
 * @param int $month Month number (1-12)
 * @param int $year Year
 * @return string HTML for calendar grid
 */
function generateCalendarGrid($month = null, $year = null) {
    // Use current date if not specified
    if ($month === null) $month = date('n');
    if ($year === null) $year = date('Y');
    
    // Get first day of month and number of days
    $firstDay = date('w', mktime(0, 0, 0, $month, 1, $year)); // 0 = Sunday
    $daysInMonth = date('t', mktime(0, 0, 0, $month, 1, $year));
    
    // Get today's date for highlighting
    $today = date('j');
    $currentMonth = date('n');
    $currentYear = date('Y');
    
    // Start building calendar HTML
    $calendarHTML = '';
    
    // Add empty cells for days before the first day of the month
    for ($i = 0; $i < $firstDay; $i++) {
        $prevMonthDays = date('t', mktime(0, 0, 0, $month - 1, 1, $year));
        $dayNumber = $prevMonthDays - $firstDay + $i + 1;
        $calendarHTML .= '<div class="calendar-day other-month">' . $dayNumber . '</div>';
    }
    
    // Add cells for each day of the month
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $class = 'calendar-day';
        
        // Highlight today
        if ($day == $today && $month == $currentMonth && $year == $currentYear) {
            $class .= ' today';
        }
        
        $calendarHTML .= '<div class="' . $class . '">' . $day . '</div>';
    }
    
    // Calculate how many cells we've filled so far
    $totalCellsFilled = $firstDay + $daysInMonth;
    $remainingCells = 42 - $totalCellsFilled; // 6 rows x 7 days = 42
    
    // Add empty cells for days after the last day of the month
    for ($i = 1; $i <= $remainingCells; $i++) {
        $calendarHTML .= '<div class="calendar-day other-month">' . $i . '</div>';
    }
    
    return $calendarHTML;
}

/**
 * Get current month name and year
 * @param int $month Month number (1-12)
 * @param int $year Year
 * @return string Formatted month and year
 */
function getCurrentMonthYear($month = null, $year = null) {
    if ($month === null) $month = date('n');
    if ($year === null) $year = date('Y');
    
    return date('F Y', mktime(0, 0, 0, $month, 1, $year));
}

/**
 * Generate calendar navigation buttons with current month/year
 * @param int $month Month number (1-12)
 * @param int $year Year
 * @return string HTML for calendar header
 */
function generateCalendarHeader($month = null, $year = null) {
    if ($month === null) $month = date('n');
    if ($year === null) $year = date('Y');
    
    $prevMonth = $month - 1;
    $prevYear = $year;
    if ($prevMonth < 1) {
        $prevMonth = 12;
        $prevYear--;
    }
    
    $nextMonth = $month + 1;
    $nextYear = $year;
    if ($nextMonth > 12) {
        $nextMonth = 1;
        $nextYear++;
    }
    
    $monthYear = getCurrentMonthYear($month, $year);
    
    return '
    <div class="calendar-header">
        <button class="btn btn-sm btn-outline-primary" onclick="changeCalendarMonth(' . $prevMonth . ', ' . $prevYear . ')">
            <i class="fas fa-chevron-left"></i>
        </button>
        <h6 class="mb-0">' . $monthYear . '</h6>
        <button class="btn btn-sm btn-outline-primary" onclick="changeCalendarMonth(' . $nextMonth . ', ' . $nextYear . ')">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>';
}
?>