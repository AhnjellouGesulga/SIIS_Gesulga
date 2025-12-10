<?php

namespace App\Http\Controllers;

use App\Services\StudentInfoService;
use App\Services\GradeService;
use App\Services\MessageService;

class IntegrationController extends Controller
{
    protected $students;
    protected $grades;
    protected $message;

    public function __construct(
        StudentInfoService $students,
        GradeService $grades,
        MessageService $message
    ) {
        $this->students = $students;
        $this->grades = $grades;
        $this->message = $message;
    }

    public function systemMessage()
    {
        return response()->json($this->message->getMessage());
    }

    public function getStudents()
    {
        return response()->json($this->students->getStudents());
    }

    public function getStudentGrades($id)
    {
        return response()->json($this->grades->getGrades($id));
    }

    public function secureStudents()
    {
        return response()->json($this->students->getStudents());
    }
}
