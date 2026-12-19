<?php
$f = 10 == "10";
$s = 10 === "10";
$t = "1" == "01";
$fourth = 100 == "1e2";
$fith = null == false;
$six = null === false;
$seven = 0 == "a";
$eight = 3.0 === 3;

var_dump($f); //думаю что верно
var_dump($s); //думаю что не верно
var_dump($t); //думаю что не верно
var_dump($fourth); //думаю что верно
var_dump($fith); //думаю что верно
var_dump($six); //думаю что верно
var_dump($seven); //думаю что не верно
var_dump($eight); //думаю что не верно
