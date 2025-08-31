<?php
namespace App\Http\Controllers;

use App\Models\Router;
use App\Models\AccessPoint;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Models\Customer;
use App\Models\Location;

class DashboardController extends Controller
{
    public function index()
    {
        // Counts
        $routers      = Router::count();
        $accessPoints = AccessPoint::count();
        $invoices     = Invoice::count();
        $users        = User::count();
        $customers    = Customer::count();
        $locations    = Location::count();

        // Revenue by month (Line Chart)
        $revenue = Payment::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')->orderBy('month')->pluck('total', 'month');

        $allMonths = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
        $revenueMonths = [];
        $revenueValues = [];
        foreach ($allMonths as $i => $label) {
            $revenueMonths[] = $label;
            $revenueValues[] = $revenue[$i+1] ?? 0;
        }

        // Invoices count by month (Bar Chart)
        $invoiceCountsRaw = Invoice::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')->orderBy('month')->pluck('total', 'month');

        $invoiceMonths = [];
        $invoiceCounts = [];
        foreach ($allMonths as $i => $label) {
            $invoiceMonths[] = $label;
            $invoiceCounts[] = $invoiceCountsRaw[$i+1] ?? 0;
        }

        // Invoice status distribution (Donut Chart)
        $statusOrder = ['paid', 'pending', 'overdue', 'cancelled'];
        $statusCounts = Invoice::selectRaw("COALESCE(status, 'unknown') as status, COUNT(*) as total")
            ->groupBy('status')->pluck('total', 'status')->toArray();

        $invoiceStatus = [];
        foreach ($statusOrder as $s) {
            $invoiceStatus[$s] = $statusCounts[$s] ?? 0;
        }
        foreach ($statusCounts as $s => $count) {
            if (!array_key_exists($s, $invoiceStatus)) {
                $invoiceStatus[$s] = $count;
            }
        }

        // Hierarchy stats
        $apsPerRouter   = Router::withCount('accessPoints')->pluck('access_points_count', 'kit_number')->toArray();
        $apsPerLocation = Location::withCount('accessPoints')->pluck('access_points_count', 'name')->toArray();
        $apsPerCustomer = Customer::withCount('accessPoints')->pluck('access_points_count', 'name')->toArray();

        // Latest reports (5 each)
        $latestCustomers = Customer::latest()->take(5)->get();
        $latestInvoices  = Invoice::latest()->take(5)->get();
        $latestAps       = AccessPoint::latest()->take(5)->get();
        $latestRouters   = Router::latest()->take(5)->get();

        $activePage = 'dashboard';

        return view('dashboard', compact(
            'routers',
            'accessPoints',
            'invoices',
            'users',
            'customers',
            'locations',
            'revenueMonths',
            'revenueValues',
            'invoiceMonths',
            'invoiceCounts',
            'invoiceStatus',
            'apsPerRouter',
            'apsPerLocation',
            'apsPerCustomer',
            'latestCustomers',
            'latestInvoices',
            'latestAps',
            'latestRouters',
            'activePage'
        ));
    }
}
