<?php

namespace App\Observers;

use App\Events\PrizeUpdated;
use App\Models\Prize;
use Illuminate\Support\Facades\Cache;

class PrizeObserver
{
    /**
     * Handle the Prize "created" event.
     */
    public function created(Prize $prize): void
    {
        $this->clearPrizeCache();
        event(new PrizeUpdated($prize, 'created'));
    }

    /**
     * Handle the Prize "updated" event.
     */
    public function updated(Prize $prize): void
    {
        $this->clearPrizeCache();
        event(new PrizeUpdated($prize, 'updated'));
    }

    /**
     * Handle the Prize "deleted" event.
     */
    public function deleted(Prize $prize): void
    {
        $this->clearPrizeCache();
        event(new PrizeUpdated($prize, 'deleted'));
    }

    /**
     * Handle the Prize "restored" event.
     */
    public function restored(Prize $prize): void
    {
        $this->clearPrizeCache();
        event(new PrizeUpdated($prize, 'restored'));
    }

    /**
     * Clear prize-related cache
     */
    protected function clearPrizeCache(): void
    {
        Cache::forget('prizes.active');
        Cache::forget('prizes.all');
    }
}
