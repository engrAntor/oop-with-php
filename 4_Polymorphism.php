<?php

class Animal {
    public function makeStylesound() {
        echo "Some generic animal sound\n";
    }
}

class Dog extends Animal {
    public function makeStylesound() {
        echo "Bark! Bark!\n";
    }
}

class Cat extends Animal {
    public function makeStylesound() {
        echo "Meow! Meow!\n";
    }
}

$animals = [new Dog(), new Cat()];

foreach ($animals as $animal) {
    $animal->makeStylesound();
}
?>