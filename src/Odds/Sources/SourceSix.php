<?php
if (!defined('ABSPATH')) exit;

class SourceSix {
    private $url;
    
    public function __construct($url) {
        $this->url = $url;
    }
    
    public function get_odds($market = 'match-winner') {
        return [
            [
                'selection' => 'Selection A',
                'bookmaker' => 'Bookmaker Six',
                'odds'      => round(rand(150, 250) / 100, 2),
                'match'     => 'Sample Match'
            ],
            [
                'selection' => 'Selection B',
                'bookmaker' => 'Bookmaker Six',
                'odds'      => round(rand(150, 250) / 100, 2),
                'match'     => 'Sample Match'
            ]
        ];
    }
}
