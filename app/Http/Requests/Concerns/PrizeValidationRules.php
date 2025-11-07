<?php

namespace App\Http\Requests\Concerns;

/**
 * Shared validation rules for prize-related requests
 */
trait PrizeValidationRules
{
    /**
     * Get validation rules for a single prize
     *
     * @return array<string, string>
     */
    protected function getPrizeRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            // 'quantity' => 'nullable|integer|min:0',
            'probability' => 'required|numeric|min:0|max:100',
        ];
    }

    /**
     * Get validation rules for bulk prize updates
     *
     * @return array<string, array<string, string>>
     */
    protected function getBulkPrizeRules(): array
    {
        return [
            'prizes' => 'required|array',
            'prizes.*.id' => 'nullable|exists:prizes,id',
            'prizes.*.name' => 'required|string|max:255',
            'prizes.*.description' => 'nullable|string|max:1000',
            // 'prizes.*.quantity' => 'nullable|integer|min:0',
            'prizes.*.probability' => 'required|numeric|min:0|max:100',
            'prizes.*.is_active' => 'nullable|boolean',
        ];
    }
}

