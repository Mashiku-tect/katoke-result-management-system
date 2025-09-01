<?php
// $connection=mysqli_connect("localhost","root","","katoke");
// if($connection){
//     $subject="Mathematics";
//     $tablename="form_four";
//     $query="SELECT Mathematics,Chemistry from form_four ";
//     $Result=mysqli_query($connection,$query);
//    while($row=mysqli_fetch_assoc($Result)){
//      $math=$row['Mathematics'];
//      $chem=$row['Chemistry'];
//      $sum=$math+$chem;
//      echo $sum."<br>";
//    }
    
// }

$currentdate=date("Y-m-d");
echo $currentdate;