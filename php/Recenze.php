<?php

class Recenze
{
    public $page_id;
    public $name;
    public $rating;
    public $date;
    public $comment;
    public $profile;

    /**
     * @param $page_id
     * @param $name
     * @param $rating
     * @param $date
     * @param $comment
     * @param $profile
     */
    public function __construct($page_id, $name, $rating, $date, $comment, $profile)
    {
        $this->page_id = $page_id;
        $this->name = $name;
        $this->rating = $rating;
        $this->date = $date;
        $this->comment = $comment;
        $this->profile = $profile;
    }
}