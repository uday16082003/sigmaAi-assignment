<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BaseScraper {

    protected function fetch_page( $url ) {

        $response = wp_remote_get( $url, [
            'timeout' => 20,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0'
            ]
        ] );

        if ( is_wp_error( $response ) ) {
            return '';
        }

        return wp_remote_retrieve_body( $response );
    }
}
