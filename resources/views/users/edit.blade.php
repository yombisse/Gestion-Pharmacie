@extends('layout.app')
@section('title', 'Modifier un utilisateur')

@section('content')
<h2>Modifier un utilisateur</h2>

@if($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('users.update', $user) }}" method="POST" class="mt-4">
    @csrf
    @method('PUT')
    <div class="row mb-3">
        <div class="col">
            <label for="name" class="form-label">Nom <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="col">
            <label for="firstname" class="form-label">Prénom <span class="text-danger">*</span></label>
            <input type="text" name="firstname" id="firstname" class="form-control" value="{{ old('firstname', $user->firstname) }}" required>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="col">
            <label for="password" class="form-label">Mot de passe <small class="text-muted">(laisser vide pour ne pas changer)</small></label>
            <input type="password" name="password" id="password" class="form-control">
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="role" class="form-label">Rôle <span class="text-danger">*</span></label>
            <select name="role" id="role" class="form-select" required>
                <option value="">-- Choisir un rôle --</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" {{ old('role', $user->roles->pluck('name')->first()) === $role ? 'selected' : '' }}>{{ $role }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-pencil-square"></i> Mettre à jour
    </button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
