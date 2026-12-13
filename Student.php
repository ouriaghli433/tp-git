<?php

class Student
{
    public $name;
    public $age;
    public $grade;

    public function __construct($name, $age, $grade)
    {
        $this->name = $name;
        $this->age = $age;
        $this->grade = $grade;
    }

    public function introduce()
    {
        echo "My name is {$this->name}, I am {$this->age} years old.";
    }

    public function getGrade()
    {
        return $this->grade;
    }
}

// Create objects
$student1 = new Student("Hamid", 23, "A");
$student2 = new Student("Ahmed", 21, "B");

// Call methods
$student1->introduce();

echo "<br>";

echo $student1->getGrade();

?>