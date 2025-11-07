<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrizeRequest;
use App\Http\Requests\UpdateBulkPrizeRequest;
use App\Models\Prize;
use Illuminate\Support\Facades\DB;

class PrizeController extends Controller
{
    /**
     * Display the prize configuration page
     */
    public function index()
    {
        $perPage = request()->get('per_page', 100);
        $prizes = Prize::ordered()->paginate($perPage);
        $totalProbability = Prize::sum('probability');

        return view('prizes.index', compact('prizes', 'totalProbability'));
    }

    /**
     * Store a new prize configuration
     */
    public function store(StorePrizeRequest $request)
    {
        Prize::create($request->validated());

        return redirect()->route('prizes.index')
            ->with('success', __('messages.prize_added'));
    }

    /**
     * Update prize configurations in bulk
     */
    public function updateBulk(UpdateBulkPrizeRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $existingIds = collect($validated['prizes'])
                ->pluck('id')
                ->filter()
                ->toArray();

            Prize::whereNotIn('id', $existingIds)->delete();

            foreach ($validated['prizes'] as $prizeData) {
                if (isset($prizeData['id']) && $prizeData['id']) {
                    Prize::where('id', $prizeData['id'])->update($prizeData);
                } else {
                    Prize::create($prizeData);
                }
            }
        });

        return redirect()->route('prizes.index')
            ->with('success', __('messages.prize_updated'));
    }

    /**
     * Delete a prize
     */
    public function destroy(Prize $prize)
    {
        $prize->delete();

        return redirect()->route('prizes.index')
            ->with('success', __('messages.prize_deleted'));
    }
}

