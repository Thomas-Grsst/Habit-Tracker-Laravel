<?php

namespace App\Http\Controllers;
use App\Models\HabitLog;
use App\Models\Habit;

use Illuminate\Http\Request;

class HabitLogController extends Controller
{
    public function markDone(Habit $habit)
    {
        $log = HabitLog::firstOrCreate([
            'habit_id' => $habit->id,
            'date' => today(),
        ]);
        $log->status = true;
        $log->save();
        return back();
    }

    public function markUndone(Habit $habit)
    {
        $log = HabitLog::where('habit_id', $habit->id)
                        ->whereDate('date', today())
                        ->first();
        if ($log) {
            $log->status = false;
            $log->save();
        }
        return back();
    }
}