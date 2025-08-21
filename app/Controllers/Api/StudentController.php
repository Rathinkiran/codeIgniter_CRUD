<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\StudentModel;

use function PHPUnit\Framework\isEmpty;

class StudentController extends ResourceController
{
    protected $modelName = "App\Models\StudentModel";
    protected $format = "json";

    //Add Student - POST
    public function addStudent()
    {
       $data = $this->request->getJson(true);
       
       if(empty($data))
       {
         $data = $this->request->getPost();
       }
       

       $name = isset($data['name']) ? $data['name'] : "";
       $email = isset($data['email']) ? $data['email'] : "";
       $phone_no = isset($data['phone_no']) ? $data['phone_no'] : "";

       if(empty($name) || empty($email))
       {
        //Display Errors
         return $this->respond([
            "status" => false,
            "message" => "Please provide the required fields (name , email)"
         ]);
       }
       
       if($this->checkStudentByEmail($email) || $this->checkStudentByPhone($phone_no))
       {
         return $this->respond([
            "status" => false,
            "message" => "Student with this credentials already exists",
         ]);
       }

       //Add student to DB
       if($this->model->insert([
            "name" => $name,
            "email" => $email,
            "phone_no" => $phone_no
       ])){
        //success block
         return $this->respond([
            "status" => true,
            "message" => "Successfully student has been added"
         ]);
       }else {
        //Failed block
         return $this->respond([
            "status" => false,
            "message" => "Failed to add students"
         ]);
       }


    }

    //List STudent - GET
    public function listStudents()
    {
       $students = $this->model->findAll();

      return $this->respond([
         "status" => true,
         "message" => "Students data",
         "data" => $students,
      ]);
    }

    //show single student data - GET
    public function getSingleStudentdata($student_id)
    {
       $student = $this->model->find($student_id);

       if(!empty($student))
       {
         return $this->respond([
            "status" => true,
            "data" => $student,
         ]);
       }

       return $this->respond([
         "status" => false,
         "message" => "Student with this ID does not exist",
       ]);
    }

    //update Student Data - PUT/PATCH
    public function updateStudent($student_id)
    {
       $student = $this->model->find($student_id);


       if(empty($student))
       {
         return $this->respond([
            "status" => false,
            "message" => "Student with this ID does not exist",
         ]);
       }

       $data = $this->request->getJson(true);

       if(empty($data))
       {
         $data = $this->request->getPost();
       }

       $updated_student = [
         "name" => isset($data['name']) && !empty($data['name']) ? $data['name'] : $student['name'],
         "email" => isset($data['email']) && !empty($data['email']) ? $data['email'] : $student['email'],
         "phone_no" => isset($data['phone_no']) && !empty($data['phone_no']) ? $data['phone_no'] : $student['phone_no'],
       ];
       
      //  if($this->checkStudentByEmail($data['email']) || $this->checkStudentByPhone($data['phone_no']))
      //  {
      //     return $this->respond([
      //       "status" => false,
      //       "message" => "Student with this credentials already exists",
      //    ]);
      //  }

       if($this->model->update($student_id , $updated_student))
       {
             return $this->respond([
            "status" => true,
            "message" => "updated student record successfully",
            
        ]);
       }else{

          return $this->respond([
            "status" => false,
            "message" => "Failed to update",
          ]);
       }

        

    }

    //Delete Student Data - DELETE
    public function deleteStudent($student_id)
    {
       $student = $this->model->find($student_id);

       if(empty($student))
       {
         return $this->respond([
            "status" => false,
            "message" => "Student does not exist"
         ]);
       }

       if($this->model->delete($student_id))
       {
         return $this->respond([
            "status" => false,
            "message" => "Deleted the student successfully"
         ]);
       }
       else{
         return $this->respond([
            "status" => false,
            "message" => "Failed to delete the student"
         ]);
       }
    }

    //check if tat mail-id already exists
    private function checkStudentByEmail($email)
    {
      return $this->model->where("email" , $email)->first();
    }

    private function checkStudentByPhone($phone_no)
    {
      return $this->model->where("phone_no" , $phone_no)->first();
    }
}
