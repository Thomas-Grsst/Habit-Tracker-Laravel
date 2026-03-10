<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Habit;

class HabitController extends Controller
{
    public function index()
    {
        $habits = Habit::with('logs')->get();
        return view('habits.index', compact('habits'));
    }


    public function create()
    {
        return view('habits.create');
    }


    public function store(Request $request)
    {
        Habit::create($request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'required|string'
        ]));
        return redirect()->route('habits.index');
    }


    public function edit(Habit $habit)
    {
        return view('habits.edit', compact('habit'));
    }


    public function update(Request $request, Habit $habit)
    {
        $habit->update($request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'required|string'
        ]));
        return redirect()->route('habits.index');
    }

    
    public function destroy(Habit $habit)
    {
        $habit->delete();
        return redirect()->route('habits.index');
    }
}
