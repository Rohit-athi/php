<!DOCTYPE html>
<html>
<head>
    <title>PHP File Upload</title>
</head>
<body>
<h2>Upload a File</h2>
<form action="" method="post" enctype="multipart/form-data">
    Select file:<input type="file" name="fileToUpload" required>
    <input type="submit" name="submit" value="Upload">
</form>

<?php
$targetDir = "uploads/";

if (!is_dir($targetDir)) {
mkdir($targetDir, 0777, true);
}
if (isset($_POST["submit"])) {
$fileName = basename($_FILES["fileToUpload"]["name"]);
$targetFile = $targetDir . $fileName;

if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
echo "File uploaded successfully: " . htmlspecialchars($fileName);
} else {
echo "Error uploading file.";
}
}
?>
</body>
</html>