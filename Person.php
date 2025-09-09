<?php
class People
{
    public $name;
    public $surname;

    function __construct($name, $surname)
    {
        $this->name = $name;
        $this->surname = $surname;
    }
    function get_name()
    {
        return $this->name;
    }
    function get_surname()
    {
        return $this->surname;
    }
}

?>