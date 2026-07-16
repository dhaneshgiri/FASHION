<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Program;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $results = collect();

        // Search institutions/colleges
        $institutions = Institution::where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('address', 'LIKE', "%{$query}%");
            })
            ->limit(5)
            ->get(['id', 'name', 'address', 'institution_type', 'college'])
            ->map(function ($institution) {
                $slug = \Str::slug($institution->name);
                $url = $institution->institution_type === 'college' 
                    ? url('/colleges/' . $slug)
                    : url('/institution/' . $slug);
                    
                return [
                    'id' => $institution->id,
                    'name' => $institution->name,
                    'address' => $institution->address,
                    'type' => $institution->institution_type === 'college' ? 'College' : 'Institution',
                    'url' => $url,
                    'category' => 'institution'
                ];
            });

        $results = $results->merge($institutions);

        // Search programs
        $programs = Program::where('program_name', 'LIKE', "%{$query}%")
            ->with('institution:id,name,institution_type')
            ->limit(5)
            ->get()
            ->map(function ($program) {
                $institution = $program->institution;
                if (!$institution) return null;
                
                $slug = \Str::slug($institution->name);
                $url = $institution->institution_type === 'college' 
                    ? url('/colleges/' . $slug)
                    : url('/institution/' . $slug);
                    
                return [
                    'id' => $program->id,
                    'name' => $program->program_name,
                    'address' => $institution->address ?? '',
                    'type' => 'Program',
                    'institution_name' => $institution->name,
                    'url' => $url,
                    'category' => 'program'
                ];
            })
            ->filter();

        $results = $results->merge($programs);

        return response()->json($results->take(8)->values());
    }
}
