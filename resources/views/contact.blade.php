@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<h1>Contactez-nous</h1>
<form>
    <label>Nom:</label><input type="text" name="name"><br>
    <label>Email:</label><input type="email" name="email"><br>
    <button type="submit">Envoyer</button>
</form>
@endsection
