<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SourceOne {

    public function get_odds( $url = '' ) {
        return [
            [
                'source'     => 'Example One',
                'decimal'    => 1.95,
                'fractional' => '19/20',
                'american'   => '-105',
            ]
        ];
    }
}
