<?php
$conn = mysqli_connect("localhost","root",1234,"feedback_system");

$result = mysqli_query($conn,"SELECT * FROM feedback");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Feedback</title>
</head>
<body>

<h2>All Feedback</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Rating</th>
<th>Message</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['rating']; ?></td>
<td><?php echo $row['message']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>