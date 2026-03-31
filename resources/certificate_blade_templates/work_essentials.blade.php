@extends('pdf_certificate_layout')

@section('style_content')
<style>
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
            font-size: 28px;
            font-weight: 300;
        }
        h3 {
            font-size: 14px;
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
        .text_container {
            position: absolute;
            width: 100%;
            top: 65pt;
            text-align: center;
        }
        .text-normal {
            font-size: 12pt;
        }
        .text-light {
            font-weight: 100 !important;
        }
        .certificate-date {
            font-size: 9pt;
            margin-bottom: 6pt !important;
        }
        .successfully-completing-text-size {
            font-size: 12pt;
            line-height: 12pt;
            margin-bottom: 10px;
        }
        .including-subjects-text-size {
            font-size: 13pt;
            font-family: proxima-nova, sans-serif;
            margin-bottom: 0pt;
        }
        .unit-name-wrapper {
            width: 40%;
            margin: 0 auto !important;
            line-height: 14pt;
            font-size: 9pt;
            font-family: proxima-nova, sans-serif;
        }
        .unit-name {
            text-align: left;
            margin: 0;
            padding: 0 0 0 40%;
        }
        img {
            width: inherit;
            top: 0;
        }
        body {
            margin: 0;
            padding: 0;
            line-height: 40px;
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
        .background-container {
            text-align: center;
            width: 100%;
            height: 100%;
            top: 0;
            margin: auto;
            display: block;
            position: absolute;
        }
        .container {
            width: 100%;
            position: relative;
            background-repeat: no-repeat;
            text-align: center;
            page-break-after: always;
            height: 17.2cm;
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
                    {{ $cert['earnDate'] }}
                </h3>
            </div>
        </div>
    @endforeach
@endsection
