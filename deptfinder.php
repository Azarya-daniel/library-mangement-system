<?php
include "connection.php";

if(isset($_POST['department'])) {

    $dept = trim($_POST['department']);

    if($dept == "") {
        echo "Please enter a department.";
        exit;
    }

    $dept = mysqli_real_escape_string($db, $dept);

    $sql = "SELECT * FROM books WHERE LOWER(department) LIKE LOWER('%$dept%')";
    $res = mysqli_query($db, $sql);

    if(mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) {
            echo "📚 ".$row['name']." by ".$row['authors']."<br>";
        }
    } else {
        echo "No books found in '$dept'";
    }

} else {
    echo "⚠️ Access this page using the Department Finder.";
}
?>