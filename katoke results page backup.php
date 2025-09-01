<?php


$student_first_name="";
$student_last_name="";


require('fpdf186/fpdf.php');

class PDF extends FPDF
{
// Page header
function Header()
{
    // Logo
    $this->Image('img/udom logo.png',25,2,30);
    // Arial bold 15
    $this->SetFont('Times','B',25);
    
    // Move to the right
    $this->Cell(80);
    // Title
    $this->Cell(30,10,'Katoke Lweru Sec School',0,1,'C');
    //p.o.box below
    $this->SetFont('Arial','I',10);
    $this->Cell(80);
    $this->Cell(30,5,'P.O.Box 195',0,1,'C');
    //Location
    $this->SetFont('Arial','I',10);
    $this->Cell(80);
    $this->Cell(30,5,'Muleba',0,1,'C');
    $this->SetFont('Arial','I',10);
    $this->Cell(80);
    $this->Cell(30,5,'Tanzania ',0,1,'C');
    //website
    $this->SetFont('Arial','B',10);
    $this->Cell(63);
    $this->Cell(30,5,'Website:',0,0,'C');
    //website it'self
    $this->SetFont('Arial','I',10);
    $this->Cell(-2);
    $this->Cell(30,5,'www.katokelweru.ac.tz ',0,0,'C');
    // Line break
    $this->Ln(10);
}

// Page footer
function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}
}

// Instanciation of inherited class
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times','B',16);
$pdf->Cell(176, 5, 'STUDENT RESULTS', 0, 1, 'C'); 




   
    
           
  


$connection=mysqli_connect("localhost","root","","katoke");
if($connection){
    $statement=mysqli_stmt_init($connection);
    $query="SELECT * FROM katoke_students";
    if(!mysqli_stmt_prepare($statement,$query)){
        echo "SQL Error";
    }
    else{
        mysqli_stmt_execute($statement);
        $result=mysqli_stmt_get_result($statement);
        $students=array();
        while($row=mysqli_fetch_assoc($result)){
            $students[]= $row['Regnumber'];
        }
    }
    foreach ($students as $student) {
        $user_student_names_result=mysqli_query($connection,"SELECT * FROM katoke_students WHERE Regnumber='$student'");
        if(mysqli_num_rows($user_student_names_result)>0){
            while($rows=mysqli_fetch_assoc($user_student_names_result)){
                $student_first_name=$rows['Firstname'];
                $student_last_name=$rows['Lastname'];

            }
        }
                //Dealing with students
$pdf->SetFont('Times','B',12);
$pdf->Cell(185, 5, 'Student Name '.$student_first_name.' '.$student_last_name, 0, 1, 'C'); 
//Dealing with first name
$pdf->SetFont('Times','B',12);
$pdf->Cell(62, 5, 'Subject Name ', 1, 0, 'C');
//Dealing with Last name
$pdf->SetFont('Times','B',12);
$pdf->Cell(61, 5, 'Marks ', 1, 0, 'C');
//Dealing with Reg No
$pdf->SetFont('Times','B',12);
$pdf->Cell(62, 5, 'Comment ', 1, 1, 'C');

//getting Column names
$table_name = "katoke_students";
$desired_columns = array("Physics", "Mathematics", "Chemistry"); // Replace with your actual column names

// Use SHOW COLUMNS statement to get specific column names
$result = $connection->query("SHOW COLUMNS FROM $table_name");

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $column_name = $row["Field"];
        if (in_array($column_name, $desired_columns)) {
            //dealing with column name
            $pdf->SetFont('Times','',12);
            $pdf->Cell(62, 5, $column_name, 1, 0, 'C');

            //Copied Code Here
            // querying student details
$query="SELECT $column_name  FROM katoke_students WHERE Regnumber='$student'";
$results=mysqli_query($connection,$query);
if(mysqli_num_rows($results)>0){
 
 while($row=mysqli_fetch_assoc($results)){
     $scores=$row[$column_name];
   

//Dealing with Last name
$pdf->SetFont('Times','',12);
$pdf->Cell(61, 5, $scores, 1, 0, 'C');
//Dealing with Reg No
$pdf->SetFont('Times','',12);
$performance_status="";
if($scores>=80){
    $performance_status="Excellent";
}
else if($scores>=65&&$scores<80){
    $performance_status="Better";
}
else if($scores>=50&&$scores<65){
$performance_status="Good";
}
else if($scores>=30&&$scores<50){
    $performance_status="Average";
}
else{
    $performance_status="Failed";
}
$pdf->Cell(62, 5, $performance_status, 1, 1, 'C');
 }
}



        }
    }
} else {
    echo "Table not found or has no columns.";
}

$pdf->AddPage();

    }
}



      
       
            


        
        $pdf->Ln(10);
      
       
    
    
   

    
    
 



$pdf->Output("Allen.pdf",'D');



?>