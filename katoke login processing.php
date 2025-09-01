<?php
session_start();
$connection=mysqli_connect("localhost","root","","katoke");

$username=$_POST['username'];
$password=$_POST['password'];

$Error="";
$success="";
if($connection){
$statement=mysqli_stmt_init($connection);
$query="SELECT * FROM teachers WHERE ID=? AND password=?";
if(!mysqli_stmt_prepare($statement,$query)){
$Error="Some Errors Occured";
}
else{
    mysqli_stmt_bind_param($statement,"ss",$username,$password);
    mysqli_stmt_execute($statement);
    $result=mysqli_stmt_get_result($statement);
    if(mysqli_num_rows($result)>0){
      $_SESSION['username']=$username;
        $success="Login Succssfully";
    }
    else{
        $Error="Some Errors Occurred";
    }
  $results=array(
    "success"=>$success,
    "error"=>$Error
  );
  echo json_encode($results);
}
}