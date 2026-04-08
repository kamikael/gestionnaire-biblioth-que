@extends('layouts.app')

@section('title', 'Editer un livre')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Editer le livre</h1>
        <p class="text-muted mb-0">Mettez a jour les informations du livre selectionne.</p>
    </div>

    <div class="content-card bg-white p-4">
        <form action="{{ route('livres.update', $livre) }}" method="POST">
            @method('PUT')
            @php($submitLabel = 'Mettre a jour')
            @include('livres._form')
        </form>
    </div>
@endsection
