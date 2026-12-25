<?php
class StudentsController{
    public $model;

    public function __construct(){
        $this->model = new StudentsModel;
    }

    public function index(){
        include 'views/default.php';
    }

    public function getData(){
        header('Content-Type: application/json; charset=utf-8');
        die(json_encode([
            'students' => $this->model->getStudentsFromDB(),
            'groups' => $this->model->getGroups()
        ]));
    }

    public function addStudent(){
        if(!empty($_POST['name']) && !empty($_POST['group_id'])){
            $this->model->addStudentToDB();
        }
        die(json_encode(true));
    }

    public function actions(){
        if(!empty($_POST['delete'])){
            $this->model->deleteStudentFromDB();
        }
        if(!empty($_POST['update']) && !empty($_POST['name']) && !empty($_POST['group_id'])){
            $this->model->updateStudent();
        }
        die(json_encode(true));
    }
}
