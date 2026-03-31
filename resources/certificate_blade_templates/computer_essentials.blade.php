@extends('pdf_certificate_layout')

@section('style_content')
    <style>
        body {
            margin: 0;
        }
        .container {
            position: relative;
            text-align: center;
            page-break-after: always;
            height: 17.2cm;
        }

        h1, h2, h3 {
            font-family: proxima-nova, sans-serif;
            position: absolute;
            width: 100%;
            text-align: center;
            color: #383838;
        }

        h1 {
            font-size: 24px;
        }

        h2 {
            font-size: 18px;
            font-weight: 300;
        }

        h3 {
            font-size: 14px;
            font-weight: 300;
        }

        h4.level {
            font-size: 12px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
        }

        .user-name-container {
            position: absolute;
            top: {{ $userNameTop }}px;
            text-align: center;
            width: 100%;
        }

        .earn-date-container {
            position: absolute;
            top: {{ $earnDateTop }}px;
            width: 100%;
        }

        .level-container {
            position: absolute;
            top: {{ $levelTop }}px;
            width: 100%;
            visibility: {{ $levelVisibility }}
        }
        .background-container {
            text-align: center;
            width: 100%;
            height: 100%;
            margin: auto;
            position: absolute;
        }
        .background-container img {
            height: 100%;
            width: auto;
            display: block;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
        }
    </style>
@endsection

@section('body_content')
    @foreach ($certs as $cert)
            <div class="container">
            <div class="background-container">
                <img src="{{ $cert['backgroundImage'] }}">
            </div>
            <div class="user-name-container">
                <h1>
                    {{ $cert['userName'] }}
                </h1>
            </div>
            <div class="earn-date-container">
                <h3>
                    {{ !empty($earnDatePrefix) ? $earnDatePrefix : null }}{{ $cert['earnDate'] }}
                </h3>
            </div>

            @if (!empty($cert['extraData']['completion_level']))
                <div class="level-container">
                    <h4 class="level">
                        {{ $cert['extraData']['completion_level'] }}
                    </h4>
                </div>
            @endif
        </div>
    @endforeach
@endsection
