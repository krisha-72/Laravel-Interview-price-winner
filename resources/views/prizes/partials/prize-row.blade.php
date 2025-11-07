<div class="card bg-light mb-3 prize-row">
    <div class="card-body">
        <input type="hidden" name="prizes[{{ $index }}][id]" value="{{ $prize->id }}">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">
                    {{ __('prizes.name_label') }} {{ __('prizes.required') }}
                </label>
                <input type="text" name="prizes[{{ $index }}][name]" value="{{ old('prizes.'.$index.'.name', $prize->name) }}" required class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">
                    {{ __('prizes.description_label') }}
                </label>
                <input type="text" name="prizes[{{ $index }}][description]" value="{{ old('prizes.'.$index.'.description', $prize->description) }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">
                    {{ __('prizes.probability_label') }} {{ __('prizes.required') }}
                </label>
                <input type="number" name="prizes[{{ $index }}][probability]" step="0.01" min="0" max="100" required 
                    value="{{ old('prizes.'.$index.'.probability', $prize->probability) }}"
                    class="form-control probability-input">
            </div>
            {{-- <div class="col-md-3">
                <label class="form-label">
                    {{ __('prizes.quantity_label') }}
                </label>
                <input type="number" name="prizes[{{ $index }}][quantity]" min="0" 
                    value="{{ old('prizes.'.$index.'.quantity', $prize->quantity) }}"
                    class="form-control">
            </div> --}}
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="prizes[{{ $index }}][is_active]" value="1" {{ old('prizes.'.$index.'.is_active', $prize->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label">
                            {{ __('common.active') }}
                        </label>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-prize-btn">
                        {{ __('common.remove') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
