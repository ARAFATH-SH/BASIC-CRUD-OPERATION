<?php
    // 1
    // function findMin($arr){
    //     $min = $arr[0];
    //     for($i=0; $i<count($arr); $i++){
    //         if($arr[$i] < $min){
    //             $min = $arr[$i];
    //         }
    //     }
    //     return $min;
    // }

    // $arr = [5, 2, 8, 1, 9];
    // echo "The  minimum value in the array is: " . findMin($arr);

    // 2
    // function CountVowels($str){
    //     $count = 0;
    //     for($i=0; $i<strlen($str); $i++){

    //         if($str[$i] == 'a' || $str[$i] == 'e' || $str[$i] == 'i' || $str[$i] == 'o' || $str[$i] == 'u' ||
    //            $str[$i] == 'A' || $str[$i] == 'E' || $str[$i] == 'I' || $str[$i] == 'O' || $str[$i] == 'U')
    //            {
    //             $count++;
    //            }
    //     }
    //     return $count;
    // }

    // $input = trim(fgets(STDIN));
    // echo "The number of vowels in the string is: " . CountVowels($input);

    // 3
    // $Student = array("Zinain"=> 80, "Aung Aung"=> 90, "Mya Mya"=> 65, "Ko Ko"=> 85 , "Ma Ma"=> 95);

    // foreach($Student as $name => $marks){

    //     if($marks < 70){
    //         echo $name . "\n";
    //     }

    // }

    // BASIC OOP
    // class Car{
    //     public $brand;
    //     public $price;

    //     public function __construct($brand, $price){
    //         $this->brand = $brand;
    //         $this->price = $price;
    //     }

    //     public function displayInfo(){
    //         echo "Brand: " . $this->brand . "\n";
    //         echo "Price: " . $this->price . "\n";
    //     }
    // }

    // $BMW = new Car("BMW", 50000);
    // $BMW->displayInfo();

    // INHERITANCE
    // class Person{

    //     public $name;
    //     public $role;

    //     public function __construct($name, $role){
    //         $this->name = $name;
    //         $this->role = $role;
    //     }

    //     public function get_role(){
    //         echo "Name: " . $this->name . "\n";
    //         echo "Role: " . $this->role . "\n";
    //     }

    // }

    // class Student extends Person{
    //     public $id;

    //     public function __construct($name, $role, $id){
    //         $this->name = $name;
    //         $this->role = $role;
    //         $this->id = $id;
    //     }

    //     public function print(){
    //         echo "ID: " . $this->id . "\n";
    //     }

    // }

    // $zinain = new Student("Zinain", "Student", 243);

    // $zinain->get_role();
    // $zinain->print();

    // POLYMORPHISM
    // class Shape{
    //     public $shape;

    //     public function __construct($shape){
    //         $this->shape = $shape;
    //     }
    //     public function area($length, $width){
            
    //     }
    // }

    // class Rectangle extends Shape{
    //     public function __construct($shape){
    //         $this->shape = $shape;
    //     }
    //     public function area($length, $width){
    //         echo $this->shape . ": " . ($length * $width) . "\n";
    //     }
    // }

    // class Circle extends Shape{
    //     public function __construct($shape){
    //         $this->shape = $shape;
    //     }
    //     public function area($pi, $radius){
    //         echo $this->shape . ": " . ($pi * $radius * $radius) . "\n";
    //     }
    // }

    // $circle = new Circle("Circle");
    // $circle->area(3.14, 5);

    // $rec = new Rectangle("Rectangle");
    // $rec->area(3.14, 5);

    // ABSTRACTION
    // abstract class Car {
    //     public $name;

    //     public function __construct($name) {
    //         $this->name = $name;
    //     }
    //     abstract public function intro();
    // }

    // class Audi extends Car {
    //     public function intro() {
    //         return "German quality! I'm an $this->name!";
    //     }
    // }

    // $audi = new Audi("Audi");
    // echo $audi->intro();
    // echo "\n";

    //INTERFACE
    // interface Car {
    //     public function intro();
    // }

    // class Audi implements Car {
    //     public $name;
    //     public function __construct($name) {
    //         $this->name = $name;
    //     }
    //     public function intro() {
    //         return "German quality! I'm an $this->name!";
    //     }
    // }

    // $audi = new Audi("Audi");
    // echo $audi->intro();
    // echo "\n"

?>