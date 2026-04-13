<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'nis'               => 'required|string|unique:students,nis',
            'kelas'             => 'required|string|max:10',
            'parent_phone'      => 'nullable|string|max:20',
            'telegram_chat_id'  => 'nullable|string|max:30',
        ]);

        $student = Student::create([
            'name'              => $request->name,
            'nis'               => $request->nis,
            'kelas'             => $request->kelas,
            'parent_phone'      => $request->parent_phone,
            'telegram_chat_id'  => $request->telegram_chat_id,
            'card_code'         => 'STD-' . str_pad(Student::count() + 1, 6, '0', STR_PAD_LEFT),
        ]);

        return redirect()->route('students.index')
                         ->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'nis'               => [
                'required',
                'string',
                Rule::unique('students')->ignore($student->id),
            ],
            'kelas'             => 'required|string|max:10',
            'parent_phone'      => 'nullable|string|max:20',
            'telegram_chat_id'  => 'nullable|string|max:30',
        ]);

        $student->update([
            'name'              => $request->name,
            'nis'               => $request->nis,
            'kelas'             => $request->kelas,
            'parent_phone'      => $request->parent_phone,
            'telegram_chat_id'  => $request->telegram_chat_id,
        ]);

        return redirect()->route('students.index')
                         ->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Siswa berhasil dihapus!');
    }

    public function idcard(Student $student)
    {
        return view('students.idcard', compact('student'));
    }
}