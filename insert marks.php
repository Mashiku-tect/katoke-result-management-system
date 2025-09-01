<?php

$connection=mysqli_connect("localhost","root","","katoke");
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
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
                        $firstname=$row['0'];
                        $lastname=$row['1'];
                        $Regnumber=$row['2'];
                      

                       
                        $query="INSERT INTO form_four_semester_two (Firstname,Lastname,Regnumber) VALUES('$firstname','$lastname','$Regnumber')";
                        mysqli_query($connection,$query);
                        echo "success";
                    }
                    else{
                        $count="1";
                    }
                   
                 }
            
           
           
        }
 
    }
    else{
        echo "error";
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
    <div class="container">
        <form action="" method="post" enctype="multipart/form-data">
            <input type="file" name="excel" class="form-control">
            <button class="btn btn-primary" name="import">Import</button>
        </form>
    </div>
  
    
</body>
</html>