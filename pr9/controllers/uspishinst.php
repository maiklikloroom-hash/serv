<?php
class UspishinstController{
    public $model;

    public function __construct(){
        $this->model = new UspishinstModel;
    }

    public function redirect($url){
        header('Location: '.$url);
        exit;
    }

    public function index(){
        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        $records = $this->model->getRecords($search);
        $students = $this->model->getStudents();
        $subjects = $this->model->getSubjects();
        include 'views/uspishinst.php';
    }

    public function addRecord(){
        if(!empty($_POST['student_id']) && !empty($_POST['subject_id']) && isset($_POST['grade']) && $_POST['grade'] !== ''){
            $this->model->addRecord();
        }
        $this->redirect($_SERVER['SCRIPT_NAME'].'/Uspishinst');
    }

    public function actions(){
        if(!empty($_POST['delete'])){
            $this->model->deleteRecord();
        }
        if(!empty($_POST['update']) && !empty($_POST['student_id']) && !empty($_POST['subject_id']) && isset($_POST['grade']) && $_POST['grade'] !== ''){
            $this->model->updateRecord();
        }
        $this->redirect($_SERVER['SCRIPT_NAME'].'/Uspishinst');
    }
}
