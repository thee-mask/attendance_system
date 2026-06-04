<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $admission = $_POST['admission'] ?? '';
    $course = $_POST['course'] ?? '';
    $status = $_POST['status'] ?? '';

    try {
        $sql = "INSERT INTO attendance (name, admission, course, status)
                VALUES (:name, :admission, :course, :status)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':admission' => $admission,
            ':course' => $course,
            ':status' => $status
        ]);

        echo "success";

    } catch (PDOException $e) {
        echo "DB ERROR: " . $e->getMessage();
    }

} else {
    echo "INVALID REQUEST";
}
?>