<?php 
interface Flyable{
    function fly();
}
interface Swimmable{
    function swim();
}
interface Runnable{
    function run();
}

class Fish implements Swimmable{
    function swim(){}
}
class Human implements Swimmable, Runnable{
    function swim(){}
    function run(){}
}
class Bird implements Flyable{
    function fly(){}
}
class Cat implements Runnable{
    function run(){}
}

