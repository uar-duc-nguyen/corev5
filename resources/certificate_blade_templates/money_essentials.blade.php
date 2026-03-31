@extends('pdf_certificate_layout')

@section('style_content')
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', Georgia, sans-serif;
        }
        h1, h2, h3, h4 {
            font-family: proxima-nova, sans-serif;
            position: absolute;
            width: 100%;
            text-align: center;
            color: #383838;
        }

        h1 {
            font-size: 24px;
        }
        h3 {
            font-size: 14px;
            font-weight: 300;
        }

        .text_container {
            position: absolute;
            width: 100%;
            top: 50pt;
            text-align: center;
        }
        .certificate-date {
            position: absolute;
            top: 432px;
            width: 100%;
        }
        .student-name {
            position: absolute;
            top: 215px;
            text-align: center;
            width: 100%;
        }
        img {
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
            <div class="text_container">
                <div class="student-name">
                    <h1>{{ $cert['userName'] }}</h1>
                </div>
                <div class="certificate-date">
                    <h3>{{ $cert['earnDate'] }}</h3>
                </div>
            </div>
        </div>
    @endforeach
@endsection
