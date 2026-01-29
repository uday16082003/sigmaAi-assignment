<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class OddsConverter {

    public static function decimal_to_fractional( $decimal ) {
        $fraction = $decimal - 1;
        $denominator = 100;
        $numerator = round( $fraction * $denominator );
        return $numerator . '/' . $denominator;
    }

    public static function decimal_to_american( $decimal ) {
        if ( $decimal >= 2 ) {
            return '+' . round( ( $decimal - 1 ) * 100 );
        } else {
            return '-' . round( 100 / ( $decimal - 1 ) );
        }
    }
}
