<?php

namespace App\Http\Controllers;

use App\Models\NstpStudentSerialNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SerialNumberVerificationController extends Controller
{
    public function __invoke(Request $request): View
    {
        $validated = $request->validate([
            'student_name' => ['nullable', 'string', 'max:160'],
        ]);
        $searched = $request->filled('student_name');
        $serialRecord = null;

        if ($searched) {
            $studentName = Str::lower(preg_replace('/\s+/u', ' ', trim($validated['student_name'])) ?? '');
            $serialRecord = NstpStudentSerialNumber::with([
                'student.studentProfile', 'release.component', 'enrollment.section',
            ])->whereHas('student', fn ($students) => $students->whereRaw('LOWER(TRIM(name)) = ?', [$studentName]))
                ->latest('id')
                ->first();
        }

        return view('serial-number-verification', compact('serialRecord', 'searched'));
    }
}
