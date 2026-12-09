@extends('layouts.app')

@section('title', 'Página não encontrada')

@section('content')
    <section class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">404</span>
        <h1>Página não encontrada</h1>
        <p>O endereço solicitado não existe ou o recurso já não está disponível.</p>
        <a href="{{ route('home') }}" class="btn btn-outline">Voltar ao início</a>
    </section>
@endsection
