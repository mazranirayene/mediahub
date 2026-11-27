@extends('layouts.app')

@section('titre', 'Contenus')

@section('contenu')
    <div class="contenus-entete">
        <h1>Contenus multimédias</h1>
        @auth
            <a class="categories-bouton categories-bouton-principal" href="{{ route('contenus.create') }}">
                + Ajouter un contenu
            </a>
        @endauth
    </div>

    <div class="contenus-grille">
        @forelse ($publications as $publication)
            <x-carte titre="{{ $publication->titre }}" :publication="$publication">
                <p class="contenu-meta">
                    Catégorie : {{ $publication->categorie->nom }} —
                    Par {{ $publication->auteur->name }} —
                    {{ $publication->created_at->format('d/m/Y') }}
                </p>

                @if (auth()->user()?->can('update', $publication) || auth()->user()?->can('delete', $publication))
                    <div class="contenus-actions">
                        @can('update', $publication)
                            <a href="{{ route('contenus.edit', $publication) }}">Modifier</a>
                        @endcan

                        @can('delete', $publication)
                            <form method="POST" action="{{ route('contenus.destroy', $publication) }}"
                                onsubmit="return confirm('Supprimer la publication « {{ $publication->titre }} » ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        @endcan
                    </div>
                @endif
            </x-carte>
        @empty
            <p class="contenus-vide">Aucun contenu disponible pour le moment.</p>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pagination">
        {{ $publications->links() }}
    </div>
@endsection