<?php
namespace AssignmentSigmaUday\Services;

use AssignmentSigmaUday\Sources\OddsChecker;
use AssignmentSigmaUday\Sources\SourceOne;
use AssignmentSigmaUday\Sources\SourceTwo;
use AssignmentSigmaUday\Sources\SourceThree;

class OddsService {

    public function get_all_odds(string $url): array {

        $sources = [
            new OddsChecker(),
            new SourceOne(),
            new SourceTwo(),
            new SourceThree(),
        ];

        $all_odds = [];

        foreach ($sources as $source) {
            $odds = $source->get_odds($url);
            if (!empty($odds)) {
                $all_odds = array_merge($all_odds, $odds);
            }
        }

        return $all_odds;
    }
}
