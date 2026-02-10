<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Page load par data dikhane ke liye
    public function index() {
        $students = Student::latest()->get(); // Sabse naya data upar
        return view('welcome', compact('students'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'phone' => 'required'
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json(['message' => 'Mubarak ho! Student ka data MySQL mein save ho gaya hai.']);
    }
}