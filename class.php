<?php
class Book{

public $author;
public $title;


public function GetInfo() {

    echo "Book" . $this->title . " Author " . $this->author . "<br>";

    
}


};

$myBook = new Book();
$myBook -> title = "shahname";
$myBook -> author = "ferdosi";

$myBook -> GetInfo();








?>