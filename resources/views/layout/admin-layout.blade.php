<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard Admin</title>
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> --}}
        <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
</head>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div>


                </div>
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">


                                <nav class="navbar navbar-expand-lg bg-body-tertiary">
                                    <div class="container-fluid">
                                        <a class="navbar-brand" href="#">Admin</a>
                                        <button class="navbar-toggler"
                                            type="button" data-bs-toggle="collapse"
                                            data-bs-target="#navbarSupportedContent"
                                            aria-controls="navbarSupportedContent" aria-expanded="false"
                                            aria-label="Toggle navigation">
                                            <span class="navbar-toggler-icon"></span>
                                            </button>
                                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" aria-current="page"
                                                            href="{{ Route('admin.dashboard.index') }}">Home</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link active" aria-current="page"
                                                            href="{{ Route('admin.event.index') }}">Event</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link active" aria-current="page"
                                                            href="{{ Route('admin.coupon.index') }}">Coupon</a>
                                                    </li>


                                                </ul>

                                            </div>
                                            <div class="col d-flex justify-content-end">
                                                <a href="{{ route('logout') }}"
                                                    class="btn btn-md btn-primary">Logout</a>
                                            </div>
                                    </div>
                                </nav>

                                @yield('content')
</body>

</html>
