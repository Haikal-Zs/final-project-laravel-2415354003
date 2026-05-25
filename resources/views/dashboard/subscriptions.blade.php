@extends('dashboard.layout')

@section('title', 'Subscriptions')
@section('module_title', 'Subscriptions Area')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-white tracking-wide">Subscriptions</h2>
        <p class="text-xs text-gray-400 mt-1">Daftar pemetaan kontrak jaringan klien.</p>
    </div>
    <button onclick="openAddSubscriptionModal()" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-all duration-200 shadow-lg">
        + Add Subscription
    </button>
</div>

<div class="bg-gray-950 rounded-xl border border-gray-800/60 shadow-2xl overflow-visible table-responsive">
    <table class="w-full text-left text-sm whitespace-nowrap">
        <thead>
            <tr class="border-b border-gray-800/80 bg-gray-900/30 text-gray-400 font-semibold uppercase text-[10px] tracking-wider">
                <th class="py-4 px-6">Customer Name</th>
                <th class="py-4 px-6">Service Name</th>
                <th class="py-4 px-6">Billing Period</th>
                <th class="py-4 px-6 text-center">Status</th>
                <th class="py-4 px-6 text-center">Action</th>
            </tr>
        </thead>
        <tbody id="table-subscriptions-body" class="divide-y divide-gray-800/50 text-gray-300">
            <tr>
                <td colspan="5" class="py-8 text-center text-gray-500 text-xs">Memuat data langganan...</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div id="modal-subscription" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="if(event.target === this) resetAndCloseSubscriptionModal()">
    <div class="bg-gray-950 border border-gray-800 rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-800 flex justify-between items-center bg-gray-900/40">
            <h3 id="modal-subscription-title" class="text-sm font-semibold text-white tracking-wide">Add Subscription</h3>
            <button type="button" onclick="resetAndCloseSubscriptionModal()" class="text-gray-400 hover:text-white transition text-xl">&times;</button>
        </div>
        
        <div class="p-6 space-y-4">
            <input type="hidden" id="sub-edit-id" value="">
            
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Customer</label>
                <select id="sub-customer-id" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
                    <option value="">Select Customer</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Service</label>
                <select id="sub-service-id" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
                    <option value="">Select Service</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Start Date</label>
                    <input type="date" id="sub-start-date" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">End Date</label>
                    <input type="date" id="sub-end-date" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Status</label>
                <select id="sub-status-input" class="w-full px-3 py-2 bg-gray-900 border border-gray-800 rounded-lg text-xs text-white focus:outline-none focus:border-emerald-500 transition">
                    <option value="Active">Active</option>
                    <option value="Deactivate">Deactivate</option>
                    <option value="Trial">Trial</option>
                    <option value="Isolir">Isolir</option>
                    <option value="Dismantle">Dismantle</option>
                </select>
            </div>
            <div class="pt-4 border-t border-gray-800 flex justify-end space-x-2.5 bg-gray-900/10 -mx-6 -mb-6 p-6">
                <button type="button" onclick="resetAndCloseSubscriptionModal()" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 border border-gray-800 text-gray-400 rounded-lg text-xs font-medium transition">Cancel</button>
                <button type="button" onclick="submitSubscriptionData()" id="btn-submit-sub" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-semibold transition shadow-md">Submit</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentSubEditId = null;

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

    function formatDate(dateString) {
        if (!dateString) return '-';
        const options = { day: 'numeric', month: 'short', year: 'numeric' };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    }

    function loadDropdownOptions() {
        fetch('/api/customers').then(res => res.json()).then(res => {
            const select = document.getElementById('sub-customer-id');
            select.innerHTML = '<option value="">Select Customer</option>';
            if(res.data) res.data.forEach(c => select.innerHTML += `<option value="${c.id}">${c.name}</option>`);
        });

        fetch('/api/services').then(res => res.json()).then(res => {
            const select = document.getElementById('sub-service-id');
            select.innerHTML = '<option value="">Select Service</option>';
            if(res.data) res.data.forEach(s => select.innerHTML += `<option value="${s.id}">${s.name}</option>`);
        });
    }

    function loadSubscriptionData() {
        fetch('/api/subscriptions')
            .then(response => response.json())
            .then(res => {
                const tableBody = document.getElementById('table-subscriptions-body');
                if (!tableBody) return;
                tableBody.innerHTML = ''; 

                if (!res.data || res.data.length === 0) {
                    tableBody.innerHTML = `<tr><td colspan="5" class="py-8 text-center text-gray-500 text-xs">Belum ada kontrak langganan aktif.</td></tr>`;
                    return;
                }

                res.data.forEach(sub => {
                    const dbId = sub.id;
                    
                    let statusClass = 'bg-gray-800 text-gray-400 border border-gray-700';
                    if (sub.status === 'Active') statusClass = 'bg-emerald-950 text-emerald-400 border border-emerald-900';
                    else if (sub.status === 'Deactivate') statusClass = 'bg-amber-950 text-amber-500 border border-amber-900';
                    else if (sub.status === 'Trial') statusClass = 'bg-amber-900/40 text-amber-300 border border-amber-800/50';
                    else if (sub.status === 'Isolir') statusClass = 'bg-rose-950 text-rose-400 border border-rose-900';
                    else if (sub.status === 'Dismantle') statusClass = 'bg-gray-900 text-gray-400 border border-gray-800';

                    const tr = document.createElement('tr');
                    tr.id = `row-sub-${dbId}`;
                    tr.className = "hover:bg-gray-900/40 transition";
                    
                    tr.dataset.id = dbId;
                    tr.dataset.customerid = sub.customer_id;
                    tr.dataset.serviceid = sub.service_id;
                    tr.dataset.startdate = sub.start_date;
                    tr.dataset.enddate = sub.end_date;
                    tr.dataset.status = sub.status;

                    tr.innerHTML = `
                        <td class="py-4 px-6 text-white font-medium">${sub.customer ? sub.customer.name : 'Unknown Customer'}</td>
                        <td class="py-4 px-6 text-gray-400">${sub.service ? sub.service.name : 'Unknown Service'}</td>
                        <td class="py-4 px-6 text-gray-400">${formatDate(sub.start_date)} - ${formatDate(sub.end_date)}</td>
                        <td class="py-4 px-6 text-center">
                            <span class="px-2 py-0.5 ${statusClass} text-[10px] rounded-md font-medium inline-block">${sub.status}</span>
                        </td>
                        <td class="py-4 px-6 text-center relative">
                            <button onclick="toggleDropdown(event, 'dropdown-sub-${dbId}')" class="text-gray-400 hover:text-white p-1 rounded-md hover:bg-gray-800 transition text-xs">☰</button>
                            <div id="dropdown-sub-${dbId}" class="dropdown-menu hidden absolute right-6 top-10 w-36 bg-gray-950 border border-gray-800 rounded-lg shadow-2xl z-50 py-1 text-left">
                                <button onclick="changeSubStatus(${dbId}, 'Active')" class="w-full px-4 py-1.5 text-[11px] text-emerald-400 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🔑</span> <span>Active</span>
                                </button>
                                <button onclick="changeSubStatus(${dbId}, 'Deactivate')" class="w-full px-4 py-1.5 text-[11px] text-amber-500 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🔒</span> <span>Deactivate</span>
                                </button>
                                <button onclick="changeSubStatus(${dbId}, 'Trial')" class="w-full px-4 py-1.5 text-[11px] text-amber-300 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>⏳</span> <span>Trial</span>
                                </button>
                                <button onclick="changeSubStatus(${dbId}, 'Isolir')" class="w-full px-4 py-1.5 text-[11px] text-rose-400 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>🚫</span> <span>Isolir</span>
                                </button>
                                <button onclick="changeSubStatus(${dbId}, 'Dismantle')" class="w-full px-4 py-1.5 text-[11px] text-gray-400 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>✖</span> <span>Dismantle</span>
                                </button>
                                <hr class="border-gray-800 my-1">
                                <button onclick="openEditSubscriptionModal(${dbId})" class="w-full px-4 py-1.5 text-[11px] text-gray-300 hover:bg-gray-800 flex items-center space-x-2 transition">
                                    <span>📝</span> <span>Edit</span>
                                </button>
                                <button onclick="deleteSubscription(${dbId})" class="w-full px-4 py-1.5 text-[11px] text-rose-400 hover:bg-gray-800 flex items-center space-x-2 transition">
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
        loadDropdownOptions();
        loadSubscriptionData();
    });

    function changeSubStatus(id, statusName) {
        fetch(`/api/subscriptions/${id}/status`, {
            method: 'PUT',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status: statusName })
        })
        .then(() => loadSubscriptionData());
    }

    function openAddSubscriptionModal() {
        currentSubEditId = null;
        document.getElementById('modal-subscription-title').innerText = "Add Subscription";
        document.getElementById('btn-submit-sub').innerText = "Submit";
        document.getElementById('sub-edit-id').value = '';
        document.getElementById('sub-customer-id').value = '';
        document.getElementById('sub-service-id').value = '';
        document.getElementById('sub-start-date').value = '';
        document.getElementById('sub-end-date').value = '';
        document.getElementById('sub-status-input').value = 'Active';
        document.getElementById('modal-subscription').classList.remove('hidden');
    }

    function openEditSubscriptionModal(id) {
        const row = document.getElementById(`row-sub-${id}`);
        if (!row) return;

        currentSubEditId = id;
        document.getElementById('sub-edit-id').value = id;
        document.getElementById('modal-subscription-title').innerText = "Edit Subscription";
        document.getElementById('btn-submit-sub').innerText = "Update";

        document.getElementById('sub-customer-id').value = row.dataset.customerid;
        document.getElementById('sub-service-id').value = row.dataset.serviceid;
        document.getElementById('sub-start-date').value = row.dataset.startdate;
        document.getElementById('sub-end-date').value = row.dataset.enddate;
        document.getElementById('sub-status-input').value = row.dataset.status;

        document.getElementById('modal-subscription').classList.remove('hidden');
    }

    function resetAndCloseSubscriptionModal() {
        document.getElementById('modal-subscription').classList.add('hidden');
        currentSubEditId = null;
    }

    function submitSubscriptionData() {
        const targetId = currentSubEditId;
        
        // Ambil element input
        const customerVal = document.getElementById('sub-customer-id').value;
        const serviceVal = document.getElementById('sub-service-id').value;
        const startDateVal = document.getElementById('sub-start-date').value;
        const endDateVal = document.getElementById('sub-end-date').value;
        const statusVal = document.getElementById('sub-status-input').value;

        if (!customerVal) { alert("Pilih pelanggan (Customer) terlebih dahulu!"); return; }
        if (!serviceVal) { alert("Pilih paket layanan (Service) terlebih dahulu!"); return; }
        if (!startDateVal) { alert("Tanggal mulai (Start Date) belum diisi atau tidak valid!"); return; }
        if (!endDateVal) { 
            alert("Tanggal berakhir (End Date) tidak valid atau kosong!\n\nCatatan: Pastikan penulisan tanggal sesuai jumlah hari di bulan tersebut. (Contoh: Bulan Juni hanya sampai tanggal 30, bukan 31)."); 
            return; 
        }

        const data = {
            customer_id: customerVal,
            service_id: serviceVal,
            start_date: startDateVal,
            end_date: endDateVal,
            status: statusVal
        };

        const url = targetId ? `/api/subscriptions/${targetId}` : '/api/subscriptions';
        const method = targetId ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(async (response) => {
            const result = await response.json();
            if (!response.ok) {
                console.error("Gagal simpan:", result);
                alert("Gagal simpan data: " + JSON.stringify(result.errors || result.message));
                return;
            }
            resetAndCloseSubscriptionModal();
            loadSubscriptionData();
        })
        .catch(err => alert("Terjadi gangguan jaringan: " + err.message));
    }

    function deleteSubscription(id) {
        if (!confirm('Hapus kontrak langganan ini?')) return;
        fetch(`/api/subscriptions/${id}`, {
            method: 'DELETE'
        }).then(() => loadSubscriptionData());
    }
</script>
@endsection