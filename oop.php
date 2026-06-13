<?php


class Shape {

  protected $name;
  private $degree;

  public function __construct(){
    
  }
  public function setDegree($degree) {
    $this->degree = $degree;
  } 

  public function setName($name) {
    $this->name = $name;
  }
  
 public function rotate() {

 echo "rotate is {$this->degree} ...\n";

 }

 public function playSounds() {

echo "playSounds ...";

}


}


class Square extends Shape {

  public function __construct(){

  }

  public function playSounds() {

  echo "playSounds here ... {$this->name}";

  }




 
}

// Abstraction
interface Drawable {
    public function draw();
    public function resize();
}

// Implementation
class paint implements Drawable {
    public function draw() {
        echo "Drawing...";
    }

    public function resize() {
        echo "Resizing...";
    }
}



$circle = new Square();
$circle->setName("Square");
$circle->setDegree(45);
$circle->rotate();
$circle->playSounds();

