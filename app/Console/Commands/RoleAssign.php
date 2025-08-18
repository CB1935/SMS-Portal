<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use App\Models\Customer;

class RoleAssign extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:role-assign';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $customers = Customer::whereNull('owner_id')->get();

        foreach ($customers as $customer) {
            $role = Role::where('name','customer')->where('type','customer')->first();
            if(!$role){
                return back()->with('fail', 'customer role not found');
            }
            $customer->assignRole($role);
        }

        return Command::SUCCESS;
    }
}
