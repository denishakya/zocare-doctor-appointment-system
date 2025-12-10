<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
        header("location: ../login.php");
    }else{
        $useremail=$_SESSION["user"];
    }
}else{
    header("location: ../login.php");
}

include("../connection.php");

if ($_POST) {
    $docid = $_POST['docid'];
    $patient_id = $_POST['patient_id'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];
    
    // Check if patient has already rated this doctor
    $checkQuery = "SELECT * FROM doctor_rating WHERE docid = ? AND patient_id = ?";
    $checkStmt = $database->prepare($checkQuery);
    $checkStmt->bind_param("ii", $docid, $patient_id);
    $checkStmt->execute();
    $existingRating = $checkStmt->get_result();
    
    if ($existingRating->num_rows > 0) {
        // Update existing rating
        $updateQuery = "UPDATE doctor_rating SET rating = ?, review = ?, created_at = CURRENT_TIMESTAMP WHERE docid = ? AND patient_id = ?";
        $updateStmt = $database->prepare($updateQuery);
        $updateStmt->bind_param("isii", $rating, $review, $docid, $patient_id);
        $updateStmt->execute();
    } else {
        // Insert new rating
        $insertQuery = "INSERT INTO doctor_rating (docid, patient_id, rating, review) VALUES (?, ?, ?, ?)";
        $insertStmt = $database->prepare($insertQuery);
        $insertStmt->bind_param("iiis", $docid, $patient_id, $rating, $review);
        $insertStmt->execute();
    }
    
    // Update doctor's average rating
    $avgQuery = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_ratings FROM doctor_rating WHERE docid = ?";
    $avgStmt = $database->prepare($avgQuery);
    $avgStmt->bind_param("i", $docid);
    $avgStmt->execute();
    $avgResult = $avgStmt->get_result();
    $avgData = $avgResult->fetch_assoc();
    
    $updateDoctorQuery = "UPDATE doctor SET avg_rating = ?, total_ratings = ? WHERE docid = ?";
    $updateDoctorStmt = $database->prepare($updateDoctorQuery);
    $updateDoctorStmt->bind_param("dii", $avgData['avg_rating'], $avgData['total_ratings'], $docid);
    $updateDoctorStmt->execute();
    
    // Redirect back to doctor recommendation page with success message
    header("location: doctor-recommendation.php?success=1");
    exit();
} else {
    header("location: doctor-recommendation.php");
    exit();
}
?> 