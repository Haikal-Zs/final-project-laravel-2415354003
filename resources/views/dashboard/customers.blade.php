@extends('dashboard.layout')

@section('title', 'Customers')
@section('module_title', 'Customers Area')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-white tracking-wide">Customers</h2>
        <p class="text-xs text-gray-400 mt-1">Daftar pelanggan aktif di dalam sistem ERP.</p>
    </div>
    <button onclick="openAddCustomerModal()" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-all duration-200 shadow-lg">
        + Add Customer
    </button>
</div>

<div class="bg-gray-950 rounded-xl border border-gray-800/60 shadow-2xl overflow-visible table-responsive">
    <table class="w-full text-left text-sm whitespace-nowrap">
        <thead>
            <tr class="border-b border-gray-800/80 bg-gray-900/30 text-gray-400 font-semibold uppercase text-[10px] tracking-wider">
                <th class="py-4 px-6">Customer ID</th>
                <th class="py-4 px-6">Name</th>
                <th class="py-4 px-6">Email</th>
                <th class="py-4 px-6">Address</th>
                <th class="py-4 px-6 text-center">Status</th>
                <th class="py-4 px-6 text-center">Action</th>
            </tr>
        </thead>
        <tbody id="table-customers-body" class="divide-y divide-gray-800/50 text-gray-300">
            <tr>
                <td colspan="6" class="py-8 text-center text-gray-500 text-xs">Memuat data pelanggan...</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div id="modal-customer" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="if(event.target === this) resetAndCloseCustomerModal()">
    <div class="bg-gray-950 border border-gray-800 rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800 flex justify-between items-center bg-gray-900/40">
            <h3 id="modal-customer-title" class="text-sm font-semibold text-white tracking-wide">Add Customer</h3>
            <button type="button" onclick="resetAndCloseCustomerModal()" class="text-gray-400 hover:text-white transition text-xl">&times;</button>
        </div>
        
        <div class="p-6 space-y-4">
            <input type="hidden" id="customer-edit-id" value="">
            
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Customer ID</label>
                <input type="text" id="cust-id-in" placeholder="e.g., CUST001" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Name</label>
                <input type="text" id="cust-name-in" placeholder="Full Name" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Email</label>
                <input type="email" id="cust-email-in" placeholder="name@company.com" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Address</label>
                <input type="text" id="cust-address-in" placeholder="Address street" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Status</label>
                <select id="cust-status-input" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="pt-4 border-t border-gray-800 flex justify-end space-x-2.5 bg-gray-900/10 -mx-6 -mb-6 p-6">
                <button type="button" onclick="resetAndCloseCustomerModal()" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 border border-gray-800 text-gray-400 rounded-lg text-xs font-medium transition">Cancel</button>
                <button type="button" onclick="submitCustomerData()" id="btn-submit-customer" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-semibold transition shadow-md">Submit</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentCustomerEditId = null;

    function toggleDropdown(event, id) {
        event.stopPropagation();
        document.querySelectorAll('.dropdown-menu').forEach(el => {
            if (el.id !== id) el.classList.add('hidden');
        });
        const dropdown = document.getElementById(id);
        if (dropdown) dropdown.classList.toggle('hidden');
    }

    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu').forEach(el => el.classList.add('hidden'));
    });

    function loadCustomerData() {
        fetch('/api/customers')
            .then(response => response.json())
            .then(res => {
                const tableBody = document.getElementById('table-customers-body');
                if (!tableBody) return;
                tableBody.innerHTML = ''; 

                if (!res.data || res.data.length === 0) {
                    tableBody.innerHTML = `<tr><td colspan="6" class="py-8 text-center text-gray-500 text-xs">Belum ada data pelanggan.</td></tr>`;
                    return;
                }

                res.data.forEach(cust => {
                    const dbId = cust.id; 
                    const statusActive = cust.status == 1 || cust.status === 'active' || cust.status === 'Active' || cust.status === true;
                    const statusClass = statusActive ? 'bg-emerald-950 text-emerald-400 border border-emerald-900' : 'bg-rose-950 text-rose-400 border border-rose-900';
                    const statusText = statusActive ? 'Active' : 'Inactive';

                    const tr = document.createElement('tr');
                    tr.id = `row-cust-${dbId}`;
                    tr.className = "hover:bg-gray-900/40 transition";
                    
                    // Menyimpan data row untuk kebutuhan pengisian form otomatis saat tombol Edit ditekan
                    tr.dataset.id = dbId;
                    tr.dataset.customerid = cust.customer_id || cust.id; 
                    tr.dataset.name = cust.name;
                    tr.dataset.email = cust.email;
                    tr.dataset.address = cust.address;
                    tr.dataset.status = statusActive ? '1' : '0';

                    tr.innerHTML = `
                        <td class="py-4 px-6 text-gray-400 font-mono text-xs">${cust.customer_id || cust.id}</td>
                        <td class="py-4 px-6 text-white font-medium">${cust.name}</td>
                        <td class="py-4 px-6 text-gray-400">${cust.email}</td>
                        <td class="py-4 px-6 text-gray-400">${cust.address}</td>
                        <td class="py-4 px-6 text-center">
                            <span class="px-2 py-0.5 ${statusClass} text-[10px] rounded-md font-medium inline-block">${statusText}</span>
                        </td>
                        <td class="py-4 px-6 text-center relative">
                            <button onclick="toggleDropdown(event, 'dropdown-cust-${dbId}')" class="text-gray-400 hover:text-white p-1 rounded-md hover:bg-gray-800 transition text-xs">☰</button>
                            <div id="dropdown-cust-${dbId}" class="dropdown-menu hidden absolute right-6 top-10 w-36 bg-gray-950 border border-gray-800 rounded-lg shadow-2xl z-50 py-1 text-left">
                                <button onclick="updateCustomerStatus(${dbId}, 'activate')" class="w-full px-4 py-2 text-[11px] text-emerald-400 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🔑</span> <span>Active</span>
                                </button>
                                <button onclick="updateCustomerStatus(${dbId}, 'deactivate')" class="w-full px-4 py-2 text-[11px] text-amber-500 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🔒</span> <span>Deactivate</span>
                                </button>
                                <hr class="border-gray-800 my-1">
                                <button onclick="openEditCustomerModal(${dbId})" class="w-full px-4 py-2 text-[11px] text-gray-300 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>📝</span> <span>Edit</span>
                                </button>
                                <button onclick="deleteCustomer(${dbId})" class="w-full px-4 py-2 text-[11px] text-rose-400 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🗑️</span> <span>Delete</span>
                                </button>
                            </div>
                        </td>
                    `;
                    tableBody.appendChild(tr);
                });
            });
    }

    document.addEventListener("DOMContentLoaded", function() {
        loadCustomerData();
    });

    function updateCustomerStatus(id, action) {
        fetch(`/api/customers/${id}/${action}`, {
            method: 'PUT',
            headers: { 
                'Accept': 'application/json', 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Gagal merubah status di backend server.');
            return response.json();
        })
        .then(() => loadCustomerData())
        .catch(err => alert(err.message));
    }

    function openAddCustomerModal() {
        currentCustomerEditId = null;
        document.getElementById('modal-customer-title').innerText = "Add Customer";
        document.getElementById('btn-submit-customer').innerText = "Submit";
        document.getElementById('customer-edit-id').value = '';
        document.getElementById('cust-id-in').value = '';
        document.getElementById('cust-id-in').disabled = false; // Izinkan isi ID baru
        document.getElementById('cust-name-in').value = '';
        document.getElementById('cust-email-in').value = '';
        document.getElementById('cust-address-in').value = '';
        document.getElementById('cust-status-input').value = '1';
        document.getElementById('modal-customer').classList.remove('hidden');
    }


    function openEditCustomerModal(id) {
        const row = document.getElementById(`row-cust-${id}`);
        if (!row) return;

        currentCustomerEditId = id;
        document.getElementById('customer-edit-id').value = id;
        document.getElementById('modal-customer-title').innerText = "Edit Customer";
        document.getElementById('btn-submit-customer').innerText = "Update";

        // Mengisi form modal dari data row tabel
        document.getElementById('cust-id-in').value = row.dataset.customerid;
        document.getElementById('cust-id-in').disabled = true; // Kunci Customer ID saat edit jika diperlukan
        document.getElementById('cust-name-in').value = row.dataset.name;
        document.getElementById('cust-email-in').value = row.dataset.email;
        document.getElementById('cust-address-in').value = row.dataset.address;
        document.getElementById('cust-status-input').value = row.dataset.status;

        document.getElementById('modal-customer').classList.remove('hidden');
    }

    function resetAndCloseCustomerModal() {
        document.getElementById('modal-customer').classList.add('hidden');
        currentCustomerEditId = null;
    }

    function submitCustomerData() {
        const targetId = currentCustomerEditId;
        const data = {
            customer_id: document.getElementById('cust-id-in').value,
            name: document.getElementById('cust-name-in').value,
            email: document.getElementById('cust-email-in').value,
            address: document.getElementById('cust-address-in').value,
            status: document.getElementById('cust-status-input').value
        };

        const url = targetId ? `/api/customers/${targetId}` : '/api/customers';
        const method = targetId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) throw new Error('Gagal menyimpan data customer.');
            return response.json();
        })
        .then(res => {
            resetAndCloseCustomerModal();
            loadCustomerData();
        })
        .catch(err => alert("Gagal menyimpan karena: " + err.message));
    }

    function deleteCustomer(id) {
        if (!confirm('Hapus pelanggan ini?')) return;
        fetch(`/api/customers/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        }).then(() => loadCustomerData());
    }
</script>
@endsection