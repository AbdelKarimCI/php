@extends('app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-default">
                    <div class="panel-heading">Vérification de l'adresse e-mail</div>

                    <div class="panel-body">
                        @if (session('resent'))
                            <div class="alert alert-success" role="alert">
                                Un nouveau lien de vérification vous a été envoyé.
                            </div>
                        @endif

                        <p>Avant de continuer, merci de vérifier votre boîte mail pour valider votre adresse.</p>
                        <p>Si vous n'avez pas reçu l'e-mail, cliquez ci-dessous pour en demander un nouveau.</p>

                        <form class="form-inline" method="POST" action="{{ route('verification.resend') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                Renvoyer l'e-mail de vérification
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
