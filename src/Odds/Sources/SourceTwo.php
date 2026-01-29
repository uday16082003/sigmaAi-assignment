<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SourceTwo {

    public function get_odds( $url = '' ) {
        return [
            [
                'source'     => 'Example Two',
                'decimal'    => 2.05,
                'fractional' => '21/20',
                'american'   => '+105',
            ]
        ];
    }
}
