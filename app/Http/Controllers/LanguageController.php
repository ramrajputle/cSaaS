<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
class LanguageController extends Controller
{
    public function updateLocale(Request $request)
    {
        $validated = $request->validate([
            'locale' => 'required|string|max:10',
        ]);

        if (auth()->check()) {
            $user = auth()->user();
            $user->locale = $validated['locale'];
            $user->save();
        }

        $request->session()->put('locale', $validated['locale']);

        return back()->with('success', 'Language updated successfully');
    }

    public function uploadDictionary(Request $request)
    {
        $request->validate([
            'locale' => 'required|string|max:10',
            'dictionary' => 'required|file|mimes:json',
        ]);

        $locale = $request->locale;
        $file = $request->file('dictionary');
        
        $langPath = base_path('lang');
        if (!File::exists($langPath)) {
            File::makeDirectory($langPath, 0755, true);
        }

        $file->move($langPath, $locale . '.json');

        return back()->with('success', 'Language dictionary uploaded successfully');
    }
}
