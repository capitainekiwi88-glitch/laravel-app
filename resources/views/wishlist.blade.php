@extends('layouts.app')

@section('title', 'Ma wishlist')

@section('content')
    <section class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">Ma wishlist</h1>

        @forelse ($games as $game)
            @if ($loop->first)
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @endif

            <article class="card bg-base-100 shadow">
                <figure>
                    <img src="{{ $game->cover_url }}" alt="Couverture de {{ $game->title }}" />
                </figure>
                <div class="card-body">
                    <h2 class="card-title">
                        <a href="{{ route('games.show', $game) }}">{{ $game->title }}</a>
                    </h2>
                    <div class="flex flex-wrap gap-2">
                        <span class="badge badge-primary">{{ $game->category->name }}</span>
                        <span class="badge badge-ghost">{{ $game->platforms->pluck('name')->join(', ') }}</span>
                    </div>
                    <div class="card-actions justify-end">
                        <form method="POST" action="{{ route('wishlist.destroy', $game) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-secondary">Retirer</button>
                        </form>
                    </div>
                </div>
            </article>

            @if ($loop->last)
                </div>
            @endif
        @empty
            <div role="alert" class="alert alert-info">
                <span>Votre wishlist est vide.</span>
                <a href="{{ route('home') }}" class="btn btn-sm btn-primary">Parcourir le catalogue</a>
            </div>
        @endforelse
    </section>
@endsection