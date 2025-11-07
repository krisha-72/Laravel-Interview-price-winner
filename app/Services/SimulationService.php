<?php

namespace App\Services;

use App\Constants\SimulationConstants;
use App\Models\Prize;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Service class for running prize winner simulations
 * 
 * Implements weighted random selection algorithm based on cumulative probabilities
 */
class SimulationService
{
    /**
     * Run a simulation with the specified number of participants
     *
     * @param int $participantCount Number of participants in the simulation
     * @param int|null $seed Random seed for reproducibility (optional)
     * @return array Results containing distribution counts and statistics
     */
    public function runSimulation(int $participantCount, ?int $seed = null): array
    {
        // Set seed if provided for reproducibility
        if ($seed !== null) {
            mt_srand($seed);
        }

        try {
            // Get active prizes ordered by sort_order
            $prizes = Prize::active()->ordered()->get();

            if ($prizes->isEmpty()) {
                throw new \RuntimeException(__('messages.no_active_prizes'));
            }

            // Validate probabilities sum to 100%
            $this->validateProbabilities($prizes);

            // Prepare cumulative probabilities for weighted selection
            $cumulativeProbabilities = $this->buildCumulativeProbabilities($prizes);

            // Initialize results array
            $results = [];
            foreach ($prizes as $prize) {
                $results[$prize->id] = [
                    'prize' => $prize,
                    'count' => 0,
                    'expected_percentage' => (float) $prize->probability,
                    'actual_percentage' => 0.0,
                    'deviation' => 0.0,
                ];
            }

            // Simulate each participant
            for ($i = 0; $i < $participantCount; $i++) {
                $selectedPrizeId = $this->selectPrize($cumulativeProbabilities);
                $results[$selectedPrizeId]['count']++;
            }

            // Calculate actual percentages and deviations
            foreach ($results as $prizeId => &$result) {
                $result['actual_percentage'] = ($result['count'] / $participantCount) * 100;
                $result['deviation'] = abs($result['actual_percentage'] - $result['expected_percentage']);
            }
            unset($result); // Unset reference

            return [
                'participant_count' => $participantCount,
                'seed' => $seed,
                'results' => array_values($results),
                'total_probability' => $prizes->sum('probability'),
            ];
        } finally {
            // Note: We don't restore the random seed as PHP's random state
            // is process-wide and restoring it would affect other operations
        }
    }

    /**
     * Validate that probabilities sum to 100% (with small tolerance for floating point)
     *
     * @param Collection $prizes
     * @return void
     * @throws \InvalidArgumentException
     */
    protected function validateProbabilities(Collection $prizes): void
    {
        $totalProbability = $prizes->sum('probability');

        // Only throw error if total exceeds 100% or is significantly less than 100%
        // Allow simulations with total < 100% but warn user
        if ($totalProbability > SimulationConstants::PROBABILITY_TOTAL + SimulationConstants::PROBABILITY_TOLERANCE) {
            throw new \InvalidArgumentException(
                __('messages.probability_exceeds', ['total' => number_format($totalProbability, 4)])
            );
        }
        
        // Warn if total is less than 100% but still allow simulation
        if ($totalProbability < SimulationConstants::PROBABILITY_TOTAL - SimulationConstants::PROBABILITY_TOLERANCE) {
            // Log warning but don't throw error - allow simulation to proceed
            Log::warning('Simulation running with total probability less than 100%', [
                'total_probability' => $totalProbability,
                'prize_count' => $prizes->count(),
            ]);
        }
    }

    /**
     * Build cumulative probabilities array for weighted random selection
     *
     * @param Collection $prizes
     * @return array Array of [prize_id => cumulative_probability]
     */
    protected function buildCumulativeProbabilities(Collection $prizes): array
    {
        $cumulative = [];
        $cumulativeSum = 0;

        foreach ($prizes as $prize) {
            $cumulativeSum += (float) $prize->probability;
            $cumulative[$prize->id] = $cumulativeSum;
        }

        return $cumulative;
    }

    /**
     * Select a prize using weighted random selection
     *
     * Uses binary search for efficient selection in O(log n) time
     *
     * @param array $cumulativeProbabilities Array of [prize_id => cumulative_probability]
     * @return int Selected prize ID
     */
    protected function selectPrize(array $cumulativeProbabilities): int
    {
        // Generate random number between 0 and 100
        $random = mt_rand(0, SimulationConstants::RANDOM_MAX) / 100.0; // Use higher precision for better distribution

        // Binary search for the prize
        $prizeIds = array_keys($cumulativeProbabilities);
        $left = 0;
        $right = count($prizeIds) - 1;

        while ($left < $right) {
            $mid = intval(($left + $right) / 2);
            $midPrizeId = $prizeIds[$mid];
            
            if ($cumulativeProbabilities[$midPrizeId] < $random) {
                $left = $mid + 1;
            } else {
                $right = $mid;
            }
        }

        return $prizeIds[$left];
    }

    /**
     * Get summary statistics for simulation results
     *
     * @param array $simulationResults
     * @return array Summary statistics
     */
    public function getSummaryStatistics(array $simulationResults): array
    {
        $maxDeviation = 0;
        $averageDeviation = 0;
        $totalDeviation = 0;
        $deviationCount = 0;

        foreach ($simulationResults['results'] as $result) {
            $deviation = $result['deviation'];
            $totalDeviation += $deviation;
            $deviationCount++;
            
            if ($deviation > $maxDeviation) {
                $maxDeviation = $deviation;
            }
        }

        $averageDeviation = $deviationCount > 0 ? $totalDeviation / $deviationCount : 0;

        return [
            'max_deviation' => round($maxDeviation, 4),
            'average_deviation' => round($averageDeviation, 4),
            'total_deviation' => round($totalDeviation, 4),
        ];
    }
}

