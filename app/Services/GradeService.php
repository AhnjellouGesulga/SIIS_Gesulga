<?php

namespace App\Services;

class GradeService
{
    public function getGrades($id)
    {
        $grades = [
            1 => ['Math' => 89, 'Science' => 92],
            2 => ['Math' => 85, 'Science' => 88],
            3 => ['Math' => 90, 'Science' => 95],
        ];

        return $grades[$id] ?? ['message' => 'No grades found'];
    }
}
