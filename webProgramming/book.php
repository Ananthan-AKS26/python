<?php
$conn = mysqli_connect("localhost", "root", "", "library_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['add_book'])) {
    $acc_no    = $_POST['accession_no'];
    $title     = $_POST['title'];
    $authors   = $_POST['authors'];
    $edition   = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO books (accession_no, title, authors, edition, publisher) 
            VALUES ('$acc_no', '$title', '$authors', '$edition', '$publisher')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Book added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Book Management</title>
</head>
<body>

    <h2>Add Book Information</h2>
    <form method="post" action="">
        Accession Number: <input type="number" name="accession_no" required><br><br>
        Title: <input type="text" name="title" required><br><br>
        Authors: <input type="text" name="authors" required><br><br>
        Edition: <input type="text" name="edition" required><br><br>
        Publisher: <input type="text" name="publisher" required><br><br>
        
        <input type="submit" name="add_book" value="Save Book">
    </form>

    <hr>

    <h2>Search Book by Title</h2>
    <form method="post" action="">
        Enter Book Title: <input type="text" name="search_title" required>
        <input type="submit" name="search_book" value="Search">
    </form>

    <?php
   
    if (isset($_POST['search_book'])) {
        $search_title = $_POST['search_title'];

        $search_sql = "SELECT * FROM books WHERE title LIKE '%$search_title%'";
        $result = mysqli_query($conn, $search_sql);

        if (mysqli_num_rows($result) > 0) {
            echo "<h3>Search Results:</h3>";
            echo "<table border='1' cellpadding='8' cellspacing='0'>
                    <tr>
                        <th>Accession Number</th>
                        <th>Title</th>
                        <th>Authors</th>
                        <th>Edition</th>
                        <th>Publisher</th>
                    </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>" . $row['accession_no'] . "</td>
                        <td>" . $row['title'] . "</td>
                        <td>" . $row['authors'] . "</td>
                        <td>" . $row['edition'] . "</td>
                        <td>" . $row['publisher'] . "</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No books found matching the title '<b>$search_title</b>'.</p>";
        }
    }

    mysqli_close($conn);
    ?>

</body>
</html>
