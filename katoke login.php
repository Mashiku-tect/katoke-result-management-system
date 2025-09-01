<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="css/bootstrap.css">
  <script src="js/bootstrap.js"></script>
  <script src="jquery-3.7.1.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .login-form {
            max-width: 400px;
            margin: 100px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .login-form a {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
        #error{
        color: red;
        font-size: 12px;
        font-style: normal;
        visibility:hidden;
    }
    </style>
</head>
<body>

<div class="container">
    <div class="login-form">
        <h2 class="text-center">Login</h2>
        <p style="margin-bottom: 0px;" id="error">error</p>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" placeholder="Enter your username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-2" id="login">Login</button>

         
            
        
        
    </div>
</div>

<script src="katoke Login.js"></script>

</body>
</html>
