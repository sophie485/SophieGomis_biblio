<!DOCTYPE html>
<html>
<head>
    <title>Mes emprunts</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .btn {
            padding: 6px 10px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-danger {
            background: red;
        }
    </style>
</head>
<body>

<h1>📚 Mes emprunts</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if($emprunts->isEmpty())
    <p>Aucun emprunt pour le moment.</p>
@endif

@foreach($emprunts as $emprunt)
    <div class="card">
        <h3>{{ $emprunt->livre->titre ?? 'Livre' }}</h3>

        <p>
            📅 Emprunt : {{ $emprunt->date_emprunt }} <br>
            📅 Retour prévu : {{ $emprunt->date_retour_prevue }} <br>
            🔁 Statut : 
            @if($emprunt->retourne)
                ✔ Retourné
            @else
                ❌ En cours
            @endif
        </p>

        @if(!$emprunt->retourne)
            <form method="POST" action="/emprunts/{{ $emprunt->id }}/retour">
                @csrf
                <button class="btn btn-danger">Marquer comme retourné</button>
            </form>
        @endif
    </div>
@endforeach

</body>
</html>