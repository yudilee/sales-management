<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\CompaniesImport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportController extends Controller
{
    public function index()
    {
        return view('import.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new CompaniesImport, $request->file('file'));
            
            return redirect()->route('import.index')->with('success', 'Companies imported successfully!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             return redirect()->route('import.index')->with('error', 'Import failed. Please check your file data.');
        } catch (\Exception $e) {
            return redirect()->route('import.index')->with('error', 'Error during import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="companies_import_template.csv"',
        ];

        return new StreamedResponse(function(){
            $handle = fopen('php://output', 'w');
            // Add BOM for Excel UTF-8 compatibility
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            
            fputcsv($handle, [
                'company_id', 
                'company_name', 
                'group', 
                'business_type', 
                'address', 
                'city', 
                'postal_code', 
                'phone', 
                'pic_name', 
                'pic_title', 
                'pic_phone',
                'email'
            ]);

            fputcsv($handle, [
                'ABC001', 
                'PT ABC Example', 
                'Manufacturing', 
                'Automotive', 
                'Jl. Sudirman No. 1', 
                'Jakarta', 
                '12190', 
                '021-5555555', 
                'John Doe', 
                'Director', 
                '08123456789',
                'john@example.com'
            ]);

            fclose($handle);
        }, 200, $headers);
    }
}
