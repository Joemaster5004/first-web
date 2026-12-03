<?php
    //class
    class Student {
        //attibute
        private PDO $conn;

        public function __construct(PDO $db)
        {
            $this->conn = $db;
        }

        //method
        public function getAll(): array {
            $sql = "SELECT * FROM students";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        //create
        public function create(
            string $stdname, 
            string $major, 
            string $tel): bool {
            $sql = "INSERT INTO students (stdname, major, tel)
                    VALUE (:stdname, :major, :tel)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                'stdname' => $stdname,
                'major' => $major,
                'tel' => $tel
            ]);
        }

        //delete
        public function delete(int $id): bool {
            $sql = "DELETE FROM students WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                'id' => $id
            ]);
        }
    }
?>