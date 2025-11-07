<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PrizeValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class StorePrizeRequest extends FormRequest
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
        return $this->getPrizeRules();
    }

    /**
     * Get sanitized data after validation
     */
    public function validated($key = null, $default = null): array
    {
        $validated = parent::validated($key, $default);

        // Sanitize string inputs to prevent XSS
        if (isset($validated['name'])) {
            $validated['name'] = strip_tags($validated['name']);
            $validated['name'] = htmlspecialchars($validated['name'], ENT_QUOTES, 'UTF-8');
        }

        if (isset($validated['description'])) {
            $validated['description'] = strip_tags($validated['description']);
            $validated['description'] = htmlspecialchars($validated['description'], ENT_QUOTES, 'UTF-8');
        }

        return $validated;
    }
}
