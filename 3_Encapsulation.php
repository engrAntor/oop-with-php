<?php

class Employee {
    private $name;
    private $salary;

    public function __construct($name, $salary) {
        $this->name = $name;
        $this->setSalary($salary);
    }

    public function getSalary() {
        return $this->salary;
    }

    public function setSalary($amount) {
        if ($amount > 0) {
            $this->salary = $amount;
        } else {
            echo "Error: Salary must be positive.\n";
        }
    }

    public function getName() {
        return $this->name;
    }
}

$emp = new Employee("Antor", 50000);
echo $emp->getName() . "'s Salary: " . $emp->getSalary() . "\n";

$emp->setSalary(-100); 
?>