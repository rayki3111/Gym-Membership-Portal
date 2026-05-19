<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainerController extends Controller {

    public function index(Request $request) {
        $query = Trainer::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', '!=', 'deleted');
        }

        $trainers = $query->latest()->paginate(10)->withQueryString();
        return view('admin.trainers.index', compact('trainers'));
    }

    public function show(Trainer $trainer) {
        $trainer->load(['user', 'assignments.member.user']);
        return view('admin.trainers.show', compact('trainer'));
    }

    public function edit(Trainer $trainer) {
        $trainer->load('user');
        return view('admin.trainers.edit', compact('trainer'));
    }

    public function update(Request $request, Trainer $trainer) {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email,' . $trainer->user_id,
            'phone'          => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
        ]);

        $trainer->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $trainer->update([
            'phone'          => $request->phone,
            'specialization' => $request->specialization,
        ]);

        return redirect()->route('admin.trainers.index')
            ->with('success', 'Trainer updated successfully.');
    }

    public function approve(Trainer $trainer) {
        $trainer->update(['status' => 'active']);
        $trainer->user->update(['status' => 'active']);
        return back()->with('success', 'Trainer approved successfully.');
    }

    public function softDelete(Trainer $trainer) {
        $trainer->update(['status' => 'deleted']);
        $trainer->user->update(['status' => 'deleted']);
        return back()->with('success', 'Trainer removed successfully.');
    }

    public function restore(Trainer $trainer) {
        $trainer->update(['status' => 'active']);
        $trainer->user->update(['status' => 'active']);
        return back()->with('success', 'Trainer restored successfully.');
    }
}