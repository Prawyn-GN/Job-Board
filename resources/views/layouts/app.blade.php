<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- CSRF token for JavaScript requests -->
     <meta name="csrf-token" content="{{csrf_token() }}">
    <title>HireLoop</title>

    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="{{ asset('js/afficher-annonce.js') }}"></script>
    <script type="module" src="{{ asset('js/creer-annonce.js') }}"></script>
    <script type="module" src="{{ asset('js/postuler-annonce.js') }}"></script>
</head>

<body class="d-flex flex-column min-vh-100">

    @include("partials.header")

    <main class="flex-grow-1 bg-body-tertiary">
        @yield("content")
    </main>

    @include("partials.footer")
    
</body>

</html>