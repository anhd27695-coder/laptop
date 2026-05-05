<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminPreferencesController extends Controller
{
    /**
     * Update theme preference
     */
    public function updateTheme(Request $request)
    {
        $theme = $request->input('theme', 'light');
        
        // Validate theme input
        if (!in_array($theme, ['light', 'dark'])) {
            $theme = 'light';
        }
        
        // Update user's theme preference in database
        if (auth()->check()) {
            // Check which field to update based on context
            $user = auth()->user();
            
            // If it's an admin route, update admin_theme, otherwise update theme
            if (request()->path() === 'admin/preferences/theme') {
                $user->update(['admin_theme' => $theme]);
            } else {
                $user->update(['theme_preference' => $theme]);
            }
        }
        
        // Save to session
        session(['theme' => $theme]);
        
        return response()->json([
            'success' => true,
            'message' => 'Theme updated successfully',
            'theme' => $theme
        ]);
    }
}

