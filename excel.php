<?php
$connection=mysqli_connect("localhost","root","","room_management");
// Include the PhpSpreadsheet classes
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create a new Excel spreadsheet
$spreadsheet = new Spreadsheet();

// Set the active sheet
$sheet = $spreadsheet->getActiveSheet();
// Write data to the Excel sheet
$sheet->setCellValue('A1', 'First Name');
$sheet->setCellValue('B1', 'Last Name');
if($connection){
    $statement=mysqli_stmt_init($connection);
    $query="SELECT * FROM students_info";
    if(!mysqli_stmt_prepare($statement,$query)){

    }
    else{
        //mysqli_stmt_bind_param($statement);
        mysqli_stmt_execute($statement);
        $result=mysqli_stmt_get_result($statement);
        while($row=mysqli_fetch_assoc($result)){
            $firstname=$row['Firstname'];
            $lastname=$row['Lastname'];
            // Write data to the Excel sheet
$sheet->setCellValue('A2', $firstname);
$sheet->setCellValue('B2', $lastname);
        }
    }
}



// Save the Excel file
$writer = new Xlsx($spreadsheet);
$writer->save('example.xlsx');

echo "Excel file created successfully!";
?>
