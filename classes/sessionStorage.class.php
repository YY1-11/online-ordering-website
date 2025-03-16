<?php

include 'interface/storageInterface.php';

class sessionStorage implements StorageInterface, Countable{
    protected $bucket;

    //initialise session storage with a default bucket
    public function __construct($bucket = 'default'){
        if(!isset($_SESSION[$bucket])){
            $_SESSION[$bucket] = [];
        }

        $this->bucket = $bucket;
    }

    //store a value in session with a given index
    public function set($index, $value){
        $_SESSION[$this->bucket][$index] = $value;
    }

    //get value from session from a given index
    public function get($index){
        //if index dont exist then return null
        if(!$this->exists($index)){
            return null;
        }    
        //return value
        return $_SESSION[$this->bucket][$index];
    }

    //check if a index exists in the session
    public function exists($index){
        return isset($_SESSION[$this->bucket][$index]);
    }

    //get all values stored in the session
    public function all(){
        return $_SESSION[$this->bucket];
    }

    //remove a specific index from a session
    public function unset($index){
        if($this->exists($index)){
            unset($_SESSION[$this->bucket][$index]);
        }
    }

    //returns the number of values stored in the session
    public function count():int{
        return count($this->all());
    }

}