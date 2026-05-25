<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Dashboard - @yield('title')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>.table-responsive { position: relative; }</style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-900 font-sans text-gray-100" onclick="closeAllDropdowns(event)">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-gray-950 border-r border-gray-800 text-gray-400 flex flex-col justify-between hidden md:flex">
            <div>
                <div class="p-5 text-xl font-bold tracking-wider text-white border-b border-gray-800 flex items-center space-x-2">
                    <span class="text-emerald-500">⬢</span> <span>ERP SYSTEM</span>
                </div>
                <nav class="p-4 space-y-2">
                    <a href="{{ url('/dashboard/users') }}" class="w-full flex items-center space-x-3 px-4 py-2.5 {{ Request::is('dashboard/users') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }} rounded-lg font-medium transition block">
                        <span>👤</span> <span>Users</span>
                    </a>
                    <a href="{{ url('/dashboard/customers') }}" class="w-full flex items-center space-x-3 px-4 py-2.5 {{ Request::is('dashboard/customers') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }} rounded-lg font-medium transition block">
                        <span>👥</span> <span>Customers</span>
                    </a>
                    <a href="{{ url('/dashboard/services') }}" class="w-full flex items-center space-x-3 px-4 py-2.5 {{ Request::is('dashboard/services') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }} rounded-lg font-medium transition block">
                        <span>📦</span> <span>Services</span>
                    </a>
                    <a href="{{ url('/dashboard/subscriptions') }}" class="w-full flex items-center space-x-3 px-4 py-2.5 {{ Request::is('dashboard/subscriptions') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }} rounded-lg font-medium transition block">
                        <span>💳</span> <span>Subscriptions</span>
                    </a>
                </nav>
            </div>
            <div class="p-4 border-t border-gray-800 text-xs text-gray-500">Politeknik Negeri Bali</div>
        </aside>

        <main class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-gray-950 border-b border-gray-800 px-8 py-4 flex items-center justify-between shadow-md">
                <div class="w-96 relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">🔍</span>
                    <input type="text" id="main-search" placeholder="Search data..." class="w-full pl-10 pr-4 py-2 bg-gray-900 border border-gray-800 rounded-lg text-sm text-white focus:outline-none">
                </div>
                <span class="text-sm font-medium text-gray-400">@yield('module_title')</span>
            </header>

            <div class="p-8 space-y-8">
                @yield('content')
            </div>
        </main>
    </div>

    @yield('modals')

    <script>
        let rowCount = 100;
        function openModal(type) {
            document.getElementById(`modal-${type}-title`).innerText = "Add " + type.charAt(0).toUpperCase() + type.slice(1);
            document.getElementById(`btn-submit-${type}`).innerText = "Submit";
            if(document.getElementById(`${type}-edit-id`)) document.getElementById(`${type}-edit-id`).value = "";
            
            const modal = document.getElementById(`modal-${type}`);
            modal.querySelectorAll('input, select').forEach(inpt => { if(inpt.type !== 'hidden') inpt.value = ""; });
            modal.classList.remove('hidden');
        }
        function closeModal(type) { document.getElementById(`modal-${type}`).classList.add('hidden'); }
        function toggleDropdown(event, id) {
            event.stopPropagation();
            document.querySelectorAll('.dropdown-menu').forEach(m => { if(m.id !== id) m.classList.add('hidden'); });
            document.getElementById(id).classList.toggle('hidden');
        }
        function closeAllDropdowns(event) {
            if (!event.target.classList.contains('dropdown-menu')) {
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.add('hidden'));
            }
        }
        function changeStatus(spanId, nextStatus) {
            const badge = document.getElementById(spanId);
            if(!badge) return;
            badge.innerText = nextStatus;
            if(nextStatus === 'Active') badge.className = "px-2 py-0.5 bg-emerald-950 text-emerald-400 border border-emerald-900 text-xs rounded-md font-medium";
            else badge.className = "px-2 py-0.5 bg-rose-950 text-rose-400 border border-rose-900 text-xs rounded-md font-medium";
        }

        function changeStatus(spanId, nextStatus) {
    const badge = document.getElementById(spanId);
    if(!badge) return;
    badge.innerText = nextStatus;
    
    if(nextStatus === 'Active') {
        badge.className = "px-2 py-0.5 bg-emerald-950 text-emerald-400 border border-emerald-900 text-xs rounded-md font-medium";
    } else if(nextStatus === 'Inactive' || nextStatus === 'Deactivate') {
        badge.className = "px-2 py-0.5 bg-rose-950 text-rose-400 border border-rose-900 text-xs rounded-md font-medium";
    } else if(nextStatus === 'Trial') {
        badge.className = "px-2 py-0.5 bg-amber-950 text-amber-400 border border-amber-900 text-xs rounded-md font-medium";
    } else if(nextStatus === 'Isolir') {
        badge.className = "px-2 py-0.5 bg-purple-950 text-purple-400 border border-purple-900 text-xs rounded-md font-medium";
    } else if(nextStatus === 'Dismantle') {
        badge.className = "px-2 py-0.5 bg-gray-800 text-gray-400 border border-gray-700 text-xs rounded-md font-medium";
    }
}

    </script>
    @yield('scripts')
</body>
</html>