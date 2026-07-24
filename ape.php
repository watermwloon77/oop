<?php
require_once 'Animal.php';

class Ape extends Animal {
    public $legs = 2; // Mengubah (override) jumlah kaki kera menjadi 2

    public function yell() {
        echo "Yell : Auooo<br>";
    }
}

?>