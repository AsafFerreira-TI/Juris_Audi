@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">

<div class="container mt-4">


    @include('partials.alerts')


    <form action="{{ route('login') }}" method="POST" class="form-processo">

    <h1>Entrar</h1>
        @csrf

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input
                type="email"
                name="email_advg"
                class="form-control"
                value="{{ old('email_advg') }}"
                required
            >
            @error('email_advg')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- Senha --}}
        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input
                type="password"
                name="password"
                class="form-control"
                required
            >
            @error('password')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>


        <button class="btn btn-primary" type="submit">
            Entrar
        </button>

        <a href="{{ route('register') }}" class="btn btn-secondary">
            Criar conta
        </a>
    </form>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toast = document.getElementById('app-toast');

        if (toast) {
            setTimeout(function () {
                toast.style.transition = 'opacity .3s ease';
                toast.style.opacity = '0';

                setTimeout(function () {
                    toast.remove();
                }, 300);
            }, 5000);
        }
    });
</script>
@endsection
