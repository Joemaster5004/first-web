<?php 
    require_once __DIR__ . '/../config/Databases.php';
    require_once __DIR__ . '/../models/Student.php';

    //class
    class StudentController {
        //attibute
        private Student $student;

        public function __construct()
        {
            $database = new Databases;
            $db = $database->connect();

            $this->student = new Student($db);
        }

        //หน้าแรก
        public function index(): void {
            $students = $this->student->getAll();
            require __DIR__ .'/../views/student/index.php';
        }
        //หน้าฟอร์มเพิ่มข้อมูล
        public function create(): void {
            require __DIR__ .'/../views/student/create.php';
        }
        //หน้าบันทึกข้อมูลเข้าฐานข้อมูล
        public function store(): void {
            //$this->checkPost();

            $stdname = trim($_POST['stdname'] ?? '');
            $major = trim($_POST['major'] ?? '');
            $tel = trim($_POST['tel']);

            if($stdname === '' || $major === '' || $tel === ''){
                exit('กรุณากรอกข้อมูลให้ครบถ้วน!');
            }

            $this->student->create($stdname,$major,$tel);
            header('Location: index.php');
            exit;
        }

        //ลบข้อมูล
        public function delete(): void {
            $id = (int) ($_POST['id'] ?? 0);
            if($id <= 0){
                exit('รหัสไม่ถูกต้อง');
            }
            $this->student->delete($id);
            header('Location: index.php');
            exit;
        }
    }
?>