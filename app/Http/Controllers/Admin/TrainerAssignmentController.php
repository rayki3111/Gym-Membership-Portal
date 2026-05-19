<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainerAssignment;
use App\Models\Member;
use App\Models\Trainer;
use Illuminate\Http\Request;

class TrainerAssignmentController extends Controller {

    public function index(Request $request) {
        $query = TrainerAssignment::with(['member.user', 'trainer.user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member.user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })->orWhereHas('trainer.user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', '!=', 'deleted');
        }

        $assignments = $query->latest()->paginate(10)->withQueryString();
        return view('admin.assignments.index', compact('assignments'));
    }

    public function create() {
        $members  = Member::with('user')->where('status', 'active')->get();
        $trainers = Trainer::with('user')->where('status', 'active')->get();
        return view('admin.assignments.create', compact('members', 'trainers'));
    }

    public function store(Request $request) {
        $request->validate([
            'member_id'  => 'required|exists:members,id',
            'trainer_id' => 'required|exists:trainers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|in:pending,active,completed',
        ]);

        TrainerAssignment::create([
            'member_id'  => $request->member_id,
            'trainer_id' => $request->trainer_id,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Trainer assignment created successfully.');
    }

    public function edit(TrainerAssignment $assignment) {
        $members  = Member::with('user')->where('status', 'active')->get();
        $trainers = Trainer::with('user')->where('status', 'active')->get();
        return view('admin.assignments.edit', compact('assignment', 'members', 'trainers'));
    }

    public function update(Request $request, TrainerAssignment $assignment) {
        $request->validate([
            'member_id'  => 'required|exists:members,id',
            'trainer_id' => 'required|exists:trainers,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|in:pending,active,completed',
        ]);

        $assignment->update([
            'member_id'  => $request->member_id,
            'trainer_id' => $request->trainer_id,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'status'     => $request->status,
        ]);

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Assignment updated successfully.');
    }

    public function softDelete(TrainerAssignment $assignment) {
        $assignment->update(['status' => 'deleted']);
        return back()->with('success', 'Assignment removed successfully.');
    }
}