<?php
session_start();

$student_first_name="";
$student_last_name="";
$grade="";
$position="";
$average="";
$table_name="";
$class="";
$takes_physics=0;
$takes_chemistry=0;
$Year=$_SESSION['currentYear'];
$OpeningDate=$_SESSION['openingdate'];
$semester=$_SESSION['semester'];
$CurrentYear=date("Y");
//$Year=4;
if($Year==1){
    if($semester==1){
        $table_name="form_one";   
    }
    else{
        $table_name="form_one_semester_two";
    }
    //$table_name="form_one";
    $class="Form One".$CurrentYear;
}
else if($Year==2){
    if($semester==1){
        $table_name="form_two";   
    }
    else{
        $table_name="form_two_semester_two";
    }
    //$table_name="form_two";
    $class="Form Two".$CurrentYear;
}
else if($Year==3){
    if($semester==1){
        $table_name="form_three";   
    }
    else{
        $table_name="form_three_semester_two";
    }
    //$table_name="form_three";
    $class="Form Three".$CurrentYear;
}
else if($Year==4){
    if($semester==1){
        $table_name="form_four";   
    }
    else{
        $table_name="form_four_semester_two";
    }
    //$table_name="form_four";
    $class="Form Four".$CurrentYear;
}

//$table_name="form_four";

require('fpdf186/fpdf.php');

class PDF extends FPDF
{
// Page header
function Header()
{
    // Logo
    $this->Image('img/katoke icon.png',25,2,30);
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
    $query="SELECT * FROM $table_name";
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
        $user_student_names_result=mysqli_query($connection,"SELECT * FROM $table_name WHERE Regnumber='$student'");
        if(mysqli_num_rows($user_student_names_result)>0){
            while($rows=mysqli_fetch_assoc($user_student_names_result)){
                $student_first_name=$rows['Firstname'];
                $student_last_name=$rows['Lastname'];
                if($table_name=="form_three"||$table_name=="form_four"){
                    $takes_physics=$rows['takes_physics'];
                    $takes_chemistry=$rows['takes_chemistry'];
                }
            }
        }
        $pdf->Line(10,40,200,40);
                //Dealing with students
$pdf->SetFont('Times','B',12);
$pdf->Cell(185, 5, 'Student Name '.$student_first_name.' '.$student_last_name, 0, 1, 'C'); 
//Dealing with first name
$pdf->SetFont('Times','B',12);
$pdf->Cell(47, 5, 'Subject Name ', 1, 0, 'C');

//Dealing with Last name
$pdf->SetFont('Times','B',12);
$pdf->Cell(46, 5, 'Marks/100', 1, 0, 'C');
//dealing with Grdae
$pdf->SetFont('Times','B',12);
$pdf->Cell(30, 5, 'Grade ', 1, 0, 'C');
//Dealing with Reg No
$pdf->SetFont('Times','B',12);
$pdf->Cell(62, 5, 'Comment ', 1, 1, 'C');

//getting Column names
//$table_name = "katoke_students";
if($table_name=="form_three"||$table_name=="form_four"){
    if($takes_chemistry==1 && $takes_physics==1){
        $desired_columns = array("Physics", "Mathematics", "Chemistry","Biology","Geography","Kiswahili","History","English","Civics");

    }
    elseif($takes_chemistry==1){
        $desired_columns = array("Mathematics", "Chemistry","Biology","Geography","Kiswahili","History","English","Civics");
    }
    elseif($takes_physics==1){
        $desired_columns = array("Physics", "Mathematics","Biology","Geography","Kiswahili","History","English","Civics");
    }
    else{
        $desired_columns = array("Mathematics","Biology","Geography","Kiswahili","History","English","Civics");
    }

}
else{
    $desired_columns = array("Physics", "Mathematics", "Chemistry","Biology","Geography","Kiswahili","History","English","Civics");
}


// Use SHOW COLUMNS statement to get specific column names
$result = $connection->query("SHOW COLUMNS FROM $table_name");

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $column_name = $row["Field"];
        if (in_array($column_name, $desired_columns)) {
            //dealing with column name
            $pdf->SetFont('Times','',12);
            $pdf->Cell(47, 5, $column_name, 1, 0, 'C');

            //Copied Code Here
            // querying student details
$query="SELECT $column_name  FROM $table_name WHERE Regnumber='$student'";
$results=mysqli_query($connection,$query);
if(mysqli_num_rows($results)>0){
 
 while($row=mysqli_fetch_assoc($results)){
    $scores=$row[$column_name];
    $score_status="";
    if($scores>=81){
        $score_status="A";
    }
    else if($scores>=65&&$scores<=80){
    $score_status="B";
    }
    else if($scores>=50&&$scores<=64){
        $score_status="C";
    }
    else if($scores>=30&&$scores<=49){
        $score_status="D";
    }
    else{
        $score_status="F";
    }
     
   

//Dealing with Last name
$pdf->SetFont('Times','',12);
$pdf->Cell(46, 5, $scores, 1, 0, 'C');
//cell for grade
//dealing with Grdae
$pdf->SetFont('Times','',12);
$pdf->Cell(30, 5, $score_status, 1, 0, 'C');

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
$position_and_average_query_result=mysqli_query($connection,"SELECT * FROM $table_name WHERE Regnumber='$student'");
if(mysqli_num_rows($position_and_average_query_result)>0){
    while($_position_rows=mysqli_fetch_assoc($position_and_average_query_result)){
        $position=$_position_rows['Position'];
        $average=$_position_rows['Average'];
    }
}
$count=0;
$count_query=mysqli_query($connection,"Select * from $table_name");
while($record=mysqli_fetch_assoc($count_query)){
    $count=$count+1;
}
$pdf->Ln(10);
//dealing with average
$pdf->SetFont('Times','B',12);
$pdf->Cell(50, 5, 'Average:', 0, 0, 'C');
//dealing with average
$pdf->SetFont('Times','',12);
$pdf->Cell(-37);
$pdf->Cell(50, 5, $average, 0, 1, 'C');

$pdf->Ln(2);
//dealing with position
$pdf->SetFont('Times','B',12);
$pdf->Cell(50, 5, 'Position:', 0, 0, 'C');
//dealing with position
$pdf->SetFont('Times','',12);
$pdf->Cell(-31);
$pdf->Cell(50, 5, $position.' out of '.$count, 0, 1, 'C');

$pdf->Ln(8);
//dealing with opening and closing date
$currentdate=date("Y-m-d");
$pdf->SetFont('Times','B',12);
$pdf->Cell(50, 5, 'School Was Closed On:', 0, 0, 'C');
$pdf->SetFont('Times','',12);
$pdf->Cell(-17);
$pdf->Cell(50, 5, $currentdate, 0, 0, 'C');

$pdf->SetFont('Times','B',12);
$pdf->Cell(50, 5, 'And will be Opened On:', 0, 0, 'C');
$pdf->SetFont('Times','',12);
$pdf->Cell(-13);
$pdf->Cell(50, 5, $OpeningDate, 0, 0, 'C');

$pdf->Ln(14);
//academic master Remarks
$pdf->SetFont('Times','B',12);
$pdf->Cell(3);
$pdf->Cell(50, 5, 'Academic Master Remarks:', 0, 0, 'C');
$pdf->SetFont('Times','',12);
$pdf->Cell(-5);
$pdf->Cell(50, 5, "Keep Up The Effort", 0, 0, 'C');


$pdf->Ln(20);
//dealing with Academic signature
$pdf->SetFont('Times','B',12);
$pdf->Cell(50, 5, 'Academic Signature:', 0, 0, 'C');


//$pdf->Line(60,140,100,140);

//dealing with Head Master signature
$pdf->SetFont('Times','B',12);
$pdf->Cell(40);
$pdf->Cell(50, 5, 'Head Master  Signature:', 0, 0, 'C');
//$pdf->Line(155,140,200,140);


$pdf->Ln(35);
$pdf->SetFont('Times','I',12);
$pdf->Cell(65);
$pdf->Cell(50, 5, 'Strive For The Goal', 0, 0, 'C');



$pdf->AddPage();

    }
}

$filename="Student Results ".$class." Semester ".$semester;
$pdf->Output($filename.".pdf",'D');



?>