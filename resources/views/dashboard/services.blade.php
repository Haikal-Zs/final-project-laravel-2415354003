@extends('dashboard.layout')

@section('title', 'Services')
@section('module_title', 'Services Area')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-white tracking-wide">Services</h2>
        <p class="text-xs text-gray-400 mt-1">Daftar paket layanan ERP.</p>
    </div>
    <button onclick="openAddServiceModal()" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-all duration-200 shadow-lg">
        + Add Service
    </button>
</div>

<div class="bg-gray-950 rounded-xl border border-gray-800/60 shadow-2xl overflow-visible table-responsive">
    <table class="w-full text-left text-sm whitespace-nowrap">
        <thead>
            <tr class="border-b border-gray-800/80 bg-gray-900/30 text-gray-400 font-semibold uppercase text-[10px] tracking-wider">
                <th class="py-4 px-6">Service Name</th>
                <th class="py-4 px-6">Price</th>
                <th class="py-4 px-6 text-center">Status</th>
                <th class="py-4 px-6 text-center">Action</th>
            </tr>
        </thead>
        <tbody id="table-services-body" class="divide-y divide-gray-800/50 text-gray-300">
            <tr>
                <td colspan="4" class="py-8 text-center text-gray-500 text-xs">Memuat data layanan...</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div id="modal-service" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="if(event.target === this) resetAndCloseServiceModal()">
    <div class="bg-gray-950 border border-gray-800 rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800 flex justify-between items-center bg-gray-900/40">
            <h3 id="modal-service-title" class="text-sm font-semibold text-white tracking-wide">Add Service</h3>
            <button type="button" onclick="resetAndCloseServiceModal()" class="text-gray-400 hover:text-white transition text-xl">&times;</button>
        </div>
        
        <div class="p-6 space-y-4">
            <input type="hidden" id="service-edit-id" value="">
            
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Service Name</label>
                <input type="text" id="svc-name-in" placeholder="e.g., Paket Premium" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Price</label>
                <input type="number" id="svc-price-in" placeholder="e.g., 500000" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Status</label>
                <select id="svc-status-input" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="pt-4 border-t border-gray-800 flex justify-end space-x-2.5 bg-gray-900/10 -mx-6 -mb-6 p-6">
                <button type="button" onclick="resetAndCloseServiceModal()" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 border border-gray-800 text-gray-400 rounded-lg text-xs font-medium transition">Cancel</button>
                <button type="button" onclick="submitServiceData()" id="btn-submit-service" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-semibold transition shadow-md">Submit</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentServiceEditId = null;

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

    function formatRupiah(angka) {
        return "Rp " + parseFloat(angka).toLocaleString('id-ID');
    }

    function loadServiceData() {
        fetch('/api/services')
            .then(response => response.json())
            .then(res => {
                const tableBody = document.getElementById('table-services-body');
                if (!tableBody) return;
                tableBody.innerHTML = ''; 

                if (!res.data || res.data.length === 0) {
                    tableBody.innerHTML = `<tr><td colspan="4" class="py-8 text-center text-gray-500 text-xs">Belum ada data layanan.</td></tr>`;
                    return;
                }

                res.data.forEach(svc => {
                    const dbId = svc.id; 
                   
                    const statusActive = svc.status == 1 || svc.status === 'active' || svc.status === 'Active' || svc.status === true;
                    const statusClass = statusActive ? 'bg-emerald-950 text-emerald-400 border border-emerald-900' : 'bg-rose-950 text-rose-400 border border-rose-900';
                    const statusText = statusActive ? 'Active' : 'Inactive';

                    const tr = document.createElement('tr');
                    tr.id = `row-svc-${dbId}`;
                    tr.className = "hover:bg-gray-900/40 transition";
                    
                    tr.dataset.id = dbId;
                    tr.dataset.name = svc.name;
                    tr.dataset.price = svc.price;
                    tr.dataset.status = statusActive ? '1' : '0';

                    tr.innerHTML = `
                        <td class="py-4 px-6 text-white font-medium">${svc.name}</td>
                        <td class="py-4 px-6 text-gray-400">${formatRupiah(svc.price)}</td>
                        <td class="py-4 px-6 text-center">
                            <span class="px-2 py-0.5 ${statusClass} text-[10px] rounded-md font-medium inline-block">${statusText}</span>
                        </td>
                        <td class="py-4 px-6 text-center relative">
                            <button onclick="toggleDropdown(event, 'dropdown-svc-${dbId}')" class="text-gray-400 hover:text-white p-1 rounded-md hover:bg-gray-800 transition text-xs">☰</button>
                            <div id="dropdown-svc-${dbId}" class="dropdown-menu hidden absolute right-6 top-10 w-36 bg-gray-950 border border-gray-800 rounded-lg shadow-2xl z-50 py-1 text-left">
                                <button onclick="updateServiceStatus(${dbId}, 'activate')" class="w-full px-4 py-2 text-[11px] text-emerald-400 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🔑</span> <span>Active</span>
                                </button>
                                <button onclick="updateServiceStatus(${dbId}, 'deactivate')" class="w-full px-4 py-2 text-[11px] text-amber-500 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🔒</span> <span>Deactivate</span>
                                </button>
                                <hr class="border-gray-800 my-1">
                                <button onclick="openEditServiceModal(${dbId})" class="w-full px-4 py-2 text-[11px] text-gray-300 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>📝</span> <span>Edit</span>
                                </button>
                                <button onclick="deleteService(${dbId})" class="w-full px-4 py-2 text-[11px] text-rose-400 hover:bg-gray-800 flex items-center space-x-2 transition">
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
        loadServiceData();
    });

    function updateServiceStatus(id, action) {
        fetch(`/api/services/${id}/${action}`, {
            method: 'PUT',
            headers: { 
                'Accept': 'application/json', 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal merubah status di sisi server.');
            }
            return response.json();
        })
        .then(() => {
            loadServiceData();
        })
        .catch(err => {
            alert(err.message);
        });
    }

    function openAddServiceModal() {
        currentServiceEditId = null;
        document.getElementById('modal-service-title').innerText = "Add Service";
        document.getElementById('btn-submit-service').innerText = "Submit";
        document.getElementById('service-edit-id').value = '';
        document.getElementById('svc-name-in').value = '';
        document.getElementById('svc-price-in').value = '';
        document.getElementById('svc-status-input').value = '1';
        document.getElementById('modal-service').classList.remove('hidden');
    }

    function openEditServiceModal(id) {
        const row = document.getElementById(`row-svc-${id}`);
        if (!row) return;

        currentServiceEditId = id;
        document.getElementById('service-edit-id').value = id;
        document.getElementById('modal-service-title').innerText = "Edit Service";
        document.getElementById('btn-submit-service').innerText = "Update";

        document.getElementById('svc-name-in').value = row.dataset.name;
        document.getElementById('svc-price-in').value = row.dataset.price;
        document.getElementById('svc-status-input').value = row.dataset.status;

        document.getElementById('modal-service').classList.remove('hidden');
    }

    function resetAndCloseServiceModal() {
        document.getElementById('modal-service').classList.add('hidden');
        currentServiceEditId = null;
    }

    function submitServiceData() {
        const targetId = currentServiceEditId;
        const data = {
            name: document.getElementById('svc-name-in').value,
            price: document.getElementById('svc-price-in').value,
            status: document.getElementById('svc-status-input').value // Mengirim value murni text/id
        };

        const url = targetId ? `/api/services/${targetId}` : '/api/services';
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
        .then(res => {
            resetAndCloseServiceModal();
            loadServiceData();
        })
        .catch(err => alert(err.message));
    }

    function deleteService(id) {
        if (!confirm('Hapus layanan ini?')) return;
        fetch(`/api/services/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
        }).then(() => loadServiceData());
    }
</script>
@endsection