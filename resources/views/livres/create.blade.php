<h1>Ajouter un livre</h1>

<form method="POST" action="/livres">
@csrf

<input name="titre" placeholder="Titre">
<input name="auteur" placeholder="Auteur">
<input name="annee" placeholder="Année">
<input name="quantite" placeholder="Quantité">

<button type="submit">Ajouter</button>
</form>