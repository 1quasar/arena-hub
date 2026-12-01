@extends('layouts.app')
@section('content')
    <div class="card">
        <h1>{{ $tournament->title }}</h1>
        <p>Modalidade: {{ $tournament->game }} | Formato: {{ $tournament->format }}</p>
        <p>Status Atual: <strong>{{ strtoupper($tournament->status) }}</strong>
</p>
        <p>Vagas Restantes: {{ $tournament->availableSlots() }} de {{ $tournament->max_teams }}</p>
        <hr>
        <h3>Premiação Estimada (Prize Pool)</h3>
        <p>Arrecadação Bruta: R$ {{ number_format($prizeDistribution['gross_total'], 2, ',', '.') }}</p>
        <p>Premiação Líquida: R$ {{ number_format($prizeDistribution['net_prize_pool'], 2, ',', '.') }}</p>
        <p>1º Lugar (70%): R$ {{ number_format($prizeDistribution['first_place'], 2, ',', '.') }}</p>
        <p>2º Lugar (30%): R$ {{ number_format($prizeDistribution['second_place'], 2, ',', '.') }}</p>
    </div>
    <div class="card">
        <h3>Equipes Inscritas</h3>
        <ul>
            @forelse($tournament->registrations as $registration)
                <li>[{{ $registration->team->tag }}] {{ $registration->team->name }} ({{ $registration->status }})</li>
            @empty
                <li>Nenhuma equipe inscrita até o momento.</li>
            @endforelse
        </ul>
    </div>
@endsection