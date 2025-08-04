<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Sale;
use App\Models\Tenant;
use App\Mail\SalesReportMail;
use Illuminate\Support\Facades\Mail;

class SendSalesReport extends Command
{
    protected $signature = 'report:send-sales';
    protected $description = 'Send sales report to all tenants';


    public function handle()
    {
        $tenants = Tenant::with('users')->get();

        foreach ($tenants as $tenant) {
            $admin = $tenant->users()->where('role', 'admin')->first();

            if (!$admin) continue;

            $sales = Sale::whereHas('user', fn ($q) => $q->where('tenant_id', $tenant->id))
                ->with([
                    'visit.visit',
                    'saleProducts.product'
                ])
                ->get();

            if ($sales->isEmpty()) continue;

            Mail::to($admin->email)->send(new SalesReportMail($sales, $tenant->name));
        }

        $this->info('Sales reports sent to all tenant admins.');
    }

}
