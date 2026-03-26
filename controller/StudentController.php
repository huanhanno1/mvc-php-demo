<?php
require_once "model/Student.php";

class StudentController {
    public function index() {
        $studentModel = new Student();
        $students = $studentModel->getAllStudents();

        require "view/student_view.php";
    }
}