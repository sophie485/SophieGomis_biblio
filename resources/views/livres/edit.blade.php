<h1>Modifier livre</h1>

<form method="POST" action="/livres/{{ $livre->id }}">
@csrf

<input name="titre" value="{{ $livre->titre }}">
<input name="auteur" value="{{ $livre->auteur }}">
<input name="annee" value="{{ $livre->annee }}">
<input name="quantite" value="{{ $livre->quantite }}">

<button type="submit">Modifier</button>
</form>