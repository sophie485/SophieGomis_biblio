<!DOCTYPE html>
<html>
<head>
    <title>Emprunter un livre</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }

        button {
            background: black;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        button:hover {
            background: #333;
        }
    </style>
</head>
<body>

<h2>📚 Emprunter un livre</h2>

<div class="box">

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <form method="POST" action="/emprunts">
        @csrf

        <label>Livre :</label>
        <select name="livre_id" required>
            <option value="">-- Choisir un livre --</option>

            @foreach($livres as $livre)
                <option value="{{ $livre->id }}"
                    {{ $selectedLivre == $livre->id ? 'selected' : '' }}>
                    {{ $livre->titre }}
                </option>
            @endforeach

        </select>

        <button type="submit">📚 Emprunter</button>
    </form>

</div>

</body>
</html>