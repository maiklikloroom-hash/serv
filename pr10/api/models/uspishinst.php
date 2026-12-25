<?php
class UspishinstModel extends Model{

    public function getStudents(){
        return $this->db_select_array("SELECT id, name FROM students ORDER BY name");
    }

    public function getSubjects(){
        return $this->db_select_array("SELECT id, name FROM subjects ORDER BY name");
    }

    public function getRecords($search = ''){
        $where = '';
        if($search !== ''){
            $q = mysqli_real_escape_string($this->link, $search);
            $where = "WHERE s.name LIKE '%$q%' OR sb.name LIKE '%$q%' OR u.grade LIKE '%$q%'";
        }
        return $this->db_select_array("SELECT u.id, u.student_id, u.subject_id, u.grade, s.name AS student, sb.name AS subject FROM uspishnist u JOIN students s ON s.id = u.student_id JOIN subjects sb ON sb.id = u.subject_id $where ORDER BY u.id");
    }

    public function addRecord(){
        $student_id = (int)$_POST['student_id'];
        $subject_id = (int)$_POST['subject_id'];
        $grade = (int)$_POST['grade'];
        $this->db_query("INSERT INTO uspishnist (student_id, subject_id, grade) VALUES ($student_id, $subject_id, $grade)");
    }

    public function updateRecord(){
        $id = (int)$_POST['update'];
        $student_id = (int)$_POST['student_id'];
        $subject_id = (int)$_POST['subject_id'];
        $grade = (int)$_POST['grade'];
        $this->db_query("UPDATE uspishnist SET student_id = $student_id, subject_id = $subject_id, grade = $grade WHERE id = $id");
    }

    public function deleteRecord(){
        $id = (int)$_POST['delete'];
        $this->db_query("DELETE FROM uspishnist WHERE id = $id");
    }
}
