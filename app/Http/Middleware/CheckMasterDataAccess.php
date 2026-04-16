<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMasterDataAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        // Superadmin can access all data
        if ($user->hasRole('Superadmin')) {
            return $next($request);
        }
        
        // Admin can only access their own institute data
        if ($user->hasRole('Admin')) {
            // For store operations, ensure institute_id is set to user's institute
            if ($request->isMethod('POST') && !$request->has('institute_id')) {
                $request->merge(['institute_id' => $user->institute_id]);
            }
            
            // For update/delete operations, ensure user can only access their own institute data
            if ($request->isMethod('PUT') || $request->isMethod('DELETE') || $request->isMethod('GET')) {
                $model = $this->getModelFromRoute($request);
                if ($model && method_exists($model, 'where') && $model->getKeyName()) {
                    $resource = $model->findOrFail($request->route('id'));
                    if ($resource->institute_id !== $user->institute_id) {
                        abort(403, 'Unauthorized action.');
                    }
                }
            }
        }
        
        return $next($request);
    }
    
    private function getModelFromRoute(Request $request)
    {
        $route = $request->route();
        if (!$route) return null;
        
        $routeName = $route->getName();
        if (!$routeName) return null;
        
        // Map route names to models
        $modelMap = [
            'course-categories' => \App\Models\CourseCategory::class,
            'subjects' => \App\Models\Subject::class,
            'batch-types' => \App\Models\BatchType::class,
            'tax-slabs' => \App\Models\TaxSlab::class,
            'discount-categories' => \App\Models\DiscountCategory::class,
            'fee-heads' => \App\Models\FeeHead::class,
        ];
        
        foreach ($modelMap as $key => $model) {
            if (str_contains($routeName, $key)) {
                return new $model;
            }
        }
        
        return null;
    }
}
