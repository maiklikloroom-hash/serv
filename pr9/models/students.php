<?php
class StudentsModel extends Model{

    public function getStudentsFromDB(){
        return $this->db_select_array("SELECT s.id, s.name, s.group_id, g.name AS `group` FROM students s LEFT JOIN `groups` g ON g.id = s.group_id ORDER BY s.id");
    }

    public function getGroups(){
        return $this->db_select_array("SELECT id, name FROM `groups` ORDER BY id");
    }

    public function addStudentToDB(){
        $name = mysqli_real_escape_string($this->link, $_POST['name']);
        $group_id = (int)$_POST['group_id'];
        $this->db_query("INSERT INTO students (name, group_id) VALUES ('$name', $group_id)");
    }

    public function deleteStudentFromDB(){
        $id = (int)$_POST['delete'];
        $this->db_query("DELETE FROM students WHERE id = $id");
    }

    public function updateStudent(){
        $id = (int)$_POST['update'];
        $name = mysqli_real_escape_string($this->link, $_POST['name']);
        $group_id = (int)$_POST['group_id'];
        $this->db_query("UPDATE students SET name = '$name', group_id = $group_id WHERE id = $id");
    }
}
