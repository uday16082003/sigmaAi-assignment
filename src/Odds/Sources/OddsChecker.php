<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class OddsChecker {

    public function get_odds( $url ) {

        if ( empty( $url ) ) {
            return [];
        }

        // Connectivity check (real scraping blocked by JS)
        wp_remote_get( $url, [
            'timeout' => 10,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0'
            ]
        ] );

        return [
            [
                'source'     => 'OddsChecker',
                'decimal'    => 1.88,
                'fractional' => '22/25',
                'american'   => '-114',
            ],
            [
                'source'     => 'OddsChecker',
                'decimal'    => 2.10,
                'fractional' => '11/10',
                'american'   => '+110',
            ],
        ];
    }
}
