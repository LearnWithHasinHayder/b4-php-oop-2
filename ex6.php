<?php
interface Accountable{
    function __construct($initialBalance);
    function getBalance();
    function deposit($amount);
    function withdraw($amount);
}

abstract class Account implements Accountable {
    private $balance;
    protected $limit;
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
        if ($this->limit > 0) {
            if (($amount + $this->total) > $this->limit) {
                echo "Overlimit Error. Current Balance = {$this->balance}\n";
                return;
            }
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

class GeneralAccount extends Account {
    function __construct($initialBalance) {
        parent::__construct($initialBalance);
        $this->limit = 100000;
    }
}

class StudentAccount extends Account {
    function __construct($initialBalance) {
        parent::__construct($initialBalance);
        $this->limit = 25000;
    }
}

class CurrentAccount extends Account {
    function __construct($initialBalance) {
        parent::__construct($initialBalance);
        $this->limit = 0;
    }
}

$ga = new GeneralAccount(200000);
$ga->withdraw(50000);
$ga->withdraw(50000);
$ga->withdraw(1);

$sa = new StudentAccount(100000);
$sa->withdraw(10000);
$sa->withdraw(10000);
$sa->withdraw(5000);

$ca = new CurrentAccount(10000000);
$ca->withdraw(10000000);

// $ac = new Account(10000);