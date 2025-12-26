<?php 
include_once "class-message.php";
include_once "class-notification-message.php";

use App\Email\Message;
use App\Notification\Message as NMessage;

$em = new Message();
$em->intro();

$nm = new NMessage();
$nm->intro();