<?php
include "connection.php";

if(isset($_POST['department'])) {
    $dept = mysqli_real_escape_string($db, $_POST['department']);

    $sql = "SELECT * FROM books WHERE department LIKE '%$dept%'";
    $res = mysqli_query($db, $sql);

    if(mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) {
            echo "📚 ".$row['name']." by ".$row['authors']."<br>";
        }
    } else {
        echo "No books found in '$dept' department.";
    }
}
?>