<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>This is Hello Page</h1>
    <?php
    if(isset($_POST['name'])){
        $name=$_POST['name'];
        echo $name;
    }


?>
</body>
</html>