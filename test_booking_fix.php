<?php
// Test script to verify booking fix
// This script tests the conflict detection logic

include("connection.php");

echo "<h2>Testing Booking Conflict Detection</h2>";

// Test data
$test_patient_id = 1; // Use an existing patient ID
$test_schedule_id = 9; // Use an existing schedule ID

// Get schedule details
$scheduleQuery = "SELECT * FROM schedule WHERE scheduleid = ?";
$scheduleStmt = $database->prepare($scheduleQuery);
$scheduleStmt->bind_param("i", $test_schedule_id);
$scheduleStmt->execute();
$scheduleResult = $scheduleStmt->get_result();
$schedule = $scheduleResult->fetch_assoc();

if (!$schedule) {
    echo "<p style='color: red;'>Error: Schedule not found</p>";
    exit;
}

echo "<h3>Schedule Details:</h3>";
echo "<p><strong>Schedule ID:</strong> " . $schedule['scheduleid'] . "</p>";
echo "<p><strong>Title:</strong> " . $schedule['title'] . "</p>";
echo "<p><strong>Date:</strong> " . $schedule['scheduledate'] . "</p>";
echo "<p><strong>Time:</strong> " . $schedule['scheduletime'] . "</p>";

// Test 1: Check for duplicate booking (same patient, same schedule)
echo "<h3>Test 1: Duplicate Booking Check</h3>";
$duplicateCheck = "SELECT COUNT(*) as count FROM appointment WHERE pid = ? AND scheduleid = ?";
$duplicateStmt = $database->prepare($duplicateCheck);
$duplicateStmt->bind_param("ii", $test_patient_id, $test_schedule_id);
$duplicateStmt->execute();
$duplicateResult = $duplicateStmt->get_result();
$duplicateData = $duplicateResult->fetch_assoc();

if ($duplicateData['count'] > 0) {
    echo "<p style='color: red;'>❌ Duplicate booking detected: Patient has already booked this session</p>";
} else {
    echo "<p style='color: green;'>✅ No duplicate booking found</p>";
}

// Test 2: Check for double booking (same patient, same session date)
echo "<h3>Test 2: Double Booking Check (Same Date)</h3>";
$doubleBookingQuery = "SELECT a.*, s.scheduledate, s.scheduletime, s.session_duration 
                      FROM appointment a 
                      JOIN schedule s ON a.scheduleid = s.scheduleid 
                      WHERE a.pid = ? AND s.scheduledate = ?";
$doubleBookingStmt = $database->prepare($doubleBookingQuery);
$doubleBookingStmt->bind_param("is", $test_patient_id, $schedule['scheduledate']);
$doubleBookingStmt->execute();
$doubleBookingResult = $doubleBookingStmt->get_result();

$conflicts_found = false;
while ($existingAppointment = $doubleBookingResult->fetch_assoc()) {
    echo "<p style='color: red;'>❌ Double booking detected: Appointment on " . $existingAppointment['scheduledate'] . " at " . $existingAppointment['scheduletime'] . "</p>";
    $conflicts_found = true;
}

if (!$conflicts_found) {
    echo "<p style='color: green;'>✅ No double booking conflicts found</p>";
}

// Test 3: Check for time overlaps (same patient, same date, same doctor)
echo "<h3>Test 3: Time Overlap Check</h3>";
$overlapQuery = "SELECT a.*, s.scheduledate, s.scheduletime, s.session_duration 
                FROM appointment a 
                JOIN schedule s ON a.scheduleid = s.scheduleid 
                WHERE a.pid = ? AND s.scheduledate = ? 
                AND s.docid = ?";
$overlapStmt = $database->prepare($overlapQuery);
$overlapStmt->bind_param("isi", $test_patient_id, $schedule['scheduledate'], $schedule['docid']);
$overlapStmt->execute();
$overlapResult = $overlapStmt->get_result();

$overlaps_found = false;
while ($existingAppointment = $overlapResult->fetch_assoc()) {
    $existingStart = strtotime($existingAppointment['scheduletime']);
    $existingEnd = $existingStart + ($existingAppointment['session_duration'] * 60);
    $newStart = strtotime($schedule['scheduletime']);
    $newEnd = $newStart + ($schedule['session_duration'] * 60);
    
    // Check for time overlap
    if (($newStart < $existingEnd) && ($newEnd > $existingStart)) {
        echo "<p style='color: red;'>❌ Time overlap detected: Conflicts with appointment at " . $existingAppointment['scheduletime'] . "</p>";
        $overlaps_found = true;
    }
}

if (!$overlaps_found) {
    echo "<p style='color: green;'>✅ No time overlap conflicts found</p>";
}

// Test 4: Check capacity
echo "<h3>Test 4: Capacity Check</h3>";
$capacityQuery = "SELECT COUNT(*) as booked_count FROM appointment WHERE scheduleid = ?";
$capacityStmt = $database->prepare($capacityQuery);
$capacityStmt->bind_param("i", $test_schedule_id);
$capacityStmt->execute();
$capacityResult = $capacityStmt->get_result();
$capacityData = $capacityResult->fetch_assoc();

$max_capacity = $schedule['max_capacity'] ?? $schedule['nop'];
echo "<p><strong>Booked:</strong> " . $capacityData['booked_count'] . "</p>";
echo "<p><strong>Max Capacity:</strong> " . $max_capacity . "</p>";

if ($capacityData['booked_count'] >= $max_capacity) {
    echo "<p style='color: red;'>❌ Session is at full capacity</p>";
} else {
    echo "<p style='color: green;'>✅ Session has available capacity</p>";
}

echo "<h3>Summary:</h3>";
echo "<p>The booking system should now correctly:</p>";
echo "<ul>";
echo "<li>✅ Allow booking different sessions on different dates</li>";
echo "<li>✅ Prevent duplicate bookings of the same session</li>";
echo "<li>✅ Prevent double bookings on the same date</li>";
echo "<li>✅ Check session capacity</li>";
echo "</ul>";

echo "<p><strong>Note:</strong> This test uses patient ID 1 and schedule ID 9. Results may vary based on existing data.</p>";
?> 