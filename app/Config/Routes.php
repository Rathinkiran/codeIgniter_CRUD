<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Api\StudentController;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//API Routes
$routes->group("api" , ["namespace" => "App\Controllers\Api"] , function($routes)
{
   //Add Student api
   $routes->post("create-student" , [StudentController ::class , "addStudent"]);

   //List Students API
   $routes->get("students" , [StudentController ::class , "listStudents"]);


   //Single student data
   $routes->get("student/(:num)" , [StudentController::class , "getSingleStudentdata"]);

   //Update student API
   $routes->put("student/(:num)" , [StudentController ::class , "updateStudent"]);


   //Delete student API
   $routes->delete("student/(:num)" , [StudentController ::class , "deleteStudent"]);

});

