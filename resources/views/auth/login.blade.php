<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">

        <div class="card shadow">
            <div class="card-header text-center">
                <h4>Login</h4>
            </div>

            <div class="card-body">

                <div id="error" class="alert alert-danger d-none"></div>

                <input type="email" id="email" class="form-control mb-2" placeholder="Email">
                <input type="password" id="password" class="form-control mb-2" placeholder="Password">

                <button onclick="login()" class="btn btn-primary w-100">Login</button>
                <div class="text-center mt-3">
                <a href="/register" class="btn btn-secondary w-100">Register</a>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
function login(){
    $.ajax({
        url: "/login",
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            email: $('#email').val(),
            password: $('#password').val()
        },
        success: function(res){
            if(res.status){
                window.location.href = res.redirect;
            } else {
                $('#error').removeClass('d-none').text(res.message);
            }
        }
    });
}
</script>

</body>
</html>