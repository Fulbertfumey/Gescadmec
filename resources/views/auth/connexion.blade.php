@extends('layouts.app')
@section('content')
<div class="container form-connexion">
<h2>Connexion Secrétaire</h2>
@if(session('error')) <p class="error">{{ session('error') }}</p> @endif
<form action="/connexion" method="POST">
@csrf
<label>Email :</label><input type="email" name="email" required>
<label>Mot de passe :</label><input type="password" name="mot_de_passe" required>
<button type="submit" class="btn">Se connecter</button>
</form>
</div>
@endsection
