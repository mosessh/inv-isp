<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl fixed-start bg-gradient-dark"
       id="sidenav-main">
    <div class="sidenav-header">
        <a class="navbar-brand m-0 text-white flex items-center" href="{{ route('dashboard') }}">
            <i class="material-icons me-2">hub</i>
            <span class="font-weight-bold">{{ config('app.name', 'ISP Inventory') }}</span>
        </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">

    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">

            {{-- Dashboard --}}
            <li>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'dashboard' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">dashboard</i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- Core Modules --}}
            <li class="pt-4 border-t border-gray-600 text-xs font-semibold text-gray-400 uppercase px-4">Inventory</li>

            <li>
                <a href="{{ route('routers.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'routers' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">router</i>
                    <span>Routers</span>
                </a>
            </li>
            <li>
                <a href="{{ route('access-points.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'access-points' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">wifi</i>
                    <span>Access Points</span>
                </a>
            </li>
            <li>
                <a href="{{ route('locations.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'locations' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">place</i>
                    <span>Locations</span>
                </a>
            </li>
            <li>
                <a href="{{ route('customers.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'customers' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">groups</i>
                    <span>Customers</span>
                </a>
            </li>

            {{-- Billing --}}
            <li class="pt-4 border-t border-gray-600 text-xs font-semibold text-gray-400 uppercase px-4">Billing</li>

            <li>
                <a href="{{ route('billing.invoices.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'invoices' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">receipt_long</i>
                    <span>Invoices</span>
                </a>
            </li>
            <li>
                <a href="{{ route('billing.payments.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'payments' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">payments</i>
                    <span>Payments</span>
                </a>
            </li>

            {{-- Plans & Subscriptions --}}
            <li>
                <a href="{{ route('plans.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'plans' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">workspaces</i>
                    <span>Plans</span>
                </a>
            </li>
            <li>
                <a href="{{ route('subscriptions.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'subscriptions' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">assignment</i>
                    <span>Subscriptions</span>
                </a>
            </li>

            {{-- SMS --}}
            <li class="pt-4 border-t border-gray-600 text-xs font-semibold text-gray-400 uppercase px-4">Messaging</li>

            <li>
                <a href="{{ route('sms-templates.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'sms-templates' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">sms</i>
                    <span>SMS Templates</span>
                </a>
            </li>
            <li>
                <a href="{{ route('sms-logs.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'sms-logs' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">history</i>
                    <span>SMS Logs</span>
                </a>
            </li>

            {{-- Administration --}}
            <li class="pt-4 border-t border-gray-600 text-xs font-semibold text-gray-400 uppercase px-4">Administration</li>

            <li>
                <a href="{{ route('users.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'users' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">people</i>
                    <span>Users</span>
                </a>
            </li>
            <li>
                <a href="{{ route('roles.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'roles' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">admin_panel_settings</i>
                    <span>Roles</span>
                </a>
            </li>
            <li>
                <a href="{{ route('activity-logs.index') }}"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'activity-logs' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">timeline</i>
                    <span>Activity Logs</span>
                </a>
            </li>

            {{-- Account --}}
            <li class="pt-4 border-t border-gray-600 text-xs font-semibold text-gray-400 uppercase px-4">Account</li>

            <li>
                <a href="#"
                   class="flex items-center px-4 py-2 rounded-lg transition {{ ($activePage ?? '') == 'profile' ? 'bg-gradient-to-r from-indigo-500 to-purple-500 text-white shadow' : 'text-gray-300 hover:bg-gray-100 hover:text-gray-900' }}">
                    <i class="material-icons me-3">person</i>
                    <span>Profile</span>
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit"
                        class="flex items-center w-full px-4 py-2 rounded-lg transition text-gray-300 hover:bg-red-100 hover:text-red-600">
                        <i class="material-icons me-3">logout</i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>
