    @extends('layouts.admin')

    @section('title', 'Admin — Departments')

    @push('styles')
    <style>
        .btn-main-2 {
            background: #2563eb;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
        }
        .btn-main-2:hover {
            background: #1d4ed8;
            color: white;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
    </style>
    @endpush

    @section('content')
    <section class="section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Departments</h2>
                <button class="btn btn-main-2" data-bs-toggle="modal" data-bs-target="#departmentModal" onclick="openCreateModal()">New Department</button>
            </div>

            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="departmentsTable">
                            <thead>
                                <tr>
                                    <th style="width: 60px">ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th style="width: 160px">Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="departmentModal" tabindex="-1" role="dialog" aria-labelledby="departmentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="departmentModalLabel">Create Department</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form id="departmentForm">
                <div class="form-group">
                    <label for="deptName">Name</label>
                    <input type="text" class="form-control" id="deptName" name="deptName" required>
                </div>
                <div class="form-group">
                    <label for="deptDescription">Description</label>
                    <textarea class="form-control" id="deptDescription" name="deptDescription" rows="3"></textarea>
                </div>
                <div class="form-group mt-3">
                    <label>Status</label>
                    <select id="deptStatus" name="deptStatus" class="form-control" required>
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-main-2" onclick="submitDepartment()">Save</button>
        </div>
        </div>
    </div>
    </div>
    @endsection

    @section('scripts')
    <script>
    // Set the API token from Laravel session
    window.AUTH_TOKEN = "{{ session('api_token') }}";
    </script>
    <script src="{{ asset('novena/js/api.js') }}"></script>
    <script>

    let editingId = null;
    const form = document.getElementById('departmentForm');
    let modal = null;
    const tbody = document.querySelector('#departmentsTable tbody');

    document.addEventListener('DOMContentLoaded', function() {
        modal = new bootstrap.Modal(document.getElementById('departmentModal'));
        loadDepartments();
    });

    function openCreateModal(){
        editingId = null;
        form.reset();
        document.getElementById('departmentModalLabel').textContent = 'Create Department';
    }

    function openEditModal(d){
        editingId = d.id;
        form.deptName.value = d.name ?? '';
        form.deptDescription.value = d.description ?? '';
        form.deptStatus.value = d.status ?? '';
        document.getElementById('departmentModalLabel').textContent = 'Edit Department';
        modal.show();
    }

    async function submitDepartment(){
        const { deptName, deptDescription, deptStatus } = form;
        if(!deptName.value.trim()) {
            alert('Name is required');
            return;
        }
        if(!deptStatus.value) {
            alert('Status is required');
            return;
        }

        const payload = {
            name: deptName.value.trim(),
            description: deptDescription.value.trim(),
            status: deptStatus.value
        };

        try{
            const response = await apiRequest(
                editingId ? `/admin/departments/${editingId}` : '/admin/departments',
                {
                    method: editingId ? 'PUT' : 'POST',
                    body: JSON.stringify(payload)
                }
            );
            
            // Show success message
            if(response.status || response.message) {
                alert(response.message || 'Department saved successfully');
            }
            
            modal.hide();
            loadDepartments();
        }catch(e){ 
            console.error('Error:', e);
            alert(e.message || 'Operation failed'); 
        }
    }

    async function deleteDepartment(id){
        if(!confirm('Delete this department?')) return;
        try{
            const response = await apiRequest(`/admin/departments/${id}`, { method:'DELETE' });
            alert(response.message || 'Department deleted successfully');
            loadDepartments();
        }catch(e){ 
            console.error('Error:', e);
            alert(e.message || 'Delete failed'); 
        }
    }

    function renderRows(items=[]){
        if(!items || items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No departments found</td></tr>';
            return;
        }
        
        tbody.innerHTML = items.map(d=>`
            <tr>
                <td>${d.id ?? ''}</td>
                <td>${d.name ?? ''}</td>
                <td>${d.description ?? ''}</td>
                <td><span class="badge bg-${d.status === 'active' ? 'success' : 'secondary'}">${d.status ?? ''}</span></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-2"
                        onclick='openEditModal(${JSON.stringify(d)})'>Edit</button>
                    <button class="btn btn-sm btn-outline-danger"
                        onclick="deleteDepartment(${d.id})">Delete</button>
                </td>
            </tr>
        `).join('');
    }

    async function loadDepartments(){
        try{
            const response = await apiRequest('/admin/departments');
            console.log('Departments response:', response);
            
            // Handle paginated response
            if(response.data && Array.isArray(response.data)) {
                renderRows(response.data);
            } else if(Array.isArray(response)) {
                renderRows(response);
            } else {
                renderRows([]);
            }
        }catch(e){ 
            console.error('Load error:', e);
            renderRows([]); 
        }
    }

    </script>
    @endsection
