<?php
function rebellion_persian_date( $input ) {
    list( $weekday, $day, $month, $year ) = explode( ',', $input );
    $weekdays = array(
        'Saturday' => 'شنبه', 'Sunday' => 'یک‌شنبه', 'Monday' => 'دوشنبه',
        'Tuesday' => 'سه‌شنبه', 'Wednesday' => 'چهارشنبه', 'Thursday' => 'پنج‌شنبه', 'Friday' => 'جمعه',
    );
    $months = array( 'ژانویه', 'فوریه', 'مارس', 'آوریل', 'مه', 'ژوئن', 'ژوئیه', 'اوت', 'سپتامبر', 'اکتبر', 'نوامبر', 'دسامبر' );
    $digits = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
    return ( $weekdays[ $weekday ] ?? $weekday ) . '، ' . strtr( $day, $digits ) . ' ' . $months[ (int) $month - 1 ] . ' ' . strtr( $year, $digits );
}
