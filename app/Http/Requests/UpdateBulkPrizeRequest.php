<?php

namespace App\Http\Requests;

use App\Constants\SimulationConstants;
use App\Http\Requests\Concerns\PrizeValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBulkPrizeRequest extends FormRequest
{
    use PrizeValidationRules;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->getBulkPrizeRules();
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Calculate total probability
            $totalProbability = collect($this->prizes ?? [])
                ->sum('probability');

            // Only block saving if total probability exceeds 100%
            if ($totalProbability > SimulationConstants::PROBABILITY_TOTAL + SimulationConstants::PROBABILITY_TOLERANCE) {
                $validator->errors()->add(
                    'prizes',
                    __('prizes.validation_total_exceeds', ['total' => number_format($totalProbability, 2)])
                );
            }
        });
    }

    /**
     * Get sanitized data after validation
     */
    public function validated($key = null, $default = null): array
    {
        $validated = parent::validated($key, $default);

        // Sanitize string inputs in prizes array
        if (isset($validated['prizes']) && is_array($validated['prizes'])) {
            foreach ($validated['prizes'] as &$prize) {
                if (isset($prize['name'])) {
                    $prize['name'] = strip_tags($prize['name']);
                    $prize['name'] = htmlspecialchars($prize['name'], ENT_QUOTES, 'UTF-8');
                }

                if (isset($prize['description'])) {
                    $prize['description'] = strip_tags($prize['description']);
                    $prize['description'] = htmlspecialchars($prize['description'], ENT_QUOTES, 'UTF-8');
                }
            }
            unset($prize); // Unset reference
        }

        return $validated;
    }
}
