@extends('layouts.app')

@section('title', 'Connexion')

@section('styles')
    @vite('resources/css/login.css')
@endsection

@section('content')
    <section class="wish-login" aria-labelledby="login-title">
        <div class="card wish-login__card">
            <div class="card-body">
                <h1 id="login-title" class="card-title">Connexion</h1>
                <p class="wish-login__intro">
                    Connectez-vous pour proteger votre wishlist.
                </p>

                <form class="wish-login__form" method="POST" action="{{ route('login') }}">
                    @csrf

                    <label class="form-control" for="email">
                        <span class="label-text">Email</span>
                        <input id="email" name="email" type="email" class="input input-bordered"
                            value="{{ old('email') }}" required />
                    </label>
                    @error('email')
                        <p class="text-error">{{ $message }}</p>
                    @enderror

                    <label class="form-control" for="password">
                        <span class="label-text">Mot de passe</span>
                        <input id="password" name="password" type="password" class="input input-bordered" required />
                    </label>
                    @error('password')
                        <p class="text-error">{{ $message }}</p>
                    @enderror

                    <label class="label cursor-pointer justify-start gap-2">
                        <input type="checkbox" name="remember" value="1" class="checkbox" />
                        <span class="label-text">Se souvenir de moi</span>
                    </label>

                    <button class="btn btn-primary" type="submit">
                        Se connecter
                    </button>
                </form>

                <div class="divider"></div>

                <p class="wish-login__demo-title">Compte demo</p>
                <p><strong>Email:</strong> demo@wishflix.com</p>
                <p><strong>Mot de passe:</strong> demo1234</p>

                <a class="link link-primary" href="/">Retour au catalogue</a>
            </div>
        </div>
    </section>
@endsection
