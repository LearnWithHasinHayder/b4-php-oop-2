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

$john = new Human();
$jane = new Human();
$meow = new Cat();
$tommy = new Bird();
$nemo = new Fish();

function runningCompetition($participant){
    if($participant instanceof  Human){
        echo "Human, You can participate".PHP_EOL;
    }
    if($participant instanceof  Cat){
        echo "Cat, You can participate too".PHP_EOL;
    }
}

runningCompetition($john);
runningCompetition($jane);
runningCompetition($meow);