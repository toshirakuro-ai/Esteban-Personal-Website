<?php

// Only put image but doesnt upload it to the server.

if(isset($_POST["upload"])) {

    if(isset($_FILES["image"])) {

        $targetDir = "../uploads/";

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);

        $targetFile = $targetDir . $fileName;

        $allowedTypes = array("jpg","jpeg","png","gif");

        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    }}
?>

<form method="POST" enctype="multipart/form-data">

<input type="file" name="image" id="imageInput" accept="image/*" required>

<button type="submit" name="upload">
Upload
</button>

</form>