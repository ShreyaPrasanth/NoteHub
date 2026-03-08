<?php
$conn = mysqli_connect("localhost","root","","notehub_db");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM previous_questions ORDER BY upload_date DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>View Question Papers</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center mb-4">PYQs</h2>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover text-center">

<thead class="table-dark">

<tr>
<th>Branch</th>
<th>Semester</th>
<th>Subject</th>
<th>Year</th>
<th>Question Paper</th>
<th>Answer Key</th>
<th>Upload Date</th>
</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

$qfile = $row['filename_question'];
$afile = $row['filename_answer'];

echo "<tr>";

echo "<td>".$row['branch']."</td>";
echo "<td>".$row['semester']."</td>";
echo "<td>".$row['subject']."</td>";
echo "<td>".$row['year']."</td>";

echo "<td>

<a href='uploads_questions/$qfile' target='_blank' class='btn btn-info btn-sm'>Preview</a>

<a href='uploads_questions/$qfile' download class='btn btn-primary btn-sm'>Download</a>

</td>";

echo "<td>

<a href='uploads_questions/$afile' target='_blank' class='btn btn-info btn-sm'>Preview</a>

<a href='uploads_questions/$afile' download class='btn btn-success btn-sm'>Download</a>

</td>";

echo "<td>".$row['upload_date']."</td>";

echo "</tr>";

}

}
else{

echo "<tr><td colspan='7'>No question papers uploaded yet</td></tr>";

}

?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>