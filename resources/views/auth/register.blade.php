<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">

        <div class="card shadow">
            <div class="card-header text-center">
                <h4>Register</h4>
            </div>

            <div class="card-body">

                <div id="error" class="alert alert-danger d-none"></div>
                <div id="success" class="alert alert-success d-none"></div>

                <input type="text" id="name" class="form-control mb-2" placeholder="Name">
                <input type="email" id="email" class="form-control mb-2" placeholder="Email">
                <input type="password" id="password" class="form-control mb-2" placeholder="Password">

                <button onclick="register()" class="btn btn-success w-100">Register</button>

                <div class="text-center mt-3">
                    <a href="/login">Already have account? Login</a>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
function register(){
    $.ajax({
        url: "/register",
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            name: $('#name').val(),
            email: $('#email').val(),
            password: $('#password').val()
        },
        success: function(res){
            if(res.status){
                $('#success').removeClass('d-none').text(res.message);
                $('#error').addClass('d-none');

                setTimeout(() => {
                    window.location.href = "/login";
                }, 1500);
            }
        },
        error: function(xhr){
            let errors = xhr.responseJSON.errors;
            let msg = "";

            Object.values(errors).forEach(e => {
                msg += e[0] + "<br>";
            });

            $('#error').removeClass('d-none').html(msg);
        }
    });
}
</script>

</body>
</html>