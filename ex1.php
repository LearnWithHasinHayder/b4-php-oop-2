<?php 
include_once "class-message.php";
include_once "class-notification-message.php";

$em = new \App\Email\Message();
$em->intro();

$nm = new \App\Notification\Message();
$nm->intro();