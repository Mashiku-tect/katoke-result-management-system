<?php
$connection=mysqli_connect("localhost","root","","katoke");
$ID=$_POST['ID'];
$firstname=$_POST['firstname'];
$lastname=$_POST['lastname'];
$password=$_POST['password'];
$Erros="";
$success="";
if($connection){
    $statement=mysqli_stmt_init($connection);
    $query="INSERT INTO teachers(ID,Firstname,Lastname,password) VALUES(?,?,?,?)";
    if(!mysqli_stmt_prepare($statement,$query)){
    $Erros="Some Erros Occured";
    }
    else{
        mysqli_stmt_bind_param($statement,"ssss",$ID,$firstname,$lastname,$password);
        mysqli_stmt_execute($statement);
        $success="User Succssfully Registered";
      
    }
    $result=array(
        "error"=>$Erros,
        "success"=>$success
    );
    echo json_encode($result);
}

