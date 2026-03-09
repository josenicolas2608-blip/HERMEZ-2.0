@extends('layouts.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Estado de Saturación de Líneas</h2>

    <ul>
        @foreach($alertas as $alerta)
            <li>{{ $alerta }}</li>
        @endforeach
    </ul>
</div>
@endsection
