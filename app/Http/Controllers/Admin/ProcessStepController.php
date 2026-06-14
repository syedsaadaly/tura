<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProcessStep;
use Illuminate\Http\Request;

class ProcessStepController extends Controller
{
    public function index()
    {
        $steps = ProcessStep::orderBy('step_number')->get();
        return view('admin.process.index', compact('steps'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'step_number' => 'required|integer',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        ProcessStep::create($validated);

        return back()->with('success', 'Step added successfully.');
    }

    public function update(Request $request, ProcessStep $process)
    {
        $validated = $request->validate([
            'step_number' => 'required|integer',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $process->update($validated);

        return back()->with('success', 'Step updated.');
    }

    public function destroy(ProcessStep $process)
    {
        $process->delete();
        return back()->with('success', 'Step deleted.');
    }
}
