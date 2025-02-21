<?php

require_once __DIR__ .  '/../includes/config.php';
class Controller{

    public function view($path, $data = []){
        if(!empty($data)){
            extract($data);
        }
    
        $filepath = VIEWS_PATH . $path . ".php";
        error_log("Looking for file: " . $filepath);
      
        if(file_exists($filepath)){
            include $filepath;
        } else {
            error_log("View file not found: " . $filepath);
        }

    }
    
   public function load_model($model){
        $model_path = CLASSES_PATH . strtolower($model) . ".class.php";
        
        if(file_exists($model_path)) {
            require_once $model_path;
            return new $model();
        }
        
        error_log("Model not found: " . $model_path);
        return false;
    }
}
    
    
    
    // public function view($path, $data = []){
    //     if(!empty($data)){
    //         extract($data);
    //     }
    //     $filepath = "../" . $path . ".php";
    //     if(file_exists($filepath)){
    //         include $filepath;
    //     } else {
    //         error_log("View file not found: " . $filepath);
    //     }
        // if(file_exists("../". $path . ".php")){
        //     include "../". $path . ".php";
        // }else {
        //     error_log("View file not found: " . $filepath);
        // }
    
    //}
    // public function load_model($model){
    //     $model_path = strtolower($model) . ".class.php";
        
    //     if(file_exists($model_path)) {
    //         include $model_path;
    //         return new $model();
    //     }
        
    //     error_log("Model not found: " . $model_path);
    //     return false;
    // }

    // public function load_model($model){
    //     if(file_exists(strtolower($model). ".class.php"))
    //     {
    //         include strtolower($model). ".class.php";
    //         return $a =  new $model();
    
    //     }
    //     return false;
    // }

    //}


