@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>User Management</h2>
        <button onclick="openModal()" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add User
        </button>
    </div>

    <!-- USER TABLE -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="userTable"></tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL POPUP -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus"></i> Create New User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input id="name" class="form-control" placeholder="Enter full name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input id="email" type="email" class="form-control" placeholder="Enter email address" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input id="password" type="password" class="form-control" placeholder="Enter password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select id="role" class="form-control">
                            <option value="user">Patient</option>
                            <option value="doctor">Doctor</option>
                            <option value="nurse">Nurse</option>
                            <option value="lab">Lab</option>
                            <option value="pharmacist">Pharmacist</option>
                            <option value="receptionist">Receptionist</option>
                            <option value="accountant">Accountant</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" onclick="addUser()" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Create User
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let modalInstance;

function openModal() {
    // Initialize modal if not already done
    if (!modalInstance) {
        const modalElement = document.getElementById('userModal');
        modalInstance = new bootstrap.Modal(modalElement);
    }
    clearForm();
    modalInstance.show();
}

function closeModal() {
    if (modalInstance) {
        modalInstance.hide();
    }
}

function clearForm() {
    document.getElementById("name").value = '';
    document.getElementById("email").value = '';
    document.getElementById("password").value = '';
    document.getElementById("role").value = 'user';
}

function loadUsers() {
    fetch("http://127.0.0.1:8000/api/admin/users")
        .then(res => res.json())
        .then(data => {

            let rows = '';

            data.forEach(user => {
                rows += `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td><span class="badge bg-info">${user.role}</span></td>
                        <td>
                            <button onclick="deleteUser(${user.id})" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                `;
            });

            document.getElementById("userTable").innerHTML = rows;
        });
}

function addUser() {

    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
    const role = document.getElementById("role").value;

    if (!name || !email || !password) {
        alert("Please fill all fields");
        return;
    }

    fetch("http://127.0.0.1:8000/api/admin/users", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            name: name,
            email: email,
            password: password,
            role: role
        })
    })
    .then(res => res.json())
    .then(() => {
        alert("User Created Successfully!");
        loadUsers();
        closeModal();
    })
    .catch(err => {
        alert("Error creating user");
        console.error(err);
    });
}

function deleteUser(id) {
    if (!confirm("Are you sure you want to delete this user?")) {
        return;
    }

    fetch(`http://127.0.0.1:8000/api/admin/users/${id}`, {
        method: "DELETE"
    })
    .then(() => {
        alert("User deleted successfully");
        loadUsers();
    })
    .catch(err => {
        alert("Error deleting user");
        console.error(err);
    });
}

// INITIAL LOAD
loadUsers();
</script>

@endsection