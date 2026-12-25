<?php
class SubjectsModel extends Model{

    public function getSubjects(){
        return $this->db_select_array("SELECT id, name FROM subjects ORDER BY id");
    }

    public function addSubject(){
        $name = mysqli_real_escape_string($this->link, $_POST['name']);
        $this->db_query("INSERT INTO subjects (name) VALUES ('$name')");
    }

    public function updateSubject(){
        $id = (int)$_POST['update'];
        $name = mysqli_real_escape_string($this->link, $_POST['name']);
        $this->db_query("UPDATE subjects SET name = '$name' WHERE id = $id");
    }

    public function deleteSubject(){
        $id = (int)$_POST['delete'];
        $this->db_query("DELETE FROM uspishnist WHERE subject_id = $id");
        $this->db_query("DELETE FROM subjects WHERE id = $id");
    }
}
