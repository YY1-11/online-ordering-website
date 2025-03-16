<?php
ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);

//class to create a session
class Session {

    //set cookie parameters 
    private function session_set_cookie_params()
    {
        session_set_cookie_params([
            'lifetime' => 3600,
            'domain' => 'localhost',
            'path' => '/',
            'secure' => true,
            'httponly' => true,
        ]);
    }

    public function __construct()
    {
        $this->session_set_cookie_params();
        session_start();

        if (isset($_SESSION["user_id"])) {
            //for logged in users if theres no record of session being generated, regenerate the session
            if (!isset($_SESSION["last_regeneration"])) {
                $this->regenerate_session_id_loggedin();
            } else {
                //1 hr session
                $interval = 60 * 60;
                //if last regeneration time is more than 1 hr then regenrate session
                if (time() - $_SESSION["last_regeneration"] >= $interval) {
                    $this->regenerate_session_id();
                }
            }
        } else {
            //for not logged in users do the same
            if (!isset($_SESSION["last_regeneration"])) {
                $this->regenerate_session_id();

            } else {
                $interval = 60 * 30;
                if (time() - $_SESSION["last_regeneration"] >= $interval) {
                    $this->regenerate_session_id();

                }

            }
        }
    }

    public function regenerate_session_id()
    {
        //regenrate session id and delete the old session data 
        session_regenerate_id(true);
        //new session starts from the new time 
        $_SESSION["last_regeneration"] = time();
    }

    public function regenerate_session_id_loggedin()
    {
        session_regenerate_id(true);
        $_SESSION["last_regeneration"] = time();
    }
}