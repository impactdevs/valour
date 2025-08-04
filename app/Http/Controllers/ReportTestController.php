<?php

namespace App\Http\Controllers;

use App\Mail\SalesReportMail;
use App\Models\Tenant;
use App\Models\Sale;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportTestController extends Controller
{
    public function sendReport()
    {

        // Choose any tenant for testing (you can also pass an ID as a query param)
        $tenant = Tenant::with('users')->first();

        if (!$tenant) {
            return 'No tenant found.';
        }

        $admin = $tenant->users()->where('role', 'admin')->first();
        if (!$admin) {
            return 'No admin user found for tenant.';
        }

        // Fetch sales for the tenant's users
        $sales = Sale::whereHas('user', fn($q) => $q->where('tenant_id', $tenant->id))
            ->with([
                'visit.visit',
                'saleProducts.product'

            ])
            ->get();

        if ($sales->isEmpty()) {
            return 'No sales found for this tenant.';
        }

        // Send email with PDF
        Mail::to($admin->email)->send(new SalesReportMail($sales, $tenant->name));

        return 'Sales report email sent to: ' . $admin->email;
    }

    public function preview(){
        $tenant = Tenant::first();
        $sales = Sale::with(['visit.visit', 'saleProducts.product'])
            ->whereHas('user', fn($q) => $q->where('tenant_id', $tenant->id))
            ->get();

        $pdf = Pdf::loadView('pdf.sales_report', [
            'sales' => $sales,
            'tenantName' => $tenant->name,
    ]);

    return $pdf->stream('sales_report.pdf');
    }
}
