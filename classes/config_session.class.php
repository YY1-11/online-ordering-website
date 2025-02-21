<?php
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode',1);

class Session{
    
    private function session_set_cookie_params() {
        session_set_cookie_params([
            'lifetime' => 3600,
            'domain'=> 'localhost',
            'path'=> '/',
            'secure'=> true,
            'httponly'=> true,
        ]);
    }

    public function __construct() {
        $this->session_set_cookie_params();
        session_start();

        if(isset($_SESSION["user_id"])){
            if(!isset($_SESSION["last_regeneration"])){
                $this->regenerate_session_id_loggedin();
            }else{
                $interval = 60 * 60;
                if(time() - $_SESSION["last_regeneration"] >= $interval){
                    $this->regenerate_session_id();
                }
            }
        }else {
            if(!isset($_SESSION["last_regeneration"])){
                $this->regenerate_session_id();
            }else{
                $interval = 60 * 60; // 1hr session
                if(time() - $_SESSION["last_regeneration"] >= $interval){
                    $this->regenerate_session_id();
                }
            }
        }
    }

    public function regenerate_session_id() {
        session_regenerate_id(true);
        $_SESSION["last_regeneration"] = time(); 
    }

    public function regenerate_session_id_loggedin() {
        session_regenerate_id(true);
        $_SESSION["last_regeneration"] = time();
    }
}