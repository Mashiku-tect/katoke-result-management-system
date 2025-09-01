<?php
$connection=mysqli_connect("localhost","root","","katoke");
$ID=$_POST['ID'];
$firstname=$_POST['firstname'];
$lastname=$_POST['lastname'];
$subject=$_POST['subject'];
$year=$_POST['Year'];
$Erros="";
$success="";
if($connection){
    $statement=mysqli_stmt_init($connection);
    $query="INSERT INTO teachers_and_subjects(teacher_ID,Firstname,Lastname,Subject,Class) VALUES(?,?,?,?,?)";
    if(!mysqli_stmt_prepare($statement,$query)){
    $Erros="Some Erros Occured";
    }
    else{
        mysqli_stmt_bind_param($statement,"sssss",$ID,$firstname,$lastname,$subject,$year);
        mysqli_stmt_execute($statement);
        $success="User Succssfully Registered";
        
      
    }
    $result=array(
        "error"=>$Erros,
        "success"=>$success
    );

    echo json_encode($result);
}