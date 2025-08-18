<?php
$conn = mysqli_connect('localhost', 'root', '', 'gzOo3');
if(!$conn){
    die('Connection error: ' . mysqli_connect_error());
}

$FirstName =  $_POST['FirstName'] ?? '';
$LastName =  $_POST['LastName'] ?? '';
$email =  $_POST['email'] ?? '';
$field =  $_POST['field'] ?? '';
$errors = [
    'FirstNameError' => '',
    'LastNameError' => '',
    'emailError' => '',
];
if(isset($_POST['submit'])){
    $FirstName =  mysqli_real_escape_string($conn, $_POST['FirstName'] ?? '');
    $LastName =  mysqli_real_escape_string($conn, $_POST['LastName'] ?? '');
    $email =  mysqli_real_escape_string($conn, $_POST['email'] ?? '');




    //echo $FirstName . ' ' . $LastName . ' ' . $email;

    

    if(empty($FirstName)){
        $errors['FirstNameError'] = 'First Name is empty';
    }elseif(empty($LastName)){
        $errors['LastNameError'] = 'Last Name is empty';
   }elseif(empty($email)){
        $errors['emailError'] = 'Email is empty';
     }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['emailError'] = 'Email is empty';

     }elseif (empty($_POST['field'])) {
    $errors['fieldError'] = 'Field is required';
}

     else{
      $sql = "INSERT INTO people (FirstName, LastName, Email, Field) 
        VALUES ('$FirstName', '$LastName', '$email', '$field')";

        if (mysqli_query($conn, $sql)) {
        header('Location: ' . $_SERVER['PHP_SELF'] );
    }else {
        echo 'Error: ' . mysqli_error($conn);
    }

    }
  
}
?>