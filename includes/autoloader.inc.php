<?php

// spl_autoload_register('myAutoLoader');

// function myAutoLoader($className){
//     $path = "../classes/";
//     $extension = ".class.php";
//     $fullPath = $path . $className . $extension;

//     if(!file_exists($fullPath)){
//         error_log("path not found: ". $fullPath);
//         return false;
//     }
//     include_once $fullPath;
// }