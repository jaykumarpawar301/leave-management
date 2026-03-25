<button onclick="logout()">Logout</button>

<script>
function logout(){
    $.ajax({
        url: "/logout",
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res){
            if(res.status){
                window.location.href = "/login";
            }
        }
    });
}
</script>