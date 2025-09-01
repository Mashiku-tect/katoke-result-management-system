<?php
session_start();
$subject=$_SESSION['subject'];
$year=$_SESSION['Year'];
$semester=$_SESSION['semester'];
$success=false;

$tablename="";
$currentYear=date("Y");
$connection=mysqli_connect("localhost","root","","katoke");
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
if($year==1){
  if($semester==1){
    $tablename="form_one";
  }
  else{
    $tablename="form_one_semester_two";
  }
    
}
else if($year==2){
  if($semester==1){
    $tablename="form_two";
  }
  else{
    $tablename="form_two_semester_two";
  }
    
}
else if($year==3){
  if($semester==1){
    $tablename="form_three";
  }
  else{
    $tablename="form_three_semester_two";
  }

}
else if($year==4){
  if($semester==1){
    $tablename=="form_four";
  }
  else{
    $tablename="form_four_semester_two";
  }
    
}

if(isset($_POST['import'])){
    $filename=$_FILES['excel']['name'];
    $file_extension=pathinfo($filename,PATHINFO_EXTENSION);
    $allowed_extension=['xls','xlsx','csv'];
    if(in_array($file_extension,$allowed_extension)){
        $inputfile=$_FILES['excel']['tmp_name'];
        $spreadsheet=\PhpOffice\PhpSpreadsheet\IOFactory::load($inputfile);
        $data=$spreadsheet->getActiveSheet()->toArray();
        if($connection){
            $count="0";
            
                foreach($data as $row){
                    if($count>0){
                        $Reg_number=$row['0'];
                        $score=$row['1'];
                        
                        $query="UPDATE $tablename SET $subject=$score,Year=$currentYear WHERE Regnumber='$Reg_number'";
                      
                       if(mysqli_query($connection,$query)){
                               //echo "success";
                               $success=true;
                       }
                       else{
                        echo "error".mysqli_error($connection);
                       }
                        
                       
                    }
                    else{
                        $count="1";
                    }
                   
                 }
            
           
           
        }
 
    }
    else{
        header("Location:insert data error page.php");
        exit(0);
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
  <script src="js/bootstrap.js"></script>
    <title>Document</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item active">
          <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="Join.html">Features</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Pricing</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="#">Disabled</a>
        </li>
      </ul>
    </div>
  </nav>

    <div class="container mt-3">
        <h2>Upload An Excel File</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="file" name="excel" class="form-control">
            <button class="btn btn-primary mt-3" name="import">Upload</button>
        </form>
   

    <?php
if($success){
  ?>
<div class="alert alert-info mt-3" role="alert">
  Operation Was Succssefully
</div>
  <?php
}


?>
   </div>
    
</body>
</html>