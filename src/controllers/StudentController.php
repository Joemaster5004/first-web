<?php 
    require_once __DIR__ . '/../config/Databases.php';
    require_once __DIR__ . '/../models/Student.php';

    class StudentController {
        private Student $student;

        public function __construct()
        {
            $database = new Databases;
            $db = $database->connect();

            $this->student = new Student($db);
        }

        public function index(): void {
            $students = $this->student->getAll();
            require __DIR__ .'/../views/student/index.php';
        }
    }
?>