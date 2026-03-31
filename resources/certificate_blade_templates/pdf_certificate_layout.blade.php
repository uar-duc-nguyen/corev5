<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="language" content="en" />
        <title>{{ $description }}</title>
        <meta name="description" content="{{ $description }}" />
        <meta name="author" content="" />       

        <style>
            @page { 
                size: {{ $pageSettings['size'] }} {{ $pageSettings['orientation'] }};
                margin: {{ $pageSettings['margin'] }};
            }

            * {
                -moz-box-sizing: border-box;
                box-sizing: border-box;
                page-break-after: avoid;
                page-break-inside: avoid;
            }

            html, body {
                width: 100%;
                height: 100%;
                margin: 0 !important;
                padding: 0 !important;
                overflow: hidden;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                page-break-after: avoid;
                page-break-inside: avoid;
            }
        </style>
        @yield('style_content')
    </head>

    <body>
        @yield('body_content')
    </body>
</html>
