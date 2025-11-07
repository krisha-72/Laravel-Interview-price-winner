@extends('layouts.app')

@section('title', __('simulation.title'))

@section('content')
<div class="card card-custom mb-4">
    <div class="card-body">
        <h1 class="card-title h2 mb-4">{{ __('simulation.run_title') }}</h1>

        <form action="{{ route('simulation.run') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="participant_count" class="form-label">
                    {{ __('simulation.participants_label') }}
                </label>
                <input 
                    type="number" 
                    id="participant_count" 
                    name="participant_count" 
                    value="{{ old('participant_count', 10000) }}"
                    min="100" 
                    max="100000" 
                    required
                    class="form-control"
                >
                <div class="form-text">
                    {{ __('simulation.participants_help') }}
                </div>
            </div>

            <div class="mb-3">
                <label for="seed" class="form-label">
                    {{ __('simulation.seed_label') }}
                </label>
                <input 
                    type="number" 
                    id="seed" 
                    name="seed" 
                    value="{{ old('seed') }}"
                    min="1"
                    class="form-control"
                >
                <div class="form-text">
                    {{ __('simulation.seed_help') }}
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('prizes.index') }}" class="text-decoration-none">
                    {{ __('simulation.configure_prizes') }}
                </a>
                <button type="submit" class="btn btn-primary-custom">
                    {{ __('simulation.run_button') }}
                </button>
            </div>
        </form>
    </div>
</div>

    @php
        $prizes = \App\Models\Prize::active()->ordered()->get();
        $hasPrizes = $prizes->isNotEmpty();
        $totalProbability = $prizes->sum('probability');
    @endphp

    @if($hasPrizes)
        <div class="card card-custom mt-4">
            <div class="card-body">
                <h2 class="card-title h5 mb-3">{{ __('simulation.current_config') }}</h2>
                <div class="table-responsive">
                    <table class="table table-custom table-striped">
                        <thead>
                            <tr>
                                <th>
                                    {{ __('results.prize') }}
                                </th>
                                <th>
                                    {{ __('common.probability') }}
                                </th>
                                {{-- <th>
                                    {{ __('common.quantity') }}
                                </th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prizes as $prize)
                                <tr>
                                    <td class="fw-medium">
                                        {{ $prize->name }}
                                    </td>
                                    <td>
                                        {{ number_format($prize->probability, 2) }}%
                                    </td>
                                    {{-- <td>
                                        {{ $prize->quantity ?? __('common.unlimited') }}
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="fw-semibold">
                                    {{ __('common.total') }}
                                </td>
                                <td class="fw-semibold {{ abs($totalProbability - \App\Constants\SimulationConstants::PROBABILITY_TOTAL) < \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE ? 'text-success-custom' : 'text-danger-custom' }}">
                                    {{ number_format($totalProbability, 2) }}%
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @if(abs($totalProbability - \App\Constants\SimulationConstants::PROBABILITY_TOTAL) >= \App\Constants\SimulationConstants::PROBABILITY_TOLERANCE)
                    <div class="alert alert-warning-custom mt-3 mb-0">
                        {{ __('simulation.probability_warning') }}
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="card card-custom mt-4">
            <div class="card-body">
                <div class="alert alert-warning-custom mb-0">
                    {!! __('simulation.no_prizes', ['link' => route('prizes.index')]) !!}
                </div>
            </div>
        </div>
    @endif
@endsection

