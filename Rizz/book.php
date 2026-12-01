<html>
<head>
    <title>Book Information</title>
</head>
<body>

<h2>Enter Book Details</h2>

<form method="POST" action="">
    Book Number:
    <input type="number" name="bookno" required><br><br>

    Title:
    <input type="text" name="title" required><br><br>

    Edition:
    <input type="text" name="edition" required><br><br>

    Publisher:
    <input type="text" name="publisher" required><br><br>

    <input type="submit" name="submit" value="Submit">
</form>

<?php

$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $bookno = $_POST['bookno'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO bookdetails
    VALUES ('$bookno', '$title', '$edition', '$publisher')";

    if (mysqli_query($conn, $sql)) {
        echo "Book details inserted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<h2>Book Details</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Book Number</th>
    <th>Title</th>
    <th>Edition</th>
    <th>Publisher</th>
</tr>

<?php

$result = mysqli_query($conn, "SELECT * FROM bookdetails");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['bookno']) . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";
    echo "</tr>";
}

mysqli_close($conn);

?>

</table>

</body>
</html>