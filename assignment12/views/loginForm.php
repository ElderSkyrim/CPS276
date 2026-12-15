<!DOCTYPE html>
<html>
<head>

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card">

                <div class="card-header">
                    Login
                </div>

                <div class="card-body">

                    <form id="loginForm">

                        <div class="mb-3">

                            <label>Email</label>

                            <input
                                type="text"
                                id="email"
                                class="form-control">

                            <div id="error_email"
                                 class="text-danger"></div>

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input
                                type="password"
                                id="password"
                                class="form-control">

                            <div id="error_password"
                                 class="text-danger"></div>

                        </div>

                        <button
                            class="btn btn-primary"
                            type="submit">

                            Login

                        </button>

                    </form>

                    <div id="acknowledgment"
                         class="mt-3"></div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="js/loginForm.js"></script>

</body>
</html>