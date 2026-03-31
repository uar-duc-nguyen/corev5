<style>
    .container {
        width: 100%;
        height: 100%;
        position: relative;
        background-repeat: no-repeat;
        text-align: center;
        vertical-align: middle;
        page-break-after: avoid;
        page-break-inside: avoid;
    }

    .wrapper {
        display: inline-block;
        width: 100%;
        height: 100%;
    }

    img {
        width: 100%;
        height: 100%;
    }

    h1, h2 {
        font-family: 'Arial', Georgia, sans-serif;
    }

    .user-name-container {
        position: absolute;
        top: {{ $userNameTop }}px;
        left: {{ $userNameLeft }}px;
        width: 100%;
        text-align: right;
    }

    .earn-date-container {
        position: absolute;
        top: {{ $earnDateTop }}px;
        left: {{ $userNameLeft }}px;
        width: 100%;
        text-align: right;
    }
</style>