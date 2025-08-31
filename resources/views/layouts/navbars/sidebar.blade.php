 <!-- Sidebar Wrapper -->
<div 
    x-data="{ sidebarOpen: false, sidebarCollapsed: false }" 
    class="flex h-screen bg-gray-100"
>
    <!-- Off-canvas overlay (mobile only) -->
    <div 
        x-show="sidebarOpen" 
        class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" 
        @click="sidebarOpen = false"
        x-transition.opacity
    ></div>

    <!-- Sidebar -->
    <aside 
        class="fixed z-50 lg:z-0 inset-y-0 left-0 w-64 lg:w-72 flex flex-col bg-white border-r border-gray-200 shadow-lg transform transition-all duration-300 ease-in-out"
        :class="{
            '-translate-x-full': !sidebarOpen && window.innerWidth < 1024,
            'w-20': sidebarCollapsed && window.innerWidth >= 1024,
        }"
    >
        <!-- Sidebar Header -->
        <div class="flex items-center justify-between px-4 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-500 text-white">
            <span class="text-lg font-bold" x-show="!sidebarCollapsed" x-transition>
                ISP Inventory
            </span>

            <!-- Collapse button -->
            <button 
                @click="sidebarCollapsed = !sidebarCollapsed" 
                class="hidden lg:inline-flex items-center justify-center w-10 h-10 rounded-full hover:bg-blue-700 transition"
            >
                <i class="fas" :class="sidebarCollapsed ? 'fa-angle-double-right' : 'fa-angle-double-left'"></i>
            </button>

            <!-- Mobile close button -->
            <button 
                @click="sidebarOpen = false" 
                class="lg:hidden text-white focus:outline-none"
            >
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">
            @php
                $items = [
                    ['name' => 'Dashboard', 'icon' => 'fa-home', 'route' => 'dashboard'],
                    ['name' => 'Devices', 'icon' => 'fa-network-wired', 'route' => 'devices.index'],
                    ['name' => 'Locations', 'icon' => 'fa-map-marker-alt', 'route' => 'locations.index'],
                    ['name' => 'Users', 'icon' => 'fa-users', 'route' => 'users.index'],
                    ['name' => 'Reports', 'icon' => 'fa-chart-line', 'route' => 'reports.index'],
                ];
            @endphp

            @foreach ($items as $item)
                <a href="{{ route($item['route']) }}"
                   class="group relative flex items-center rounded-md px-3 py-2 text-gray-700 hover:bg-blue-100 hover:text-blue-600 transition">
                    <i class="fas {{ $item['icon'] }} w-6 text-center"></i>

                    <span class="ml-3 font-medium" x-show="!sidebarCollapsed" x-transition>
                        {{ $item['name'] }}
                    </span>

                    <!-- Tooltip (collapsed only) -->
                    <span 
                        x-show="sidebarCollapsed" 
                        x-transition
                        class="absolute left-full ml-2 px-2 py-1 rounded bg-gray-900 text-white text-xs whitespace-nowrap opacity-0 group-hover:opacity-100 shadow-lg">
                        {{ $item['name'] }}
                    </span>
                </a>
            @endforeach
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Mobile menu button -->
        <header class="p-4 bg-white border-b shadow-sm flex items-center justify-between lg:hidden">
            <h1 class="text-lg font-bold text-gray-700">ISP Inventory</h1>
            <button @click="sidebarOpen = true" class="text-gray-700">
                <i class="fas fa-bars"></i>
            </button>
        </header>

        <main class="flex-1 p-4 overflow-y-auto">
            <!-- Your page content goes here -->
        </main>
    </div>
</div>
