<?php

class User
{
    public $name;
    public $email;
    public $profile;
    public $pass;
    public $id;

    /**
     * @param $name
     * @param $email
     * @param $profile
     * @param $pass
     * @param $id
     */
    public function __construct($name, $email, $profile, $pass, $id)
    {
        $this->name = $name;
        $this->email = $email;
        $this->profile = $profile;
        $this->pass = $pass;
        $this->id = $id;
    }
}