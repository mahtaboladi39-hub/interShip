<?php 

class Animal {
	protected $kind = '';
    protected $name = '';
    protected $speed = 0;
    protected $sounds = [];
	
		
public function __construct ($name){
	
	$this -> name = $name;
	
}

public function speak (){
	
	if(!empty($this->sounds)){
		$randomSound = $this -> sounds[array_rand($this->sounds)];
		echo $this->kind . " name is  " . $this->name . " says: " . $randomSound;
	}
	else {
            echo $this->kind . " name is  " . $this->name . " cant speak.";
    }
}
	
	
};


class Cow extends Animal{
		
	public function __construct($name) {
	
	
		parent :: __construct($name);
		
		$this -> kind = "cow";
		$this -> sounds =["mooaaaa", "moo", "moooo"];
		
		
		
		
	}
    

	
	
	
	
}
$newCow = new Cow('Gertie');
$newCow->speak();


?>