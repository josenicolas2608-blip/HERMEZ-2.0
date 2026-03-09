@extends('layouts.dashboard')

@section('title', 'Iniciar Sesión')

@section('content')
<div style="max-width: 400px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <h2 style="text-align:center; margin-bottom: 20px;">Iniciar Sesión</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <ul style="padding-left: 15px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div style="margin-bottom: 15px;">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required
                style="width: 100%; padding: 8px; border-radius: 4px; border:1px solid #ccc;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required
                style="width: 100%; padding: 8px; border-radius: 4px; border:1px solid #ccc;">
        </div>

        <button type="submit"
            style="width: 100%; padding: 10px; background-color: #2c3e50; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Iniciar Sesión
        </button>
    </form>

    <p style="margin-top: 10px; text-align: center;">
        ¿No tienes cuenta? <a href="{{ url('/register') }}">Regístrate aquí</a>
    </p>
</div>
@endsection
