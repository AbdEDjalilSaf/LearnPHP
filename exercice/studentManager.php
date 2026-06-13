<?php

require 'student.php';

class StudentManager {
    private $students = [];

    public function addStudent(string $name,int $grade) {
        $this->students[$name] = new Student($name, $grade);
    }

    public function displayStudents() {
        if(empty($this->students)){
            echo "no students found";
        }
        foreach ($this->students as $student) {
            echo "student : {$student->getName()} : {$student->getGrade()} \n";

        }
    }

    public function removeStudents($name) {
        if(isset($this->students[$name])) {
            unset($this->students[$name]);          // unset remove it data from array
        }else {
            echo "the student you will remove it is not exist \n";
        }
    }

    public function updateGrade($name, $grade) {
        if(isset($this->students[$name])) {
            $this->students[$name]->setGrade($grade);
        }else {
            echo "the student you will update it is not exist \n";
        }
    }
    
}
