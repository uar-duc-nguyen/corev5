@extends('pdf_certificate_layout')

@section('style_content')
    @include('partials.shared-styles', ['userNameTop' => $userNameTop, 'userNameLeft' => $userNameLeft, 'earnDateTop' => $earnDateTop, 'userNameLeft' => $userNameLeft])
@endsection

@section('body_content')
    @foreach ($certs as $cert)
        @include('partials.certificate-content', ['cert' => $cert])
    @endforeach
@endsection