<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2>
                Selamat Datang,
                {{ Auth::user()->name }}
            </h2>

            <hr>

            <p>Dashboard Admin Portofolio</p>

            <div class="row mt-4">

                <div class="col-md-4 mb-3">
                    <a href="{{ route('projects.index') }}"
                       class="btn btn-primary w-100">
                        Kelola Project
                    </a>
                </div>

                <div class="col-md-4 mb-3">
                    <a href="{{ route('home') }}"
                       class="btn btn-success w-100">
                        Lihat Portofolio
                    </a>
                </div>

                <div class="col-md-4 mb-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button class="btn btn-danger w-100">
                            Logout
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>