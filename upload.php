<?php
$targetDir = "uploads/";
$fileName = time() . "_" . basename($_FILES["photo"]["name"]);
$targetFile = $targetDir . $fileName;

// Validasi tipe file
$allowed = ['jpg','jpeg','png','gif'];
$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    die("File tidak diizinkan");
}

move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile);

header("Location: index.php");
?>
