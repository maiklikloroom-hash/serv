<?php
class SubjectsController{
    public $model;

    public function __construct(){
        $this->model = new SubjectsModel;
    }

    public function redirect($url){
        header('Location: '.$url);
        exit;
    }

    public function index(){
        $subjects = $this->model->getSubjects();
        include 'views/subjects.php';
    }

    public function addSubject(){
        if(!empty($_POST['name'])){
            $this->model->addSubject();
        }
        $this->redirect($_SERVER['SCRIPT_NAME'].'/Subjects');
    }

    public function actions(){
        if(!empty($_POST['delete'])){
            $this->model->deleteSubject();
        }
        if(!empty($_POST['update']) && !empty($_POST['name'])){
            $this->model->updateSubject();
        }
        $this->redirect($_SERVER['SCRIPT_NAME'].'/Subjects');
    }
}
