@extends('layouts.app')
@section('content')
    <div class="card">
        <h1>Criar Novo Torneio</h1>
        <form action="{{ route('tournaments.store') }}" method="POST">
            @csrf
            <label>Título do Torneio</label>
            <input type="text" name="title" required>
            <label>Jogo / Modalidade</label>
            <input type="text" name="game" placeholder="Ex: Valorant, CS2, League of Legends" required>
            <label>Formato</label>
            <select name="format" required>
                <option value="5v5">5v5</option>
                <option value="2v2">2v2</option>
                <option value="1v1">1v1</option>
            </select>
            <label>Limite Máximo de Equipes</label>
            <input type="number" name="max_teams" min="2" max="64" value="8" required>
            <label>Taxa de Inscrição (R$)</label>
            <input type="number" step="0.01" name="entry_fee" min="0" value="50.00" required>
            <label>ID do Organizador</label>
            <input type="number" name="organizer_id" value="1" required>
            <button type="submit">Publicar Torneio</button>
        </form>
    </div>
@endsection