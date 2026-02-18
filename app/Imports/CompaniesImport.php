<?php

namespace App\Imports;

use App\Models\Company;
use App\Models\Prospect;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Str;

class CompaniesImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // 1. Prepare Company Data
        $companyId = $row['company_id'] ? strtoupper($row['company_id']) : strtoupper(Str::random(10));
        
        // Check if exists
        if (Company::where('companyid', $companyId)->exists()) {
            return null; // Skip duplicates for now, or could update
        }

        $user = Auth::user();

        // 2. Create Company
        $company = Company::create([
            'companyid'  => $companyId,
            'compname'   => strtoupper($row['company_name']),
            'compgroup'  => ucfirst($row['group'] ?? 'General'),
            'bustype'    => ucfirst($row['business_type'] ?? 'General'),
            'conttitle'  => ucfirst($row['pic_title'] ?? ''),
            'contname'   => ucfirst($row['pic_name'] ?? ''),
            'address1'   => strtoupper($row['address'] ?? ''),
            'city'       => strtoupper($row['city'] ?? ''),
            'postalcode' => $row['postal_code'] ?? '',
            'workphone'  => $row['phone'] ?? '',
            'hpnumber'   => $row['pic_phone'] ?? '',
            'emailname'  => $row['email'] ?? '',
            'category'   => 2, // Default to Prospect
            'cdempl'     => $user->employeeid, // Assigned to uploader
            'id_brc'     => $user->id_brc ?? 1,
            'creby'      => $user->username,
            'cretime'    => now(),
            'modby'      => $user->username,
            'modtime'    => now(),
        ]);

        // 3. Create Prospect (Lead)
        // Need to generate prospectid. Usually it's auto-increment or similar.
        // For now, let's try to find the max prospectid and increment, or use a random one if strict format not required.
        // Pattern seems to be: 1.21.00004 -> likely Branch.Year.Sequence
        // Let's implement a simple auto-number logic based on existing data if possible, or just use CompanyID for now if schema allows.
        // Actually, prospectid in sales_prospect is usually generated.
        // Let's use a unique string for now to avoid collision if we can't find the exact logic.
        // But the user might expect the standard format.
        
        // Let's try to mimic the format: {Branch}.{Year}.{Sequence}
        // Example: 1.25.00001 (Branch 1, Year 2025, Seq 1)
        
        $branch = $user->id_brc ?? '1';
        $year = date('y');
        $prefix = "$branch.$year.";
        
        // Find last prospect with this prefix
        $lastProspect = Prospect::where('prospectid', 'like', "$prefix%")->orderBy('prospectid', 'desc')->first();
        
        if ($lastProspect) {
            $lastSeq = intval(substr($lastProspect->prospectid, -5));
            $newSeq = str_pad($lastSeq + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newSeq = '00001';
        }
        
        $prospectId = $prefix . $newSeq;

        // Ensure uniqueness loop
        while(Prospect::where('prospectid', $prospectId)->exists()) {
             $lastSeq++;
             $newSeq = str_pad($lastSeq, 5, '0', STR_PAD_LEFT);
             $prospectId = $prefix . $newSeq;
        }

        Prospect::create([
            'prospectid' => $prospectId,
            'codeid'     => $companyId,
            'employeeid' => $user->employeeid,
            'status'     => '1', // Sales Inquiry
            'fcodeid'    => 1,
            'stdate1'    => now(),
            'creby'      => $user->username,
            'cretime'    => now(),
            'modby'      => $user->username,
            'modtime'    => now(),
        ]);

        return $company;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'required',
            'address' => 'required',
            'city' => 'required',
        ];
    }
}
