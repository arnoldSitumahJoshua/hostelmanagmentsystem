<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of students
     */
    public function index(Request $request)
    {
        $query = User::where('is_admin', false);

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%");
            });
        }

        // Filter by gender
        if ($request->has('gender') && !empty($request->gender)) {
            $query->where('gender', $request->gender);
        }

        $students = $query->orderBy('name')->paginate(15);

        return view('admin.students.index', compact('students'));
    }

    /**
     * Display the specified student
     */
    public function show($id)
    {
        $student = User::where('is_admin', false)
            ->with(['bookings' => function ($query) {
                $query->with('room')->orderBy('created_at', 'desc');
            }])
            ->findOrFail($id);

        $stats = [
            'total_bookings' => $student->bookings->count(),
            'active_bookings' => $student->bookings->whereIn('status', ['pending', 'approved', 'confirmed'])->count(),
            'cancelled_bookings' => $student->bookings->where('status', 'cancelled')->count(),
            'completed_bookings' => $student->bookings->where('status', 'completed')->count(),
            'rejected_bookings' => $student->bookings->where('status', 'rejected')->count(),
        ];

        return view('admin.students.show', compact('student', 'stats'));
    }

    /**
     * Show form for creating a new student
     */
    public function create()
    {
        return view('admin.students.form');
    }

    /**
     * Store a newly created student
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'registration_number' => 'required|string|max:50|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'registration_number' => $request->registration_number,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender,
            'is_admin' => false,
        ];

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $avatarPath;
        }

        User::create($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student created successfully!');
    }

    /**
     * Show form for editing student
     */
    public function edit($id)
    {
        $student = User::where('is_admin', false)->findOrFail($id);

        return view('admin.students.form', compact('student'));
    }

    /**
     * Update the specified student
     */
    public function update(Request $request, $id)
    {
        $student = User::where('is_admin', false)->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'registration_number' => 'required|string|max:50|unique:users,registration_number,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'registration_number' => $request->registration_number,
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($student->avatar) {
                Storage::disk('public')->delete($student->avatar);
            }

            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $avatarPath;
        }

        // Handle avatar removal if checkbox is checked
        if ($request->has('remove_avatar') && $request->remove_avatar == '1') {
            if ($student->avatar) {
                Storage::disk('public')->delete($student->avatar);
                $data['avatar'] = null;
            }
        }

        $student->update($data);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified student
     */
    public function destroy($id)
    {
        $student = User::where('is_admin', false)->findOrFail($id);

        // Check if student has active bookings
        if ($student->bookings()->whereIn('status', ['pending', 'approved', 'confirmed'])->exists()) {
            return redirect()->route('admin.students.index')
                ->with('error', 'Cannot delete student with active bookings!');
        }

        // Delete avatar if exists
        if ($student->avatar) {
            Storage::disk('public')->delete($student->avatar);
        }

        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Student deleted successfully!');
    }

    /**
     * Export students list as CSV
     */
    public function export()
    {
        $students = User::where('is_admin', false)
            ->orderBy('name')
            ->get(['name', 'email', 'registration_number', 'phone', 'gender', 'created_at']);

        $filename = "students_" . date('Y-m-d') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, ['Name', 'Email', 'Registration Number', 'Phone', 'Gender', 'Registered Date']);

        // Add data
        foreach ($students as $student) {
            fputcsv($handle, [
                $student->name,
                $student->email,
                $student->registration_number,
                $student->phone ?? 'N/A',
                ucfirst($student->gender ?? 'Not specified'),
                $student->created_at->format('d M Y')
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Bulk delete students
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $deleted = 0;
        $skipped = 0;

        foreach ($request->student_ids as $id) {
            $student = User::where('is_admin', false)->find($id);

            if ($student && !$student->bookings()->whereIn('status', ['pending', 'approved', 'confirmed'])->exists()) {
                if ($student->avatar) {
                    Storage::disk('public')->delete($student->avatar);
                }
                $student->delete();
                $deleted++;
            } else {
                $skipped++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$deleted} students deleted successfully. {$skipped} skipped (have active bookings)."
        ]);
    }
}
