<?php

$fields = ['name', 'email', 'age', 'password'];
$errors = [];

for($i=0; $i<count($fields); $i++){
    $field = $fields[$i];
    if(empty(($_POST[$field]))){
        $errors[] = $field . " is required.";
    }
}

if(empty($errors)){
    if(strlen($_POST['name']) < 3){
        $errors[] = "Name must be at least 3 characters long.";
    }
    if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
        $errors[] = "Email is not valid.";
    }
    if(!is_numeric($_POST['age']) || $_POST['age']<18){
        $errors[] = "Age must be a number and at least 18.";
    }
    if(strlen($_POST['password']) < 6){
        $errors[] = "Password must be at least 6 characters long.";
    }
}

if(!empty($errors)){
    echo "<h3>Errors:</h3><ul>";
    foreach($errors as $error){
        echo "<li>" . $error . "</li>";
    }
    echo "</ul>";
}
else{
    echo "<h3>Form submitted successfully!</h3>";
    echo "<p>Name: ". htmlspecialchars($_POST['name']) . "</p>";
    echo "<p>Email: ". htmlspecialchars($_POST['email']) . "</p>";
    echo "<p>Age: " . htmlspecialchars($_POST['age']) . "</p>";
}

?>