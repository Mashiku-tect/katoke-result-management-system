<?php
session_start();
$connection=mysqli_connect("localhost","root","","katoke");
$username="";
$subject="";
$class="";
$firstname="";
$lastname="";
if(isset($_SESSION['username'])){
    $username=$_SESSION['username'];
}


$sql = "SELECT * FROM teachers_and_subjects WHERE teacher_ID='$username'";
$result = mysqli_query($connection,$sql);
$subjects = [];

if (mysqli_num_rows($result)>0) {
    while ($row = mysqli_fetch_assoc($result)) {
      $firstname=$row['Firstname'];
      $lastname=$row['Lastname'];
       
        //$subjects[] = $row;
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
  <script src="jquery-3.7.1.min.js"></script>
  <script src="sweetalert2.all.js"></script>
    <title>Subject Display</title>
    <style>
        .subject-container {
            cursor: pointer;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
        }
    </style>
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

  <!-- Uploading Student Results -->

  <div class="container mt-5">
    <h6 class="mb-2">Welcome <span style="color:blue;"><?php   echo $firstname." ".$lastname;  ?></span></h6>
  <h2>Upload Student Results</h2>

  <form>
    <div class="form-group">
      <label for="classDropdown">Select Class:</label>
      <select class="form-control" id="Years">
        <option value="1">Form One</option>
        <option value="2">Form Two</option>
        <option value="3">Form Three</option>
        <option value="4">Form Four</option>
      </select>
    </div>

    <!-- Choose Your Subject that You are teaching -->
    <div class="form-group mt-2">
      <label for="classDropdown">Select Subject</label>
      <select class="form-control" id="subjects">
        <option value="Mathematics">Mathematics</option>
        <option value="Biology">Biology</option>
        <option value="Physics">Physics</option>
        <option value="Chemistry">Chemistry</option>
      </select>
    </div>

    <label for="dateInput">Select Semester:</label>
    <select class="form-control" id="semesters">
        <option value="1">Semester One</option>
        <option value="2">Semester Two</option>
        </select>
    

  
    <button type="button" class="btn btn-primary mt-3" id="upload">Next</button>
  </form>
</div>

<script src="katoke home.js">
  
</script>

</body>
</html>
