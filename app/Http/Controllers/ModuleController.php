<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::latest()->get();
        return view('learning-modules', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'source' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'pdf' => 'required|mimes:pdf|max:20480'
        ]);

        $path = $request->file('pdf')->store('modules', 'public');

        Module::create([
            'title' => $request->title,
            'source' => $request->source,
            'description' => $request->description,
            'pdf_path' => $path
        ]);

        return redirect()->route('learning-modules');
    }
    
    public function view($id)
    {
        $module = Module::findOrFail($id);
    
        $path = storage_path('app/public/' . $module->pdf_path);
    
        if (!file_exists($path)) {
            abort(404);
        }
    
        return response()->file($path);
    }

    // Update an existing module (used by modal form)
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'source' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'pdf' => 'nullable|mimes:pdf|max:20480'
        ]);

        // If a new PDF is uploaded, store it and delete the old one
        if ($request->hasFile('pdf')) {
            if ($module->pdf_path) {
                Storage::disk('public')->delete($module->pdf_path);
            }
            $module->pdf_path = $request->file('pdf')->store('modules', 'public');
        }

        $module->update([
            'title' => $request->title,
            'source' => $request->source,
            'description' => $request->description,
        ]);

        return redirect()->route('learning-modules')->with('success', 'Module updated successfully!');
    }

    // Delete a module
    public function destroy(Module $module)
    {
        // Delete PDF from storage
        if ($module->pdf_path) {
            Storage::disk('public')->delete($module->pdf_path);
        }

        $module->delete();

        return redirect()->route('learning-modules')->with('success', 'Module deleted successfully!');
    }
}