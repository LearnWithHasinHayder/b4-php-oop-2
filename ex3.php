<?php
class GeneralAccount {
    private $balance;
    private $limit;
    private $total;

    function __construct($initialBalance) {
        $this->balance = $initialBalance;
        $this->limit = 100000;
        $this->total = 0;
    }

    function getBalance() {
        return $this->balance;
    }

    function deposit($amount) {
        $this->balance += $amount;
    }

    function withdraw($amount) {
        if (($amount + $this->total) > $this->limit) {
            echo "GA Overlimit Error. Current Balance = {$this->balance}\n";
            return;
        }
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
            $this->total += $amount;
            echo "Successfully withdrawn {$amount}. Current Balance = {$this->balance}\n";
        } else {
            echo "Insufficient Balance\n";
        }
    }
}

class StudentAccount {
    private $balance;
    private $limit;
    private $total;

    function __construct($initialBalance) {
        $this->balance = $initialBalance;
        $this->limit = 25000;
        $this->total = 0;
    }

    function getBalance() {
        return $this->balance;
    }

    function deposit($amount) {
        $this->balance += $amount;
    }

    function withdraw($amount) {
        if (($amount + $this->total) > $this->limit) {
            echo "Student Overlimit Error. Current Balance = {$this->balance}\n";
            return;
        }
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
            $this->total += $amount;
            echo "Successfully withdrawn {$amount}. Current Balance = {$this->balance}\n";
        } else {
            echo "Insufficient Balance\n";
        }
    }
}

class CurrentAccount {
    private $balance;
    private $limit;
    private $total;

    function __construct($initialBalance) {
        $this->balance = $initialBalance;
        $this->limit = 0;
        $this->total = 0;
    }

    function getBalance() {
        return $this->balance;
    }

    function deposit($amount) {
        $this->balance += $amount;
    }

    function withdraw($amount) {
        // if(($amount + $this->total)> $this->limit){
        //     echo "Student Overlimit Error. Current Balance = {$this->balance}\n";
        //     return;
        // }
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
            $this->total += $amount;
            echo "Successfully withdrawn {$amount}. Current Balance = {$this->balance}\n";
        } else {
            echo "Insufficient Balance\n";
        }
    }
}

// $ga = new GeneralAccount(200000);
// $ga->withdraw(50000);
// $ga->withdraw(50000);
// $ga->withdraw(1);

// $sa = new StudentAccount(100000);
// $sa->withdraw(10000);
// $sa->withdraw(10000);
// $sa->withdraw(10000);

$ca = new CurrentAccount(10000000);
$ca->withdraw(10000000);