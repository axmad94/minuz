<?php
$conn = mysqli_connect("localhost","root","","minuz");
mysqli_set_charset($conn, "utf8mb4");

$title = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM config WHERE name='title'"))['param'];
$description = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM config WHERE name='description'"))['param'];
$keywords = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM config WHERE name='keywords'"))['param'];

?>