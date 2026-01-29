<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ScrapedSource extends BaseScraper {

    public function get_odds() {

        // Pretend scraping (real sites block bots)
        $html = $this->fetch( 'https://example.com' );

        return [
            [
                'bookmaker'  => 'Scraped Bookmaker',
                'match'      => 'India vs Australia',
                'decimal'    => 1.90,
                'fractional' => '0.90/1',
                'american'   => -110,
            ]
        ];
    }
}
