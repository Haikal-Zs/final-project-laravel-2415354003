@extends('dashboard.layout')

@section('title', 'Users Management')
@section('module_title', 'Users Area')

@section('content')
<div class="flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-white">Users Management</h1>
        <p class="text-sm text-gray-400">Kelola akun user, hak akses, dan status aktivitas sistem.</p>
    </div>
    <button onclick="openModal('user')" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-md transition">+ Add User</button>
</div>
<div class="bg-gray-950 rounded-xl border border-gray-800 shadow-xl overflow-visible table-responsive">
    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-gray-800 bg-gray-900/50 text-gray-400 font-semibold uppercase text-xs tracking-wider">
                <th class="py-3.5 px-6">User ID</th>
                <th class="py-3.5 px-6">User Name</th>
                <th class="py-3.5 px-6">Email</th>
                <th class="py-3.5 px-6 text-center">Action</th>
            </tr>
        </thead>
        <tbody id="table-users-body" class="divide-y divide-gray-800 text-gray-300">
            <tr id="row-usr-1">
                <td class="py-4 px-6 font-semibold text-gray-500">USR-001</td>
                <td class="py-4 px-6 text-white font-medium cell-name">Super Admin</td>
                <td class="py-4 px-6 cell-email">admin@erp.com</td>
                <td class="py-4 px-6 text-center relative">
                    <button onclick="toggleDropdown(event, 'dd-usr-1')" class="text-gray-400 hover:text-white p-1 rounded-md hover:bg-gray-800 transition">☰</button>
                    <div id="dd-usr-1" class="dropdown-menu hidden absolute right-6 top-10 w-40 bg-gray-900 border border-gray-800 rounded-lg shadow-2xl z-50 py-1 text-left">
                        <button onclick="editData('user', 'row-usr-1')" class="w-full px-4 py-2 text-xs text-gray-300 hover:bg-gray-800 flex items-center space-x-2"><span>📝</span> <span>Edit</span></button>
                        <button onclick="this.closest('tr').remove()" class="w-full px-4 py-2 text-xs text-rose-400 hover:bg-gray-800 flex items-center space-x-2"><span>🗑️</span> <span>Delete</span></button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div id="modal-user" class="fixed inset-0 bg-black/75 backdrop-blur-xs flex items-center justify-center hidden z-50">
    <div class="bg-gray-950 border border-gray-800 rounded-xl w-full max-w-md p-6 space-y-4">
        <h3 id="modal-user-title" class="text-lg font-bold text-white border-b border-gray-800 pb-2">Add User</h3>
        <input type="hidden" id="user-edit-id">
        <div class="space-y-3 text-sm">
            <div><label class="block text-gray-400 mb-1">User Name</label><input type="text" id="user-name-input" class="w-full p-2.5 bg-gray-900 border border-gray-800 rounded-lg text-white"></div>
            <div><label class="block text-gray-400 mb-1">Email</label><input type="email" id="user-email-input" class="w-full p-2.5 bg-gray-900 border border-gray-800 rounded-lg text-white"></div>
        </div>
        <div class="flex justify-end space-x-3 pt-3 border-t border-gray-800">
            <button onclick="closeModal('user')" class="px-4 py-2 bg-gray-800 text-gray-300 rounded-lg text-sm">Cancel</button>
            <button onclick="submitUserData()" id="btn-submit-user" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold">Submit</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function editData(module, trId) {
        const tr = document.getElementById(trId);
        document.getElementById(`modal-${module}-title`).innerText = "Edit User";
        document.getElementById(`btn-submit-${module}`).innerText = "Save Changes";
        document.getElementById(`${module}-edit-id`).value = trId;

        document.getElementById('user-name-input').value = tr.querySelector('.cell-name').innerText;
        document.getElementById('user-email-input').value = tr.querySelector('.cell-email').innerText;
        document.getElementById(`modal-${module}`).classList.remove('hidden');
    }

    function submitUserData() {
        const name = document.getElementById('user-name-input').value;
        const email = document.getElementById('user-email-input').value;
        const editId = document.getElementById('user-edit-id').value;

        if(editId) {
            const tr = document.getElementById(editId);
            tr.querySelector('.cell-name').innerText = name;
            tr.querySelector('.cell-email').innerText = email;
        }
        closeModal('user');
    }
</script>
@endsection