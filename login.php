<?php
session_start();
session_destroy();

header('Locate: login.php');

    if(isset($_POST['submit'])){
         $email = $_POST['emailName'];
         $password = $_POST['passValue'];
         $password_dyalk = "firas123";
        if(empty($email) || empty($password)){
            echo "rah nsiti chi haja";
        }else if (preg_match("/\w+(@emsi.ma){1}$/", $email ) == 0){
            echo "hada machi email ta3 l emsi";
        }else if ($password != $password_dyalk){
        echo "rak ghlati f lmot de pass a m3alm";
        }
        else{
           session_start();
           $_SESSION['email'] = $email;
           header('Location: home.php');
        }
    }else{
       echo "a sir dir login am3alm";
   }
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <form action=""  method="POST">
  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" name="emailName"  class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
    
  </div>
  <div class="form-group">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" name="passValue" class="form-control" id="exampleInputPassword1" placeholder="Password">
  </div>
  <button name="submit" type="submit" class="btn btn-primary">Submit</button>
</form>
</body>
</html>