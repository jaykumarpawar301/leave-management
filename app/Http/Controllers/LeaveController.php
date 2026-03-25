<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;


class LeaveController extends Controller
{
   private function generateLeaveNo()
    {
        return 'LV-' . date('Ymd') . '-' . rand(1000,9999);
    }

    // 📝 APPLY LEAVE (Employee)
    public function applyLeave(Request $request)
    {
        $request->validate([
            'leave_type' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required'
        ]);

        // 🚨 Overlapping Check
        $exists = Leave::where('user_id', Auth::id())
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Leave dates overlap with existing leave'
            ]);
        }

        // ✅ Create Leave
        Leave::create([
            'leave_no' => $this->generateLeaveNo(),
            'user_id' => Auth::id(),
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Leave applied successfully'
        ]);
    }

    // 📥 MY LEAVES (Employee)
    public function myLeaves()
{
    return \App\Models\Leave::where('user_id', auth()->id())->get();
}

    // 👑 ALL LEAVES (Admin)
    public function allLeaves()
    {
        return Leave::with('user')->latest()->get();
    }

    // 🔄 UPDATE STATUS (Admin)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'remark' => 'nullable|string'
        ]);

        $leave = Leave::findOrFail($id);

        // 🚨 Only pending can be updated
        if ($leave->status !== 'pending') {
            return response()->json([
                'status' => false,
                'message' => 'Already processed'
            ]);
        }

        $leave->update([
            'status' => $request->status,
            'admin_remark' => $request->remark
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Leave updated successfully'
        ]);
    }
}