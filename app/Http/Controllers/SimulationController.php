<?php

namespace App\Http\Controllers;

use App\Http\Requests\RunSimulationRequest;
use App\Services\SimulationService;

class SimulationController extends Controller
{
    protected SimulationService $simulationService;

    public function __construct(SimulationService $simulationService)
    {
        $this->simulationService = $simulationService;
    }

    /**
     * Display the simulation dashboard
     */
    public function index()
    {
        return view('simulation.index');
    }

    /**
     * Run a simulation
     */
    public function run(RunSimulationRequest $request)
    {
        $validated = $request->validated();

        try {
            $results = $this->simulationService->runSimulation(
                $validated['participant_count'],
                $validated['seed'] ?? null
            );

            $statistics = $this->simulationService->getSummaryStatistics($results);

            return view('simulation.results', [
                'results' => $results,
                'statistics' => $statistics,
            ]);
        } catch (\RuntimeException $e) {
            return redirect()->route('simulation.index')
                ->withErrors(['error' => $e->getMessage()]);
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('simulation.index')
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
}

