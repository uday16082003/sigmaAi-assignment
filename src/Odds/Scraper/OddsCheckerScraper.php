<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class OddsCheckerScraper extends BaseScraper {

    protected $url = '';

    public function set_url($url) {
        $this->url = $url;
    }

    protected function get_dom() {

        if (empty($this->url)) {
            return null;
        }

        $html = $this->fetch_page( $this->url );

        if ( empty( $html ) ) {
            return null;
        }

        libxml_use_internal_errors( true );

        $dom = new DOMDocument();
        @$dom->loadHTML( $html );

        return new DOMXPath( $dom );
    }

    public function scrape_odds( $market = 'match-winner' ) {

        $xpath = $this->get_dom();

        if ( ! $xpath ) {
            return [];
        }

        // Try to extract odds from the page
        // This is a basic scraper - OddsChecker's structure may vary
        $results = [];

        // Look for odds data in various common structures
        $nodes = $xpath->query("//tr[contains(@class, 'diff-row')]");
        
        if (!$nodes || $nodes->length === 0) {
            // Try alternative structure
            $nodes = $xpath->query("//div[contains(@class, 'eventTable')]//tr");
        }

        if ($nodes && $nodes->length > 0) {
            foreach ($nodes as $index => $node) {
                if ($index > 10) break; // Limit to 10 rows
                
                $textContent = trim($node->textContent);
                
                // Extract any decimal numbers that look like odds (1.5 to 99.99)
                if (preg_match('/\b([1-9]\d?\.?\d{0,2})\b/', $textContent, $matches)) {
                    $odd_value = floatval($matches[1]);
                    
                    if ($odd_value >= 1.01 && $odd_value <= 99.99) {
                        $results[] = [
                            'selection' => 'Selection ' . chr(65 + count($results)),
                            'bookmaker' => 'OddsChecker',
                            'odds'      => $odd_value,
                            'match'     => $this->extract_match_name($xpath) ?: 'Match'
                        ];
                    }
                }
            }
        }

        return $results;
    }

    private function extract_match_name($xpath) {
        // Try to find match/event name
        $nameNodes = $xpath->query("//h1");
        
        if ($nameNodes && $nameNodes->length > 0) {
            return trim($nameNodes->item(0)->textContent);
        }
        
        return null;
    }

    public function get_bookmaker_odds( $bookmaker_slug ) {

        $xpath = $this->get_dom();

        if ( ! $xpath ) {
            return [];
        }

        $nodes = $xpath->query(
            "//tr[contains(@class,'eventTableRow')]//td[contains(@class,'$bookmaker_slug')]"
        );

        if ( ! $nodes || $nodes->length === 0 ) {
            return [];
        }

        $odds = trim( $nodes->item(0)->textContent );

        return [
            [
                'match'      => 'India vs Australia',
                'odds'       => (float) $odds,
                'decimal'    => (float) $odds,
                'fractional' => '',
                'american'   => '',
            ]
        ];
    }
}
