<?php
 class person {
   public $name;


public function __construct($name) {
 $this->name = $name ;
echo "constructor called. name is set to: " .$this->name . "<br>";
}


public Function __destruct() {
 echo "destructor called. object for " . $this->name . "is destroyed . <br>";
}

public function greet () {
 echo "hello , my name is " . $this->name . "<br>";
}
}

$p1 = new Person("Alice");
$p1-> greet();

$p2 = new person ("Bob");
$p2 -> greet();
?>

