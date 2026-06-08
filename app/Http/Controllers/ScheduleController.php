<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Schedule',
            'subtitle'  => 'Data Schedule',
            'menu'      => 'schedule',
            'schedule'  => Schedule::all(),
        ];

        return view('admin.backend.schedules.index', $data);
    }

    public function create()
    {
         $data = [
            'title'     => 'Add New Schedule',
            'subtitle'  => '',
            'menu'      => 'schedule',
        ];

         return view('admin.backend.schedules.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'practice_schedule'     => 'required',
        ],[
            'practice_schedule.required' => 'Schedule tidak boleh kosong !'
        ]);

        Schedule::create([
            'practice_schedule'     => $request->practice_schedule,
        ]);

        return redirect()->route('schedule.index')->with('success','Data Schedul berhasil disimpan !');
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Edit Schedule',
            'subtitle'  => '',
            'menu'      => 'schedule',
            'schedule'  => Schedule::findOrFail($id),
        ];

        return view('admin.backend.schedules.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'practice_schedule'     => 'required',
        ],[
            'practice_schedule'     => 'Schedule tidak boleh kosong !'
        ]);

        $schedule = Schedule::findOrFail($id);
        $schedule->update($validated);

        return redirect()->route('schedule.index')->with('success','Data schedule berhasil diupdate !');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('schedule.index')->with('success','Data schedule berhasil dihapus !');
    }
}
