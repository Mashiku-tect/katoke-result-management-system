
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <script src="js/bootstrap.js"></script>
    <script src="jquery-3.7.1.min.js"></script>
    <script src="sweetalert2.all.js"></script>
    <title>Generate Results</title>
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
    <div class="row justify-content-center">
        <div class="col-md-6">
        <h2>Welcome <span style="color: blue;">Happhania Mawazo</span></h2>
            
            <div class="form-group">
                
                <label for="dropdownOptions">Select Class To Generate it's Results</label>
                <select class="form-control" id="dropdownOptions" name="classes">
                    <option value="1">Form One</option>
                    <option value="2">Form Two</option>
                    <option value="3">Form Three</option>
                    <option value="4">Form Four</option>
                </select>
                <label for="dateInput">Select Semester:</label>
                  <select class="form-control" id="semesters">
                      <option value="1">Semester One</option>
                      <option value="2">Semester Two</option>
              </select>
                <label for="dateInput">Select Opening Date:</label>
                <input type="date" class="form-control" id="dateInput" name="dateInput" required>
            </div>
                
               
            </div>

            <div class="text-center">
            
                <button class="btn btn-primary mt-3" name="Generate" id="generate">Generate</button>
                
               
            </div>
        </div>
    </div>
</div>



<script src="generate results.js"></script>

</body>
</html>