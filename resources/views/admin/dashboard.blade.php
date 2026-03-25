<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between">
        <h3>👑 Admin Dashboard</h3>
        <button onclick="logout()" class="btn btn-danger">Logout</button>
    </div>

    <hr>

    <!-- LEAVE TABLE -->
    <h5>All Leave Requests</h5>

    <table class="table table-bordered" id="leaveTable">
        <thead>
            <tr>
                <th>Leave No</th>
                <th>Employee</th>
                <th>Type</th>
                <th>Date</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Remark</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>

// 🔓 LOGOUT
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

// 📥 LOAD ALL LEAVES
function loadLeaves(){
    $.get('/leave/all', function(data){
        let rows = '';

        data.forEach(l => {
            rows += `
                <tr>
                    <td>${l.leave_no}</td>
                    <td>${l.user.name}</td>
                    <td>${l.leave_type}</td>
                    <td>${l.start_date} to ${l.end_date}</td>
                    <td>${l.reason}</td>
                    <td>
                        <span class="badge bg-${
                            l.status === 'approved' ? 'success' :
                            l.status === 'rejected' ? 'danger' : 'warning'
                        }">
                            ${l.status}
                        </span>
                    </td>
                    <td>${l.admin_remark ?? '-'}</td>
                    <td>
                        ${
                            l.status === 'pending'
                            ? `
                                <button class="btn btn-success btn-sm" onclick="updateStatus(${l.id}, 'approved')">Approve</button>
                                <button class="btn btn-danger btn-sm" onclick="updateStatus(${l.id}, 'rejected')">Reject</button>
                              `
                            : 'Done'
                        }
                    </td>
                </tr>
            `;
        });

        $('#leaveTable tbody').html(rows);
    });
}

// 🔄 UPDATE STATUS
function updateStatus(id, status){
    let remark = prompt("Enter remark");

    $.ajax({
        url: `/leave/update/${id}`,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            status: status,
            remark: remark
        },
        success: function(res){
            alert(res.message);
            loadLeaves();
        }
    });
}

// 🚀 LOAD DATA
loadLeaves();

</script>

</body>
</html>