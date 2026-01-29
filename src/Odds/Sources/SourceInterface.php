<?php
namespace AssignmentSigmaUday\Odds\Sources;

interface SourceInterface {
    public function get_odds(): array;
}
