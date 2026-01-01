<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('data')
            ->where('teacher_id', auth()->id())
            ->get();

        return view('dashbord', compact('students'));
    }

    // إنشاء طالب
    public function create(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'the_surah'    => 'nullable|string|max:255',
            'the_ayah'     => 'nullable|integer',
        ]);

        // تحقق من تكرار السورة والآية لنفس الطالب (هنا طالب جديد فقط، يعني لا حاجة للرقم المعرّف بعد)
        // لأن طالب جديد لا يوجد لديه بيانات سابقة، التخزين يتم مباشرة

        $student = DB::transaction(function () use ($validated) {

            $student = Student::create([
                'student_name' => $validated['student_name'],
                'teacher_id'   => auth()->id(),
            ]);

            $student->data()->create([
                'the_surah' => $validated['the_surah'] ?? null,
                'the_ayah'  => $validated['the_ayah'] ?? null,
            ]);

            return $student;
        });

        return response()->json([
            'id' => $student->student_id
        ]);
    }

    // تعديل طالب
    public function update(Request $request, $id)
    {
        $student = Student::with('data')
            ->where('student_id', $id)
            ->where('teacher_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'the_surah'    => 'nullable|string|max:255',
            'the_ayah'     => 'nullable|integer',
        ]);

        // ===== تحقق من تكرار السورة والآية للطالب نفسه =====
        $existing = $student->data()
            ->where('the_surah', $validated['the_surah'])
            ->where('the_ayah', $validated['the_ayah'])
            ->first();

        if ($existing) {
            return response()->json([
                'error' => 'هذه السورة والآية مسجلة مسبقًا لهذا الطالب.'
            ], 422);
        }

        DB::transaction(function () use ($student, $validated) {

            $student->update([
                'student_name' => $validated['student_name'],
            ]);

            $student->data()->updateOrCreate(
                ['student_id' => $student->student_id],
                [
                    'the_surah' => $validated['the_surah'] ?? null,
                    'the_ayah'  => $validated['the_ayah'] ?? null,
                ]
            );
        });

        return response()->json(['success' => true]);
    }

    // حذف طالب
    public function destroy($id)
    {
        $student = Student::where('student_id', $id)
            ->where('teacher_id', auth()->id())
            ->firstOrFail();

        $student->delete();

        return response()->json(['success' => true]);
    }
}
