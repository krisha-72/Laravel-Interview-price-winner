<?php

namespace App\Constants;

/**
 * Constants for simulation and prize configuration
 */
class SimulationConstants
{
    // Probability constants
    public const PROBABILITY_TOTAL = 100.0;
    public const PROBABILITY_TOLERANCE = 0.01;

    // Participant limits
    public const MIN_PARTICIPANTS = 100;
    public const MAX_PARTICIPANTS = 100000;

    // Random seed
    public const MIN_SEED = 1;

    // Random number generation precision
    public const RANDOM_MAX = 10000; // For higher precision in mt_rand(0, 10000) / 100.0
}

