<?php

//interface for signup and contact form
Interface ValidationInterface{
    public function is_input_empty();
    public function is_email_invalid();
    public function validFName();
    public function doValidation();
}