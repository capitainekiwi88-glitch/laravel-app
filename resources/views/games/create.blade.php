@extends('layouts.app')

@section('title', 'Créer un jeu')

@section('content')
        <div class="card-body gap-6">
            <h1 class="card-title text-2xl">Créer un jeu</h1>

            <form method="POST" action="{{ route('games.store') }}" class="flex flex-col gap-5">
                @csrf

                {{-- Titre --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Titre</legend>
                    <input id="title" type="text" name="title" value="{{ old('title') }}"
                        class="input w-full @error('title') input-error @enderror">
                    @error('title')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Synopsis --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Synopsis</legend>
                    <textarea id="synopsis" name="synopsis" rows="4"
                        class="textarea w-full @error('synopsis') textarea-error @enderror">{{ old('synopsis') }}</textarea>
                    @error('synopsis')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Champs courts sur deux colonnes --}}
                <div class="grid gap-5 md:grid-cols-2">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Année de sortie</legend>
                        <input id="release_year" type="number" name="release_year" value="{{ old('release_year') }}"
                            class="input w-full @error('release_year') input-error @enderror">
                        @error('release_year')
                            <p class="label text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Note (sur 5)</legend>
                        <input id="rating" type="number" name="rating" step="0.1" value="{{ old('rating') }}"
                            class="input w-full @error('rating') input-error @enderror">
                        @error('rating')
                            <p class="label text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Temps de jeu (heures)</legend>
                        <input id="playtime_hours" type="number" name="playtime_hours" value="{{ old('playtime_hours') }}"
                            class="input w-full @error('playtime_hours') input-error @enderror">
                        @error('playtime_hours')
                            <p class="label text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Statut</legend>
                        <select id="status" name="status"
                            class="select w-full @error('status') select-error @enderror">
                            <option value="released" @selected(old('status') === 'released')>Disponible</option>
                            <option value="upcoming" @selected(old('status') === 'upcoming')>Bientôt</option>
                            <option value="early_access" @selected(old('status') === 'early_access')>Accès anticipé</option>
                        </select>
                        @error('status')
                            <p class="label text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Catégorie</legend>
                        <select id="category_id" name="category_id"
                            class="select w-full @error('category_id') select-error @enderror">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="label text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Image de couverture (URL)</legend>
                        <input id="cover_url" type="text" name="cover_url" value="{{ old('cover_url') }}"
                            class="input w-full @error('cover_url') input-error @enderror">
                        @error('cover_url')
                            <p class="label text-error">{{ $message }}</p>
                        @enderror
                    </fieldset>
                </div>

                {{-- Plateformes --}}
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Plateformes</legend>
                    <div class="flex flex-wrap gap-x-6 gap-y-3">
                        @foreach ($platforms as $platform)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="platform_ids[]" value="{{ $platform->id }}"
                                    class="checkbox checkbox-sm"
                                    @checked(in_array($platform->id, old('platform_ids', [])))>
                                <span>{{ $platform->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('platform_ids')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- À la une --}}
                <fieldset class="fieldset">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="featured" value="0">
                        <input id="featured" type="checkbox" name="featured" value="1"
                            class="toggle toggle-primary" @checked(old('featured') == '1')>
                        <span>À la une</span>
                    </label>
                    @error('featured')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Actions --}}
                <div class="card-actions justify-end">
                    <a href="{{ route('home') }}" class="btn btn-ghost">Annuler</a>
                    <button type="submit" class="btn btn-primary">Créer le jeu</button>
                </div>
            </form>
        </div>
   
@endsection