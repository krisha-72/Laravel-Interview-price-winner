@extends('layouts.app')

@section('title', __('prizes.title'))

@section('content')
<div class="card card-custom mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="card-title h2 mb-0">{{ __('prizes.title') }}</h1>
            <a href="{{ route('simulation.index') }}" class="btn btn-outline-secondary btn-sm">
                {{ __('prizes.back') }}
            </a>
        </div>

        <form action="{{ route('prizes.updateBulk') }}" method="POST" id="prizeForm">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">{{ __('prizes.prizes') }}</h2>
                    @if(abs($totalProbability - \App\Constants\SimulationConstants::PROBABILITY_TOTAL) >= \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE)
                        <button type="button" id="addPrizeBtn" class="btn btn-primary-custom btn-sm">
                            {{ __('prizes.add_button') }}
                        </button>
                    @endif
                </div>

                <div id="prizesContainer">
                    @if($prizes->isEmpty())
                        <div class="text-center py-5 text-muted">
                            {{ __('prizes.no_prizes') }}
                        </div>
                    @else
                        @foreach($prizes as $index => $prize)
                            @include('prizes.partials.prize-row', ['prize' => $prize, 'index' => $index])
                        @endforeach
                        
                        @if($prizes->hasPages())
                            <div class="mt-4">
                                {{ $prizes->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="card bg-light mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">
                                {{ __('prizes.total_probability') }}
                            </p>
                            <p id="totalProbability" class="h3 mb-0 fw-bold 
                                @if(abs($totalProbability - \App\Constants\SimulationConstants::PROBABILITY_TOTAL) < \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE)
                                    text-success-custom
                                @elseif($totalProbability > \App\Constants\SimulationConstants::PROBABILITY_TOTAL + \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE)
                                    text-danger-custom
                                @else
                                    text-warning-custom
                                @endif">
                                {{ number_format($totalProbability, 2) }}%
                            </p>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary-custom">
                                {{ __('prizes.save_button') }}
                            </button>
                        </div>
                    </div>
                    @if($totalProbability > \App\Constants\SimulationConstants::PROBABILITY_TOTAL + \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE)
                        <div class="alert alert-danger-custom mt-3 mb-0">
                            {{ __('prizes.total_exceeds', ['total' => number_format($totalProbability, 2)]) }}
                        </div>
                    @elseif(abs($totalProbability - \App\Constants\SimulationConstants::PROBABILITY_TOTAL) >= \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE)
                        <div class="alert alert-warning-custom mt-3 mb-0">
                            {{ __('prizes.total_less_than', ['total' => number_format($totalProbability, 2)]) }}
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
@php
    // Pass constants to JavaScript for client-side validation
    $constants = [
        'PROBABILITY_TOTAL' => \App\Constants\SimulationConstants::PROBABILITY_TOTAL,
        'PROBABILITY_TOLERANCE' => \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE,
    ];
@endphp
<script>
    // Translation strings for JavaScript
    const translations = {
        prizeName: @json(__('prizes.name_label')),
        prizeRequired: @json(__('prizes.required')),
        description: @json(__('prizes.description_label')),
        probability: @json(__('prizes.probability_label')),
        // quantity: @json(__('prizes.quantity_label')),
        active: @json(__('common.active')),
        remove: @json(__('common.remove')),
        noPrizes: @json(__('prizes.no_prizes')),
        confirmRemove: @json(__('common.confirm_remove')),
        validationTotalExceeds: @json(__('prizes.validation_total_exceeds'))
    };

    // Constants from PHP
    const constants = @json($constants);

    let prizeIndex = {{ $prizes->count() }};

    document.getElementById('addPrizeBtn').addEventListener('click', function() {
        const container = document.getElementById('prizesContainer');
        const emptyMessage = container.querySelector('.text-center');
        if (emptyMessage) {
            emptyMessage.remove();
        }

        const prizeRow = document.createElement('div');
        prizeRow.className = 'card bg-light mb-3 prize-row';
        prizeRow.innerHTML = `
            <div class="card-body">
                <input type="hidden" name="prizes[${prizeIndex}][id]" value="">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">${translations.prizeName} ${translations.prizeRequired}</label>
                        <input type="text" name="prizes[${prizeIndex}][name]" required class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">${translations.description}</label>
                        <input type="text" name="prizes[${prizeIndex}][description]" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">${translations.probability} ${translations.prizeRequired}</label>
                        <input type="number" name="prizes[${prizeIndex}][probability]" step="0.01" min="0" max="${constants.PROBABILITY_TOTAL}" required class="form-control probability-input">
                    </div>
                    // <div class="col-md-3">
                    //     <label class="form-label">${translations.quantity}</label>
                    //     <input type="number" name="prizes[${prizeIndex}][quantity]" min="0" class="form-control">
                    // </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="prizes[${prizeIndex}][is_active]" value="1" checked>
                                <label class="form-check-label">
                                    ${translations.active}
                                </label>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-prize-btn">
                                ${translations.remove}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(prizeRow);
        prizeIndex++;

        // Add event listener for probability input
        const probabilityInput = prizeRow.querySelector('.probability-input');
        probabilityInput.addEventListener('input', updateTotalProbability);

        // Add event listener for remove button
        prizeRow.querySelector('.remove-prize-btn').addEventListener('click', function() {
            prizeRow.remove();
            updateTotalProbability();
            if (container.children.length === 0) {
                container.innerHTML = `<div class="text-center py-5 text-muted">${translations.noPrizes}</div>`;
            }
        });
    });

    // Update total probability
    function updateTotalProbability() {
        const probabilityInputs = document.querySelectorAll('.probability-input');
        let total = 0;
        probabilityInputs.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total += value;
        });

        const totalElement = document.getElementById('totalProbability');
        totalElement.textContent = total.toFixed(2) + '%';
        
        const addPrizeBtn = document.getElementById('addPrizeBtn');
        const isTotalValid = Math.abs(total - constants.PROBABILITY_TOTAL) < constants.PROBABILITY_TOLERANCE;
        const exceedsTotal = total > constants.PROBABILITY_TOTAL + constants.PROBABILITY_TOLERANCE;
        
        if (isTotalValid) {
            totalElement.className = 'h3 mb-0 fw-bold text-success-custom';
            // Hide Add Prize button when total reaches 100%
            if (addPrizeBtn) {
                addPrizeBtn.style.display = 'none';
            }
        } else if (exceedsTotal) {
            totalElement.className = 'h3 mb-0 fw-bold text-danger-custom';
            // Show Add Prize button even when total exceeds (user can add more to adjust)
            if (addPrizeBtn) {
                addPrizeBtn.style.display = 'block';
            }
        } else {
            totalElement.className = 'h3 mb-0 fw-bold text-warning-custom';
            // Show Add Prize button when total is less than 100%
            if (addPrizeBtn) {
                addPrizeBtn.style.display = 'block';
            }
        }
    }

    // Add event listeners to existing probability inputs
    document.querySelectorAll('.probability-input').forEach(input => {
        input.addEventListener('input', updateTotalProbability);
    });

    // Add event listeners to remove buttons
    document.querySelectorAll('.remove-prize-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm(translations.confirmRemove)) {
                this.closest('.prize-row').remove();
                updateTotalProbability();
                const container = document.getElementById('prizesContainer');
                if (container.children.length === 0) {
                    container.innerHTML = `<div class="text-center py-5 text-muted">${translations.noPrizes}</div>`;
                }
            }
        });
    });

    // Form validation
    document.getElementById('prizeForm').addEventListener('submit', function(e) {
        const probabilityInputs = document.querySelectorAll('.probability-input');
        let total = 0;
        probabilityInputs.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total += value;
        });

        // Only block saving if total exceeds 100%
        // Allow saving when total is less than or equal to 100%
        if (total > constants.PROBABILITY_TOTAL + constants.PROBABILITY_TOLERANCE) {
            e.preventDefault();
            alert(translations.validationTotalExceeds.replace(':total', total.toFixed(2)));
            return false;
        }
    });

    // Initialize button visibility on page load
    updateTotalProbability();
</script>
@endpush
@endsection
