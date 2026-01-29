<?php
if (!defined('ABSPATH')) exit;

class SourceSeven {
    private $url;
    
    public function __construct($url) {
        $this->url = $url;
    }
    
    public function get_odds($market = 'match-winner') {
        return [
            [
                'selection' => 'Selection A',
                'bookmaker' => 'Bookmaker Seven',
                'odds'      => round(rand(150, 250) / 100, 2),
                'match'     => 'Sample Match'
            ],
            [
                'selection' => 'Selection B',
                'bookmaker' => 'Bookmaker Seven',
                'odds'      => round(rand(150, 250) / 100, 2),
                'match'     => 'Sample Match'
            ]
        ];
    }
}
