<?php
include_once 'models/students.php';
include_once 'models/subjects.php';
include_once 'models/uspishinst.php';

class ApiController{
    public function __construct(){
        $this->install();
    }

    private function install(){
        $m = new Model;
        $tables = [
            'groups' => 'name VARCHAR(255) NOT NULL',
            'students' => 'name VARCHAR(255) NOT NULL, group_id INT NOT NULL',
            'subjects' => 'name VARCHAR(255) NOT NULL',
            'uspishnist' => 'student_id INT NOT NULL, subject_id INT NOT NULL, grade INT NOT NULL'
        ];
        foreach($tables as $table => $columns){
            $m->db_query("CREATE TABLE IF NOT EXISTS `$table` (id INT NOT NULL AUTO_INCREMENT PRIMARY KEY, $columns) DEFAULT CHARSET=utf8");
        }
        if(!$m->db_select_array("SELECT id FROM `groups` LIMIT 1")){
            $m->db_query("INSERT INTO `groups` (name) VALUES ('Группа 1'), ('Группа 2')");
        }
    }

    private function json($data){
        header('Content-Type: application/json; charset=utf-8');
        die(json_encode($data));
    }

    private function filled($keys){
        foreach($keys as $k){
            if(!isset($_POST[$k]) || $_POST[$k] === ''){
                return false;
            }
        }
        return true;
    }

    public function students(){
        $m = new StudentsModel;
        $this->json(['students' => $m->getStudentsFromDB(), 'groups' => $m->getGroups()]);
    }

    public function addStudent(){
        $ok = $this->filled(['name', 'group_id']);
        if($ok){
            (new StudentsModel)->addStudentToDB();
        }
        $this->json($ok);
    }

    public function updateStudent(){
        $ok = $this->filled(['update', 'name', 'group_id']);
        if($ok){
            (new StudentsModel)->updateStudent();
        }
        $this->json($ok);
    }

    public function deleteStudent(){
        $ok = $this->filled(['delete']);
        if($ok){
            (new StudentsModel)->deleteStudentFromDB();
        }
        $this->json($ok);
    }

    public function subjects(){
        $this->json(['subjects' => (new SubjectsModel)->getSubjects()]);
    }

    public function addSubject(){
        $ok = $this->filled(['name']);
        if($ok){
            (new SubjectsModel)->addSubject();
        }
        $this->json($ok);
    }

    public function updateSubject(){
        $ok = $this->filled(['update', 'name']);
        if($ok){
            (new SubjectsModel)->updateSubject();
        }
        $this->json($ok);
    }

    public function deleteSubject(){
        $ok = $this->filled(['delete']);
        if($ok){
            (new SubjectsModel)->deleteSubject();
        }
        $this->json($ok);
    }

    public function records(){
        $m = new UspishinstModel;
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        $this->json([
            'records' => $m->getRecords($search),
            'students' => $m->getStudents(),
            'subjects' => $m->getSubjects()
        ]);
    }

    public function addRecord(){
        $ok = $this->filled(['student_id', 'subject_id', 'grade']);
        if($ok){
            (new UspishinstModel)->addRecord();
        }
        $this->json($ok);
    }

    public function updateRecord(){
        $ok = $this->filled(['update', 'student_id', 'subject_id', 'grade']);
        if($ok){
            (new UspishinstModel)->updateRecord();
        }
        $this->json($ok);
    }

    public function deleteRecord(){
        $ok = $this->filled(['delete']);
        if($ok){
            (new UspishinstModel)->deleteRecord();
        }
        $this->json($ok);
    }
}
