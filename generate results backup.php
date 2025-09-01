<?php
$connection=mysqli_connect("localhost","root","","katoke");
$position_status="";
$average_status="";
$grade_status="";
$Year=$_POST['Year'];
$tablename="";
if($Year==1){
    $tablename="form_one";
}
else if($Year==2){
    $tablename="form_two";
}
else if($Year==3){
    $tablename="form_three";
}
else if($Year==4){
    $tablename="form_four";
}

//if(isset($_POST['Generate'])){
   
//}
findAverage();
findGrade();
findPosition();
//if(isset($_POST['create_pdf'])){

  // header("Location:katoke results page.php");

          //  }

         

      
function findAverage(){
    $connection=mysqli_connect("localhost","root","","katoke");
    if($connection){
        $statement=mysqli_stmt_init($connection);
        $query="SELECT * from katoke_students";
        if(!mysqli_stmt_prepare($statement,$query)){

        }
        else{
            mysqli_stmt_execute($statement);
            $result=mysqli_stmt_get_result($statement);
            if(mysqli_num_rows($result)>0){
                while($row=mysqli_fetch_assoc($result)){
                    $Reg_number=$row['Regnumber'];
                    $physics=$row['Physics'];
                    $math=$row['Mathematics'];
                    $chemistry=$row['Chemistry'];
                    $average=($physics+$math+$chemistry)/3;
                    $average_query="UPDATE katoke_students SET Average=$average WHERE Regnumber='$Reg_number'";
                    mysqli_query($connection,$average_query);
                    //echo "operation completed successfully";
                }
                $average_status=true;
            }
        }
    }
}

function findGrade(){
    $connection=mysqli_connect("localhost","root","","katoke");
    if($connection){
        $statement=mysqli_stmt_init($connection);
        $query="SELECT * from katoke_students";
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
                  
                    $grade_query="UPDATE katoke_students SET Grade='$grade' WHERE Regnumber='$Reg_number'";
                    mysqli_query($connection,$grade_query);
                   
                }
                $grade_status=true;
            }
        }
    }

}

function findPosition(){
    $connection=mysqli_connect("localhost","root","","katoke");
    if($connection){
        $statement=mysqli_stmt_init($connection);
        $query="SELECT * from katoke_students ORDER BY Average DESC";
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
                    $position_query="UPDATE katoke_students SET Position=$position WHERE Regnumber='$Reg_number'";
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
}
?>