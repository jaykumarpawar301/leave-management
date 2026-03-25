<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<input type="email" id="email" placeholder="Email">
<input type="password" id="password" placeholder="Password">
<button onclick="login()">Login</button>

<p id="error"></p>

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
                $('#error').text(res.message);
            }
        }
    });
}
</script>