<?php

abstract class Category{
    abstract public function getMyCategory();
}

class Attualita extends Category{
    public function getMyCategory(){
        echo "si parla di cio che accade nel mondo";
    }
}

class Sport extends Category{
    public function getMyCategory(){
        echo "si parla di cose che nn mi piacciono";
    }
}

class Gossip extends Category{
    public function getMyCategory(){
        echo "si parla di cose degli altri";
    }
}

class Storia extends Category{
    public function getMyCategory(){
        echo "si parla di cose passate";
    }
}

$argomento = new Attualita();
$argomento->getMyCategory();