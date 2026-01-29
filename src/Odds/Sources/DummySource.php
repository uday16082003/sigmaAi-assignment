<?php
namespace AssignmentSigmaUday\Odds\Sources;

class DummySource implements SourceInterface {

    protected string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function get_odds(): array {
        return [
            [
                'bookmaker' => $this->name,
                'match'     => 'Sample Match',
                'market'    => 'Match Winner',
                'odds'      => rand(150, 250) / 100,
            ],
            [
                'bookmaker' => $this->name,
                'match'     => 'Sample Match',
                'market'    => 'Over/Under 2.5',
                'odds'      => rand(150, 250) / 100,
            ],
        ];
    }
}
