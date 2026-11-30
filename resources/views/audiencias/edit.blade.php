@extends('layouts.app')

@section('content')

<div class="mb-3">
    <label for="duracao_minutos" class="form-label">
        Duração da audiência
    </label>

    <input
        type="number"
        name="duracao_minutos"
        id="duracao_minutos"
        class="form-control"
        min="5"
        max="1440"
        step="5"
        value="{{ old('duracao_minutos', $audiencia->duracao_minutos ?? 60) }}"
        required
    >

    @error('duracao_minutos')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
