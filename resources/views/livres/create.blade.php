@extends('layouts.app')

@section('title', 'Creer un livre')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Creer un livre</h1>
        <p class="text-muted mb-0">Ajoutez un nouveau livre au catalogue.</p>
    </div>

    <div class="content-card bg-white p-4">
        <form action="{{ route('livres.store') }}" method="POST">
            @php($submitLabel = 'Enregistrer')
            @include('livres._form')
        </form>
    </div>
@endsection
