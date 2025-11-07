<?php

namespace App\Http\Requests;

use App\Constants\SimulationConstants;
use Illuminate\Foundation\Http\FormRequest;

class RunSimulationRequest extends FormRequest
{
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
        return [
            'participant_count' => [
                'required',
                'integer',
                'min:' . SimulationConstants::MIN_PARTICIPANTS,
                'max:' . SimulationConstants::MAX_PARTICIPANTS,
            ],
            'seed' => [
                'nullable',
                'integer',
                'min:' . SimulationConstants::MIN_SEED,
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'participant_count.required' => __('validation.required', ['attribute' => __('simulation.participants_label')]),
            'participant_count.integer' => __('validation.integer', ['attribute' => __('simulation.participants_label')]),
            'participant_count.min' => __('validation.min.numeric', [
                'attribute' => __('simulation.participants_label'),
                'min' => SimulationConstants::MIN_PARTICIPANTS
            ]),
            'participant_count.max' => __('validation.max.numeric', [
                'attribute' => __('simulation.participants_label'),
                'max' => SimulationConstants::MAX_PARTICIPANTS
            ]),
            'seed.integer' => __('validation.integer', ['attribute' => __('simulation.seed_label')]),
            'seed.min' => __('validation.min.numeric', [
                'attribute' => __('simulation.seed_label'),
                'min' => SimulationConstants::MIN_SEED
            ]),
        ];
    }
}
