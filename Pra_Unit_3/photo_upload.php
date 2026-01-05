<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>This is the file upload</title>
</head>
<body>
<form method="post" enctype="multipart/form-data">
Please select File to upload
<input type="file" name="fileinput" required>
<input type="submit" name="upload" value="Uploadimage">
</form>
</body>
</html>

<?php
$target_dir = "uploads/";

if(isset($_FILES['fileinput'])){
    $filename = basename($_FILES['fileinput']['name']);
    $target_file = $target_dir . $filename;
    $imageFile_Type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if($imageFile_Type == "jpeg" || $imageFile_Type == "jpg" || $imageFile_Type == "png" || $imageFile_Type == "gif"){
        if(move_uploaded_file($_FILES['fileinput']['tmp_name'], $target_file)){
            echo "File uploaded";
            echo "<img src='$target_file' alt='upload image' style='max-width:500px'>";
        } else {
            echo "File not support";
        }
    } else {
        echo "Supported file type is not provided";
    }
}
?>
