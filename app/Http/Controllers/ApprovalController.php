<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Contractor;
use App\Models\EmployeeHistory;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        // HANYA MENGAMBIL DATA YANG STATUSNYA PENDING
        $query = Employee::where('status', 'Pending');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('nik', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->filled('filter_department')) {
            $query->where('department', $request->filter_department);
        }

        if ($request->filled('filter_contractor')) {
            $query->where('contractor_id', $request->filter_contractor);
        }

        if ($request->filled('filter_join_date')) {
            $query->whereDate('join_date', $request->filter_join_date);
        }

        $employees = $query->latest()->paginate(10)->appends($request->all());

        $departments = Employee::whereNotNull('department')->distinct()->pluck('department');
        $contractors = Contractor::orderBy('name')->get();

        return view('approvals.index', compact('employees', 'departments', 'contractors'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $approvedCount = 0;

        foreach ($request->employee_ids as $id) {
            $emp = Employee::find($id);

            // Validasi Ganda dari Backend: Hanya eksekusi jika data sudah LENGKAP
            if ($emp && $emp->isComplete()) {
                $emp->status = 'Aktif';
                $emp->save();

                EmployeeHistory::create([
                    'employee_id' => $emp->id,
                    'changed_field' => 'Approval',
                    'old_value' => 'Pending',
                    'new_value' => 'Disetujui menjadi Aktif oleh Admin'
                ]);

                $approvedCount++;
            }
        }

        return redirect()->route('approvals.index')->with('success', "$approvedCount Karyawan yang datanya lengkap berhasil di-Approve menjadi Aktif!");
    }
}
