<?php
session_start();
$username=$_SESSION['username'];
$Error="";
$permission_denied="";
$permission_status="";

$subject=$_POST['subject'];
$year=$_POST['year'];
$semester=$_POST['semester'];

$connection=mysqli_connect("localhost","root","","katoke");
if($connection){
    $statement=mysqli_stmt_init($connection);
    $query="SELECT * FROM teachers_and_subjects WHERE teacher_ID=? AND Subject=? AND Class=?";
    if(!mysqli_stmt_prepare($statement,$query)){
       $Error="Some Errors Occured";
    }
    else{
      mysqli_stmt_bind_param($statement,"sss",$username,$subject,$year);
      mysqli_stmt_execute($statement);
      $result=mysqli_stmt_get_result($statement);
      if(mysqli_num_rows($result)>0){
        $_SESSION['subject']=$subject;
        $_SESSION['Year']=$year;
        $_SESSION['semester']=$semester;
        $permission_status="granted";
      }
      else{
       $permission_denied="denied";
      }
    }

    $results=array(
    "error"=>$Error,
    "granted"=>$permission_status,
    "denied"=>$permission_denied
    );

    echo json_encode($results);

  


}
