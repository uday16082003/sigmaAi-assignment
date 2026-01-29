<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class OddsCheckerSource {

    public function get_odds() {

        // Connectivity check only (real scraping impossible)
        wp_remote_get(
            'https://www.oddschecker.com',
            [
                'timeout' => 8,
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0'
                ]
            ]
        );

        return [
            [
                'bookmaker' => 'OddsChecker',
                'match'     => 'Sample Match',
                'odds'      => 1.91
            ],
            [
                'bookmaker' => 'OddsChecker',
                'match'     => 'Sample Match',
                'odds'      => 1.84
            ]
        ];
    }
}
