<?php

function uploadPortfolioFile($fileArray) {
    $targetDir = "uploads/";
    $fileName = basename($fileArray["name"]);
    $fileSize = $fileArray["size"];
    $fileTmpPath = $fileArray["tmp_name"];
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array($fileType, $allowedTypes)) {
        throw new Exception("Invalid file type. Only JPG, PNG, and PDF are allowed.");
    }

    if ($fileSize > 2097152) {
        throw new Exception("File is too large. Maximum size is 2MB.");
    }

    $newFileName = "portfolio_" . time() . "." . $fileType;
    $targetFilePath = $targetDir . $newFileName;

    if (!move_uploaded_file($fileTmpPath, $targetFilePath)) {
        throw new Exception("Failed to move uploaded file. Check folder permissions.");
    }

    return "File uploaded successfully: " . $newFileName;
}
