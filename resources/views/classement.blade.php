@extends('layout')

@section('contenu')
    <h1>Classement</h1>
    <p class="doux">1 point par question réussie et par jour : refaire dix fois la même ne rapporte qu’un point.</p>
    @if (session('message'))<p class="juste" role="status">{{ session('message') }}</p>@endif

    <p class="ligne filtres">
        <a class="bouton" href="{{ route('classement') }}" @if (! $total) aria-current="page" @endif>Cette semaine</a>
        <a class="bouton" href="{{ route('classement', ['periode' => 'toujours']) }}" @if ($total) aria-current="page" @endif>Depuis le début</a>
    </p>

    @if ($rangs->isEmpty())
        <p class="carte etroit">Personne n’a encore marqué de point. La première place est à prendre !</p>
    @else
        <ol class="podium">
            @foreach ($rangs->take(20) as $ligne)
                <li @class(['moi' => $ligne->id === $user->id])>
                    <span>{{ [1 => '🥇', 2 => '🥈', 3 => '🥉'][$ligne->rang] ?? $ligne->rang }}</span>
                    <span>{{ $ligne->name }}@if ($ligne->id === $user->id) (vous)@endif</span>
                    <strong>{{ $ligne->points }} pt{{ $ligne->points > 1 ? 's' : '' }}</strong>
                </li>
            @endforeach
        </ol>
        @php($moi = $rangs->firstWhere('id', $user->id))
        @if ($moi && $moi->rang > 20)<p class="grand">Votre place : {{ $moi->rang }}ᵉ avec {{ $moi->points }} points</p>@endif
    @endif

    <form method="post" action="{{ route('profil.classement') }}" class="etroit">
        @csrf @method('put')
        @if ($user->classement)
            <button>Me retirer du classement</button>
        @else
            <p>Pour participer, votre pseudo « {{ $user->name }} » sera visible des autres membres. <a href="{{ route('profil') }}">Le changer</a></p>
            <input type="hidden" name="classement" value="1">
            <button class="principal">Participer au classement</button>
        @endif
    </form>
@endsection
