<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Create companies
        $companies = [
            'Pvt Ltd',
            'Solutions',
            'Industries',
        ];

        $companyIds = [];

        foreach ($companies as $name) {
            $company = Company::firstOrCreate(['name' => $name]);
            $companyIds[] = $company->id;
        }

        $users = User::all();

        $superAdminUser = $users->shift();
        $superAdminUser->syncRoles(['SuperAdmin']);
        $superAdminUser->company_id = null;
        $superAdminUser->save();

        foreach ($companyIds as $companyId) {

            $adminUser = $users->shift();

            if ($adminUser) {
                $adminUser->company_id = $companyId;
                $adminUser->syncRoles(['Admin']);
                $adminUser->save();
            }
        }

        foreach ($users as $member) {
            $member->company_id = collect($companyIds)->random();
            $member->syncRoles(['Member']);
            $member->save();
        }
    }
}
