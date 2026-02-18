<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('firstname', 'like', "%{$search}%")
                  ->orWhere('lastname', 'like', "%{$search}%")
                  ->orWhere('emailname', 'like', "%{$search}%");
            });
        }

        // Sorting
        if ($request->filled('sort')) {
            $sort = $request->sort;
            $dir = $request->input('dir', 'asc');
            
            $map = [
                'username' => 'username',
                'firstname' => 'firstname',
                'emailname' => 'emailname',
                'role' => 'mlevel',
                'status' => 'dnactive'
            ];

            if (isset($map[$sort])) {
                $query->orderBy($map[$sort], $dir);
            } else {
                $query->orderBy('username', $dir);
            }
        } else {
            $query->orderBy('username');
        }

        $employees = $query->paginate(10);
        return view('employee.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employee.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:sales_user',
            'emailname' => 'required|email|max:100|unique:sales_user',
            'firstname' => 'required|string|max:50',
            'lastname' => 'nullable|string|max:50',
            'mlevel' => 'required|integer|min:0|max:9',
            'password' => 'required|string|min:6|confirmed',
            'dnactive' => 'boolean'
        ]);

        // Legacy password field support (mpaswrd) if needed, but we start with standard Hash
        $validated['mpaswrd'] = Hash::make($validated['password']);
        $validated['password'] = $validated['mpaswrd']; // Laravel auth uses this
        
        // Default values for legacy fields to avoid errors
        $validated['creby'] = auth()->user()->username ?? 'system';
        $validated['cretime'] = now();
        $validated['dnactive'] = $request->has('dnactive') ? 1 : 0; // Legacy boolean is often 1/0

        User::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $employee)
    {
        return view('employee.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('sales_user')->ignore($employee->id)],
            'emailname' => ['required', 'email', 'max:100', Rule::unique('sales_user')->ignore($employee->id)],
            'firstname' => 'required|string|max:50',
            'lastname' => 'nullable|string|max:50',
            'mlevel' => 'required|integer|min:0|max:9',
            'password' => 'nullable|string|min:6|confirmed',
            'dnactive' => 'boolean'
        ]);

        if (!empty($validated['password'])) {
            $validated['mpaswrd'] = Hash::make($validated['password']);
            $validated['password'] = $validated['mpaswrd'];
        } else {
            unset($validated['password']);
        }

        $validated['modby'] = auth()->user()->username ?? 'system';
        $validated['modtime'] = now();
        $validated['dnactive'] = $request->has('dnactive') ? 1 : 0;

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $employee)
    {
        // Don't delete self
        if ($employee->id === auth()->id()) {
            return back()->with('error', 'Cannot delete yourself.');
        }
        
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
