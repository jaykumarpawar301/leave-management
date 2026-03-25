<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>

    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between">
        <h3>Welcome {{ auth()->user()->name }}</h3>
        <button onclick="logout()" class="btn btn-danger">Logout</button>
    </div>

    <hr>

    <!-- APPLY LEAVE BUTTON -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#leaveModal">
        Apply Leave
    </button>

    <!-- LEAVE TABLE -->
    <h5>My Leaves</h5>
    <table class="table table-bordered" id="myLeaveTable">
        <thead>
            <tr>
                <th>Leave No</th>
                <th>Type</th>
                <th>Date</th>
                <th>Status</th>
                <th>Admin Remark</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

</div>

<!-- MODAL -->
<div class="modal fade" id="leaveModal">
    <div class="modal-dialog">
        <div class="modal-content p-3">

            <h5>Apply Leave</h5>

            <select id="leave_type" class="form-control mb-2">
                <option value="casual">Casual</option>
                <option value="sick">Sick</option>
                <option value="paid">Paid</option>
            </select>

            <input type="date" id="start_date" class="form-control mb-2">
            <input type="date" id="end_date" class="form-control mb-2">

            <textarea id="reason" class="form-control mb-2" placeholder="Reason"></textarea>

<button onclick="applyLeave()" class="btn btn-success">Submit</button>
        </div>
    </div>
</div>

<!-- JS -->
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

// 📥 LOAD LEAVES
function loadMyLeaves(){
    $.get('/leave/my', function(data){
         console.log(data); 
        let rows = '';

        data.forEach(l => {
            rows += `
                <tr>
                    <td>${l.leave_no}</td>
                    <td>${l.leave_type}</td>
                    <td>${l.start_date} to ${l.end_date}</td>
                    <td>
                        <span class="badge bg-${
                            l.status === 'approved' ? 'success' :
                            l.status === 'rejected' ? 'danger' : 'warning'
                        }">
                            ${l.status}
                        </span>
                    </td>
                    <td>${l.admin_remark ?? '-'}</td>
                </tr>
            `;
        });

        $('#myLeaveTable tbody').html(rows);
    });
}

// 📝 APPLY LEAVE

function applyLeave(){
    $.ajax({
        url: "/leave/apply",
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: {
            leave_type: $('#leave_type').val(),
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            reason: $('#reason').val()
        },
        success: function(res){
            if(res.status){
                alert("Leave Applied Successfully");
                loadMyLeaves(); // 🔥 refresh table
            }
        }
    });
}
loadMyLeaves();
</script>

</body>
</html>