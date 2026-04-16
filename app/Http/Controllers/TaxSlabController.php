<?php

namespace App\Http\Controllers;

use App\Models\TaxSlab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaxSlabController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:tax-slabs.view')->only(['index', 'show']);
        $this->middleware('permission:tax-slabs.create')->only(['create', 'store']);
        $this->middleware('permission:tax-slabs.edit')->only(['edit', 'update']);
        $this->middleware('permission:tax-slabs.delete')->only(['destroy']);
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->hasRole('Superadmin')) {
            $taxSlabs = TaxSlab::with('institute')->paginate(10);
        } else {
            $taxSlabs = TaxSlab::where('institute_id', $user->institute_id)
                ->paginate(10);
        }
        
        return view('masters.tax-slabs.index', compact('taxSlabs'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if ($user->hasRole('Superadmin')) {
            $institutes = \App\Models\Institute::all();
        } else {
            $institutes = \App\Models\Institute::where('id', $user->institute_id)->get();
        }
        
        return view('masters.tax-slabs.create', compact('institutes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $user = Auth::user();
        
        $data = $request->all();
        if (!$user->hasRole('Superadmin')) {
            $data['institute_id'] = $user->institute_id;
        }

        TaxSlab::create($data);

        return redirect()->route('masters.tax-slabs.index')
            ->with('success', 'Tax slab created successfully.');
    }

    public function show(TaxSlab $taxSlab)
    {
        $this->authorizeAccess($taxSlab);
        
        return view('masters.tax-slabs.show', compact('taxSlab'));
    }

    public function edit(TaxSlab $taxSlab)
    {
        $this->authorizeAccess($taxSlab);
        
        $user = Auth::user();
        
        if ($user->hasRole('Superadmin')) {
            $institutes = \App\Models\Institute::all();
        } else {
            $institutes = \App\Models\Institute::where('id', $user->institute_id)->get();
        }
        
        return view('masters.tax-slabs.edit', compact('taxSlab', 'institutes'));
    }

    public function update(Request $request, TaxSlab $taxSlab)
    {
        $this->authorizeAccess($taxSlab);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $user = Auth::user();
        
        $data = $request->all();
        if (!$user->hasRole('Superadmin')) {
            $data['institute_id'] = $user->institute_id;
        }

        $taxSlab->update($data);

        return redirect()->route('masters.tax-slabs.index')
            ->with('success', 'Tax slab updated successfully.');
    }

    public function destroy(TaxSlab $taxSlab)
    {
        $this->authorizeAccess($taxSlab);
        
        $taxSlab->delete();

        return redirect()->route('masters.tax-slabs.index')
            ->with('success', 'Tax slab deleted successfully.');
    }

    private function authorizeAccess(TaxSlab $taxSlab)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('Superadmin') && $taxSlab->institute_id !== $user->institute_id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
