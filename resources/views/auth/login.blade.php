<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="DexignLab">
    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="shortcut icon" type="image/png" href="/admin/images/favicon.png">
    <link href="/admin/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0">
    <link href="/admin/css/style.css" rel="stylesheet">
</head>
<body class="body h-100">
    <div class="authincation d-flex flex-column flex-lg-row flex-column-fluid">
        <div class="login-aside text-center d-flex flex-column flex-row-auto">
            <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
                <div class="text-center mb-lg-4 mb-2 pt-5 logo">
                    <img src="/admin/images/logo-white.png" alt="">
                </div>
                <h3 class="mb-2 text-white">Welcome back!</h3>
                <p class="mb-4">Manage your portfolio content with ease.</p>
            </div>
            <div class="aside-image position-relative" style="background-image:url(/admin/images/background/pic-2.png);">
                <img class="img1 move-1" src="/admin/images/background/pic3.png" alt="">
                <img class="img2 move-2" src="/admin/images/background/pic4.png" alt="">
                <img class="img3 move-3" src="/admin/images/background/pic5.png" alt="">
            </div>
        </div>
        <div class="container flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
            <div class="d-flex justify-content-center h-100 align-items-center">
                <div class="authincation-content style-2">
                    <div class="row no-gutters">
                        <div class="col-xl-12">
                            <div class="auth-form form-validation">
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="text-center mb-4">
                                        <h3 class="text-center mb-2 text-black">Sign In</h3>
                                        <span>Access your dashboard</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label mb-2 fs-13 label-color font-w500" for="email">Email address</label>
                                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label mb-2 fs-13 label-color font-w500" for="password">Password</label>
                                        <input id="password" type="password" name="password" class="form-control" required>
                                        @error('password')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 d-flex justify-content-between align-items-center">
                                        <div class="form-check">
                                            <input id="remember" type="checkbox" name="remember" class="form-check-input">
                                            <label class="form-check-label" for="remember">Remember me</label>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="/admin/vendor/global/global.min.js"></script>
    <script src="/admin/js/custom.min.js"></script>
    <script src="/admin/js/dlabnav-init.js"></script>
</body>
</html>
