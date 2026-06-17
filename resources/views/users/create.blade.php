@extends('layout.app')
@section('title', 'Ajouter un utilisateur')

@section('content')
<h2>Ajouter un utilisateur</h2>

@if($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('users.store') }}" method="POST" class="mt-4">
    @csrf
    <div class="row mb-3">
        <div class="col">
            <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="col">
            <label for="firstname" class="form-label">Prénom <span class="text-danger">*</span></label>
            <input type="text" name="firstname" id="firstname" class="form-control" value="{{ old('firstname') }}" required>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="col">
            <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="role" class="form-label">Rôle <span class="text-danger">*</span></label>
            <select name="role" id="role" class="form-select" required>
                <option value="">-- Choisir un rôle --</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ $role }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-success">
        <i class="bi bi-check-circle"></i> Enregistrer
    </button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
