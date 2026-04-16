<?php

namespace App\Http\Controllers;

use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:course-categories.view')->only(['index', 'show']);
        $this->middleware('permission:course-categories.create')->only(['create', 'store']);
        $this->middleware('permission:course-categories.edit')->only(['edit', 'update']);
        $this->middleware('permission:course-categories.delete')->only(['destroy']);
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->hasRole('Superadmin')) {
            $categories = CourseCategory::with('institute')->paginate(10);
        } else {
            $categories = CourseCategory::where('institute_id', $user->institute_id)
                ->paginate(10);
        }
        
        return view('masters.course-categories.index', compact('categories'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if ($user->hasRole('Superadmin')) {
            $institutes = \App\Models\Institute::all();
        } else {
            $institutes = \App\Models\Institute::where('id', $user->institute_id)->get();
        }
        
        return view('masters.course-categories.create', compact('institutes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $user = Auth::user();
        
        $data = $request->all();
        if (!$user->hasRole('Superadmin')) {
            $data['institute_id'] = $user->institute_id;
        }

        CourseCategory::create($data);

        return redirect()->route('masters.course-categories.index')
            ->with('success', 'Course category created successfully.');
    }

    public function show(CourseCategory $courseCategory)
    {
        $this->authorizeAccess($courseCategory);
        
        return view('masters.course-categories.show', compact('courseCategory'));
    }

    public function edit(CourseCategory $courseCategory)
    {
        $this->authorizeAccess($courseCategory);
        
        $user = Auth::user();
        
        if ($user->hasRole('Superadmin')) {
            $institutes = \App\Models\Institute::all();
        } else {
            $institutes = \App\Models\Institute::where('id', $user->institute_id)->get();
        }
        
        return view('masters.course-categories.edit', compact('courseCategory', 'institutes'));
    }

    public function update(Request $request, CourseCategory $courseCategory)
    {
        $this->authorizeAccess($courseCategory);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $user = Auth::user();
        
        $data = $request->all();
        if (!$user->hasRole('Superadmin')) {
            $data['institute_id'] = $user->institute_id;
        }

        $courseCategory->update($data);

        return redirect()->route('masters.course-categories.index')
            ->with('success', 'Course category updated successfully.');
    }

    public function destroy(CourseCategory $courseCategory)
    {
        $this->authorizeAccess($courseCategory);
        
        $courseCategory->delete();

        return redirect()->route('masters.course-categories.index')
            ->with('success', 'Course category deleted successfully.');
    }

    private function authorizeAccess(CourseCategory $courseCategory)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('Superadmin') && $courseCategory->institute_id !== $user->institute_id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
