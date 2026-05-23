<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Bibliothèque
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @foreach($livres as $livre)
                <div style="padding:10px; border:1px solid #ccc; margin-bottom:10px;">
                    <h3>{{ $livre->titre }}</h3>
                    <p>{{ $livre->auteur }}</p>

                    <form method="POST" action="/emprunts">
                        @csrf
                        <input type="hidden" name="livre_id" value="{{ $livre->id }}">
                        <button type="submit">
                            Emprunter
                        </button>
                    </form>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>