@extends('layout')

@section('title', 'Detalhes da Tarefa')

@section('content')
<h1>Detalhes da Tarefa</h1>

<p><strong>ID:</strong> {{ $tarefa->id }}</p>
<p><strong>Título:</strong> {{ $tarefa->titulo }}</p>
<p>
    <strong>Status:</strong>
    <form action="{{ route('tarefas.toggleConcluida', $tarefa->id) }}" method="POST">
        @csrf
        <input type="checkbox" name="concluida" id="concluida" {{ $tarefa->concluida ? 'checked' : '' }}>
        <label for="concluida">{{ $tarefa->concluida ? 'Concluída' : 'Pendente' }}</label>
        <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
    </form>
</p>

<a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Voltar</a>

@if (session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif
@endsection