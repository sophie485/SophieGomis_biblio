<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bibliothèque</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            padding: 40px;
            margin: 0;
        }

        h1{
            text-align: center;
            margin-bottom: 20px;
            color: #111827;
        }

        .top{
            text-align: center;
            margin-bottom: 30px;
        }

        .add-btn{
            background: black;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .search-box{
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
        }

        .search-box form{
            display: flex;
            gap: 10px;
        }

        .search-box input{
            width: 320px;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .search-box button{
            background: black;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .container{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
            gap: 25px;
        }

        .card{
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 12px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-5px);
        }

        .card h3{
            margin: 0 0 10px;
            color: #111827;
            font-size: 28px;
        }

        .card p{
            color: #6b7280;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .buttons{
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn{
            padding: 10px 15px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .edit{
            background: #2563eb;
        }

        .delete{
            background: #dc2626;
        }

        .borrow{
            background: #16a34a;
        }
    </style>

</head>
<body>

    <h1>📚 Ma Bibliothèque</h1>

    <div class="top">
        <a href="/livres/create" class="add-btn">
            + Ajouter un livre
        </a>
    </div>

    <!-- 🔍 Recherche -->
    <div class="search-box">

        <form action="/livres" method="GET">

            <input type="text"
                   name="search"
                   placeholder="Rechercher un livre..."
                   value="{{ $search ?? '' }}">

            <button type="submit">
                Rechercher
            </button>

        </form>

    </div>

    <!-- 📚 Liste des livres -->
    <div class="container">

        @foreach($livres as $livre)

            <div class="card">

                <h3>{{ $livre->titre }}</h3>

                <p>
                    {{ $livre->auteur }} - {{ $livre->annee }}
                </p>

                <div class="buttons">

                    <!-- ✏️ Modifier -->
                    <a href="/livres/{{ $livre->id }}/edit"
                       class="btn edit">
                        Modifier
                    </a>

                    <!-- 🗑️ Supprimer (CORRIGÉ) -->
                    <form method="POST"
                          action="/livres/{{ $livre->id }}"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn delete">
                            Supprimer
                        </button>

                    </form>

                    <!-- 📚 Emprunter -->
                    <a href="/emprunts/create?livre_id={{ $livre->id }}"
                       class="btn borrow">
                        📚 Emprunter
                    </a>

                </div>

            </div>

        @endforeach

    </div>

</body>
</html>