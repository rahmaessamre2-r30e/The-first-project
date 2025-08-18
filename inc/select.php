<?php
$sql = 'SELECT * FROM people ORDER BY RAND() LIMIT 1';
$result = mysqli_query($conn, $sql);
$people = mysqli_fetch_all($result, MYSQLI_ASSOC);