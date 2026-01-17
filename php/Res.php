<?php

class Res
{
    public $jmeno;
    public $adresa;
    public $fotka;
    public $cislo;
    public $web;
    public $id;
    public $hodnoceni;

    /**
     * @param $jmeno
     * @param $adresa
     * @param $fotka
     * @param $cislo
     * @param $web
     * @param $id
     * @param $hodnoceni
     */
    public function __construct($jmeno, $adresa, $fotka, $cislo, $web, $id, $hodnoceni)
    {
        $this->jmeno = $jmeno;
        $this->adresa = $adresa;
        $this->fotka = $fotka;
        $this->cislo = $cislo;
        $this->web = $web;
        $this->id = $id;
        $this->hodnoceni = $hodnoceni;
    }
}