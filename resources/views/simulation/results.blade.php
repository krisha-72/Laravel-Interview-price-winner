@extends('layouts.app')

@section('title', __('simulation.results_title'))

@section('content')
<div class="card card-custom mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="card-title h2 mb-0">
                {{ __('simulation.results_title') }}
            </h1>
            <a href="{{ route('simulation.index') }}" class="btn btn-outline-secondary btn-sm">
                {{ __('simulation.run_new') }}
            </a>
        </div>
        
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body">
                        <p class="text-muted mb-1 small">
                            {{ __('results.participants') }}
                        </p>
                        <h3 class="mb-0 fw-bold">
                            {{ number_format($results['participant_count']) }}
                        </h3>
                    </div>
                </div>
            </div>
            @if($results['seed'])
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <p class="text-muted mb-1 small">
                                {{ __('results.random_seed') }}
                            </p>
                            <h3 class="mb-0 fw-bold">
                                {{ $results['seed'] }}
                            </h3>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body">
                        <p class="text-muted mb-1 small">
                            {{ __('results.max_deviation') }}
                        </p>
                        <h3 class="mb-0 fw-bold">
                            {{ number_format($statistics['max_deviation'], 2) }}%
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Results Table -->
<div class="card card-custom mb-4">
    <div class="card-header">
        <h2 class="card-title h5 mb-0">{{ __('results.distribution_title') }}</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-custom table-striped">
                <thead>
                    <tr>
                        <th>{{ __('results.prize') }}</th>
                        <th>{{ __('results.expected') }}</th>
                        <th>{{ __('results.distributed') }}</th>
                        <th>{{ __('results.actual_percentage') }}</th>
                        <th>{{ __('results.deviation') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results['results'] as $result)
                        @php
                            $prize = $result['prize'];
                            $deviation = $result['deviation'];
                            $deviationClass = $deviation < 1 ? 'text-success-custom' : ($deviation < 5 ? 'text-warning-custom' : 'text-danger-custom');
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-medium">{{ $prize->name }}</div>
                                @if($prize->description)
                                    <div class="text-muted small">{{ $prize->description }}</div>
                                @endif
                            </td>
                            <td>
                                {{ number_format($result['expected_percentage'], 2) }}%
                            </td>
                            <td class="fw-medium">
                                {{ number_format($result['count']) }}
                            </td>
                            <td>
                                {{ number_format($result['actual_percentage'], 2) }}%
                            </td>
                            <td class="fw-semibold {{ $deviationClass }}">
                                {{ number_format($deviation, 2) }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header">
                <h2 class="card-title h5 mb-0">
                    {{ __('results.distribution_comparison') }}
                </h2>
            </div>
            <div class="card-body">
                <canvas id="distributionChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header">
                <h2 class="card-title h5 mb-0">
                    {{ __('results.prize_distribution') }}
                </h2>
            </div>
            <div class="card-body">
                <canvas id="pieChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Prepare data for charts
    const prizeData = @json($results['results']);
    
    const prizeNames = prizeData.map(r => r.prize.name);
    const expectedPercentages = prizeData.map(r => parseFloat(r.expected_percentage));
    const actualPercentages = prizeData.map(r => parseFloat(r.actual_percentage));
    const counts = prizeData.map(r => r.count);
    
    // Generate colors
    const colors = [
        'rgba(99, 102, 241, 0.8)',
        'rgba(34, 197, 94, 0.8)',
        'rgba(234, 179, 8, 0.8)',
        'rgba(239, 68, 68, 0.8)',
        'rgba(168, 85, 247, 0.8)',
        'rgba(236, 72, 153, 0.8)',
        'rgba(59, 130, 246, 0.8)',
        'rgba(14, 165, 233, 0.8)',
    ];

    // Distribution Comparison Chart (Pie)
    const ctx1 = document.getElementById('distributionChart').getContext('2d');
    new Chart(ctx1, {
        type: 'pie',
        data: {
            labels: prizeNames,
            datasets: [{
                data: actualPercentages,
                backgroundColor: colors.slice(0, prizeNames.length),
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'right'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const expectedIndex = prizeNames.indexOf(label);
                            const expectedValue = expectedIndex >= 0 ? expectedPercentages[expectedIndex] : 0;
                            return label + ': ' + value.toFixed(2) + '% (Expected: ' + expectedValue.toFixed(2) + '%)';
                        }
                    }
                }
            }
        }
    });

    // Pie Chart
    const ctx2 = document.getElementById('pieChart').getContext('2d');
    new Chart(ctx2, {
        type: 'pie',
        data: {
            labels: prizeNames,
            datasets: [{
                data: counts,
                backgroundColor: colors.slice(0, prizeNames.length),
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'right'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const percentage = ((value / {{ $results['participant_count'] }}) * 100).toFixed(2);
                            return label + ': ' + value.toLocaleString() + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
