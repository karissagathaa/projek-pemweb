<?php

namespace App\Http\Controllers;

use App\Models\Wish;
use Illuminate\Http\Request;

class WishController extends Controller
{
    // Landing Page
    public function landing()
{
    $wishes = Wish::latest()->get();

    return view('wishes.index', compact('wishes'));
}

    // Manage Wishes
    public function index()
    {
        $wishes = Wish::all();

        return view('wishes.manage', compact('wishes'));
    }

    // Store
    // Store
    public function store(Request $request)
    {
        Wish::create([
            'guest_name' => $request->guest_name,
            'message' => $request->message,
            'attendance_status' => $request->attendance_status
        ]);

        // Ubah dari return redirect('/'); menjadi ini:
        return redirect()->back();
    }

    // Delete
    public function destroy($id)
    {
        $wish = Wish::findOrFail($id);

        $wish->delete();

        return redirect('/manage-wishes');
    }

    // Edit
    public function edit($id)
    {
        $wish = Wish::findOrFail($id);

        return view('wishes.edit', compact('wish'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $wish = Wish::findOrFail($id);

        $wish->update([

            'guest_name' => $request->guest_name,

            'message' => $request->message,

            'attendance_status' => $request->attendance_status

        ]);

        return redirect('/manage-wishes');
    }

    // Dashboard
    public function dashboard()
{
    return view('dashboard.index', [

        'totalWishes' => Wish::count(),

        'hadir' => Wish::where(
            'attendance_status',
            'Hadir'
        )->count(),

        'tidakHadir' => Wish::where(
            'attendance_status',
            'Tidak Hadir'
        )->count()

    ]);
}
}