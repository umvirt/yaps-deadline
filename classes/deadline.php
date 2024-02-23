<?php

class Deadline {
function __construct($db){
$this->db=$db;
$this->dates=new DeadlineDates($db);
}

}
