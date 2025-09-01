<?php
session_start();
$Year=$_SESSION['currentYear'];
$class="";
if($Year==1){
  $class="Form One";
}
else if($Year==2){
  $class=="Form Two";
}
else if($Year==3){
  $class=="Form Three";
}
else if($Year==4){
  $class="Form Four";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <script src="js/bootstrap.js"></script>
    <script src="jquery-3.7.1.min.js"></script>
    <script src="sweetalert2.all.js"></script>
    <title>Create PDF</title>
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

      <div class="container mt-5">
        <h2>Generate PDF For <?php  echo $class; ?> Students</h2>
        <form action="" method="post">
            <button class="btn btn-success mt-3" name="create_pdf" id="create">Create PDF</button>
            
        </form>
       
      </div>
      <?php
if(isset($_POST['create_pdf'])){
  header("Location:katoke results page.php");
}

?>

      
    
</body>
</html>