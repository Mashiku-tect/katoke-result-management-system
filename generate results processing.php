<?php
session_start();
$connection=mysqli_connect("localhost","root","","katoke");
$position_status="";
$average_status="";
$grade_status="";
$chemistry_status=0;
$physics_status=0;
$Reg_number="";

$username="";

$Year=$_POST['Year'];
$OpeningDate=$_POST['openingdate'];
$semester=$_POST['muhula'];

//echo $Year;
//echo $semester;
$_SESSION['semester']=$semester;
$_SESSION['openingdate']=$OpeningDate;
$Number_of_columns=0;

$tablename="";
if($Year==1){
    if($semester==1){
        $tablename="form_one";
    }
    else{
        $tablename="form_one_semester_two";
    }
}
else if($Year==2){
    if($semester==1){
        $tablename="form_two";
    }
    else{
        $tablename="form_two_semester_two";
    }
    //$tablename="form_two";
}
else if($Year==3){
    if($semester==1){
        $tablename="form_three";
    }
    else{
        $tablename="form_three_semester_two";
    }
    //$tablename="form_three";
}
else if($Year==4){
    if($semester==1){
        $tablename="form_four";
        //echo $semester;
    }
    else{
        $tablename="form_four_semester_two";
    }
    //$tablename="form_four";
}
$_SESSION['currentYear']=$Year;

findAverage($tablename);
findGrade($tablename);
findPosition($tablename);

function findAverage($tablename){
    $connection=mysqli_connect("localhost","root","","katoke");
    if($connection){
        $statement=mysqli_stmt_init($connection);
        $query="SELECT * from $tablename";
        if(!mysqli_stmt_prepare($statement,$query)){

        }
        else{
            mysqli_stmt_execute($statement);
            $result=mysqli_stmt_get_result($statement);
            if(mysqli_num_rows($result)>0){
                while($row=mysqli_fetch_assoc($result)){
                    $Reg_number=$row['Regnumber'];
                    //echo $Reg_number;
                    if($tablename=="form_three"||$tablename=="form_four"){
                     
                        $chem_physics_query="SELECT takes_physics,takes_chemistry from $tablename where Regnumber='$Reg_number'";
                        $chemi_phy_result=mysqli_query($connection,$chem_physics_query);

                        while($rows=mysqli_fetch_assoc($chemi_phy_result)){
                            $chemistry_status=$rows['takes_chemistry'];
                            $physics_status=$rows['takes_physics'];
                        }
                       

                        if($chemistry_status==1 && $physics_status==1){
                            $Number_of_columns=9;
                            $math=$row['Mathematics'];
                        $physics=$row['Physics'];
                        $Chemistry=$row['Chemistry'];
                        $Biology=$row['Biology'];
                        $Geography=$row['Geography'];
                        $Kiswahili=$row['Kiswahili'];
                        $History=$row['History'];
                        $English=$row['English'];
                        $Civics=$row['Civics'];
                           
                            
                            $average=($math+$physics+$Chemistry+$Biology+$Geography+$Kiswahili+$History+$English+$Civics)/$Number_of_columns;
                            $average_query="UPDATE $tablename SET Average=$average WHERE Regnumber='$Reg_number'";
                            mysqli_query($connection,$average_query);

                        }
                        else if($chemistry_status==1){
                            $Number_of_columns=8;
                            $math=$row['Mathematics'];
                            $Chemistry=$row['Chemistry'];
                            $Biology=$row['Biology'];
                            $Geography=$row['Geography'];
                            $Kiswahili=$row['Kiswahili'];
                            $History=$row['History'];
                            $English=$row['English'];
                            $Civics=$row['Civics'];
                            
                            $average=($math+$Chemistry+$Biology+$Geography+$Kiswahili+$History+$English+$Civics)/$Number_of_columns;
                            $average_query="UPDATE $tablename SET Average=$average WHERE Regnumber='$Reg_number'";
                            mysqli_query($connection,$average_query);

                        }
                        else if($physics_status==1){
                            $Number_of_columns=8;
                            $math=$row['Mathematics'];
                        $physics=$row['Physics'];
                        //$Chemistry=$row['Chemistry'];
                        $Biology=$row['Biology'];
                        $Geography=$row['Geography'];
                        $Kiswahili=$row['Kiswahili'];
                        $History=$row['History'];
                        $English=$row['English'];
                        $Civics=$row['Civics'];
                        
                            $average=($math+$physics+$Biology+$Geography+$Kiswahili+$History+$English+$Civics)/$Number_of_columns;
                            $average_query="UPDATE $tablename SET Average=$average WHERE Regnumber='$Reg_number'";
                            mysqli_query($connection,$average_query);
                        }
                        else{
                            $Number_of_columns=7;
                            $math=$row['Mathematics'];
                          
                            $Biology=$row['Biology'];
                            $Geography=$row['Geography'];
                            $Kiswahili=$row['Kiswahili'];
                            $History=$row['History'];
                            $English=$row['English'];
                            $Civics=$row['Civics'];
                            
                            $average=($math+$Biology+$Geography+$Kiswahili+$History+$English+$Civics)/$Number_of_columns;
                            $average_query="UPDATE $tablename SET Average=$average WHERE Regnumber='$Reg_number'";
                            mysqli_query($connection,$average_query);
                        }
                    }
                    else{
                        $Number_of_columns=9;
                        $math=$row['Mathematics'];
                        $physics=$row['Physics'];
                        $Chemistry=$row['Chemistry'];
                        $Biology=$row['Biology'];
                        $Geography=$row['Geography'];
                        $Kiswahili=$row['Kiswahili'];
                        $History=$row['History'];
                        $English=$row['English'];
                        $Civics=$row['Civics'];
                        
                        $average=($math+$physics+$Chemistry+$Biology+$Geography+$Kiswahili+$History+$English+$Civics)/$Number_of_columns;
                        $average_query="UPDATE $tablename SET Average=$average WHERE Regnumber='$Reg_number'";
                        mysqli_query($connection,$average_query);

                    }  
                }
                $average_status=true;
            }
        }
    }
}

function findGrade($tablename){
    $connection=mysqli_connect("localhost","root","","katoke");
    if($connection){
        $statement=mysqli_stmt_init($connection);
        $query="SELECT * from $tablename";
        if(!mysqli_stmt_prepare($statement,$query)){

        }
        else{
            mysqli_stmt_execute($statement);
            $result=mysqli_stmt_get_result($statement);
            if(mysqli_num_rows($result)>0){
                while($row=mysqli_fetch_assoc($result)){
                    $Reg_number=$row['Regnumber'];
                    $average=$row['Average'];
                    $grade="";
                    if($average>=81){
                        $grade="A";
                    }
                    else if($average>=65&&$average<=80){
                        $grade="B";
                    }
                    else if($average>=50&&$average<=64){
                        $grade="C";
                    }
                    else if($average>=30&&$average<=49){
                        $grade="D";
                    }
                    else{
                        $grade="F";
                    }
                  
                    $grade_query="UPDATE $tablename SET Grade='$grade' WHERE Regnumber='$Reg_number'";
                    mysqli_query($connection,$grade_query);
                   
                }
                $grade_status=true;
            }
        }
    }

}

function findPosition($tablename){
    $connection=mysqli_connect("localhost","root","","katoke");
    if($connection){
        $statement=mysqli_stmt_init($connection);
        $query="SELECT * from $tablename ORDER BY Average DESC";
        if(!mysqli_stmt_prepare($statement,$query)){

        }
        else{
            mysqli_stmt_execute($statement);
            $result=mysqli_stmt_get_result($statement);
            if(mysqli_num_rows($result)>0){
                $position=1;
                while($row=mysqli_fetch_assoc($result)){
                    $Reg_number=$row['Regnumber'];
                    $average=$row['Average'];
                    $position_query="UPDATE $tablename SET Position=$position WHERE Regnumber='$Reg_number'";
                    mysqli_query($connection,$position_query);
                    $position=$position+1;
                }
                $position_status=True;
            }

        }
    }

}


if($position_status&&$average_status&&$grade_status){
   echo "All Operations are Succssfull";
   //header("Location:katoke results page.php");
}
?>