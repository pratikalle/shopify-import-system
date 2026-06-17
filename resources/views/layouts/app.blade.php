<!DOCTYPE html>
<html>

<head>

    <title>Shopify Import System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            Shopify Import System
        </a>

        <div class="navbar-nav">

            <a class="nav-link"
               href="{{ url('/') }}">
                Upload CSV
            </a>

            <a class="nav-link"
               href="{{ url('/dashboard') }}">
                Dashboard
            </a>

        </div>

    </div>

</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>

</html>