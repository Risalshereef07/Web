
<!DOCTYPE html>
<html>
<head>
    <title>Book Information</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f5fa;
            margin: 0;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #243b55;
        }

        .container {
            width: 500px;
            margin: 20px auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        form {
            margin-top: 20px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
        }

        label {
            width: 130px;
            font-weight: bold;
            color: #333;
        }

        input[type="number"],
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            display: block;
            margin: 20px auto 0;
            background-color: #2874a6;
            color: white;
            padding: 11px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #154360;
        }

        .table-container {
            width: 90%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #2874a6;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #eaf2f8;
        }

        tr:hover {
            background-color: #d6eaf8;
        }

        .message {
            text-align: center;
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>Book Information System</h2>

<div class="container">

    <h2>Enter Book Details</h2>

    <form method="POST" action="">

        <div class="form-group">
            <label>Book Number:</label>
            <input type="number" name="bookno" required>
        </div>

        <div class="form-group">
            <label>Title:</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Edition:</label>
            <input type="text" name="edition" required>
        </div>

        <div class="form-group">
            <label>Publisher:</label>
            <input type="text" name="publisher" required>
        </div>

        <input type="submit" name="submit" value="Submit">

    </form>

</div>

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
        echo "<p class='message'>Book details inserted successfully!</p>";
    } else {
        echo "<p class='message'>Error: " .
             htmlspecialchars(mysqli_error($conn)) . "</p>";
    }
}

?>

<div class="table-container">

    <h2>Book Details</h2>

    <table>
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

</div>

</body>
</html>
