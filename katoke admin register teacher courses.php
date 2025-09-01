

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Registration Form</title>
    <link rel="stylesheet" href="css/bootstrap.css">
  <script src="js/bootstrap.js"></script>
  <script src="jquery-3.7.1.min.js"></script>
  
 
  <script src="sweetalert2.all.js"></script>
  <style>

 
        body {
            background-color: #f8f9fa;
        }

        .registration-form {
            max-width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .registration-form img {
            display: block;
            margin: 0 auto 20px;
        }
        #error{
            visibility: hidden;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="registration-form">
        <h3 class="text-center mb-0">Register</h3>
        <p style="color: red; margin-bottom: 0px;" id="error">error</p>
        
            <div class="form-group">
                <label for="reg_no">Username</label>
                <input type="text" class="form-control" id="reg_no" placeholder="Enter Username"  required>
            </div>
            <div class="form-group">
            <form action="" method="post">
                <label for="firstName">First Name</label>
                <input type="text" class="form-control" id="firstname" placeholder="Enter first name" required>
            </div>
            <div class="form-group">
                <label for="lastName">Last Name</label>
                <input type="text" class="form-control" id="lastname" placeholder="Enter last name" required>
            </div>
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" class="form-control" id="subject" placeholder="Enter Subject" required>
            </div>
            <div class="form-group">
                <label for="Year">Password</label>
                <input type="number" class="form-control" id="Year" placeholder="Enter password" required>
            </div>
           
            </form>
           


            
            
            <button type="submit" class="btn btn-primary mt-2" id="button">Register</button>
            <br>
           
        
    </div>
</div>

<script src="katoke admin panel register courses.js"></script>
</body>
</html>
