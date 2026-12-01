@extends('layouts.app')
@section('content')
    <h1>Torneios Competitivos ArenaHub</h1>
    @forelse($tournaments as $tournament)
        <div class="card">
            <h2>{{ $tournament->title }} ({{ $tournament->game }} - {{ $tournament->format }})</h2>
            <p>Status: <strong>{{ strtoupper ($tournament->status) }}</strong></p>
            <p>Taxa de Inscrição: R$ {{ number_format($tournament->entry_fee, 2, ',', '.') }}</p>
            <p>Vagas Disponíveis: {{ $tournament->availableSlots() }} / {{ $tournament->max_teams }}</p>
            <a href="{{ route('tournaments.show', $tournament) }}">Ver Detalhes e Inscrições</a>
        </div>
    @empty
        <div class="card">
            <p>Nenhum torneio cadastrado no momento.</p>
        </div>
    @endforelse
@endsection