<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $query = Branch::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('cnmbrc', 'like', "%{$search}%");
        }

        // Sorting
        if ($request->filled('sort')) {
            $sort = $request->sort;
            $dir = $request->input('dir', 'asc');
            
            $map = [
                'name' => 'cnmbrc',
                'phone' => 'phone',
                'status' => 'active'
                // Removed city as it causes SQL error
            ];

            if (isset($map[$sort])) {
                $query->orderBy($map[$sort], $dir);
            } else {
                $query->orderBy('cnmbrc', $dir);
            }
        } else {
            $query->orderBy('cnmbrc');
        }

        $branches = $query->paginate(10);
        return view('branch.index', compact('branches'));
    }

    public function create()
    {
        return view('branch.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Map inputs to legacy columns
        Branch::create([
            'cnmbrc' => $validated['name'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'address1' => $validated['address'],
            'active' => $request->has('is_active') ? 1 : 0
        ]);

        return redirect()->route('branches.index')->with('success', 'Branch created successfully.');
    }

    public function edit(Branch $branch)
    {
        return view('branch.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $branch->update([
            'cnmbrc' => $validated['name'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'address1' => $validated['address'],
            'active' => $request->has('is_active') ? 1 : 0
        ]);

        return redirect()->route('branches.index')->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'Branch deleted successfully.');
    }
}
