<?php

namespace App\Services;

class StudentInfoService
{
    public function getStudents()
    {
        return [
            ['id' => 1, 'name' => 'John Mark Dela Cruz', 'course' => 'BSIT'],
            ['id' => 2, 'name' => 'Goerge Bugwak', 'course' => 'BSFI'],
            ['id' => 3, 'name' => 'Oplok Demaguba', 'course' => 'BSA']
        ];
    }
}
