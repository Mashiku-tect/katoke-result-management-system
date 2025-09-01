<?php
// Assuming you have a database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "katoke";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM teachers_and_subjects";
$result = $conn->query($sql);
$subjects = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

<?php foreach ($subjects as $subject): ?>
    <div class="subject-container" onclick="displaySubjectInfo('<?php echo $subject['Subject']; ?>', '<?php echo $subject['Class']; ?>')">
        <?php echo $subject['Subject']; ?>
    </div>
<?php endforeach; ?>

<div id="subject-info"></div>

<script>
    function displaySubjectInfo(subjectName, yearTaught) {
        var subjectInfo = "Subject: " + subjectName + "<br>Year Taught: " + yearTaught;
        document.getElementById("subject-info").innerHTML = subjectInfo;
    }
</script>

</body>
</html>
