<?php

class router{
    protected $controller = 'test';
    protected $method = 'index'; 

    protected $params = [];

    public function __construct(){
        $this->parseUrl();
    }

    public function parseUrl(){
        if(isset($_GET['url']));
    }
}