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

$userrow = $database->query("select * from patient where pemail='$useremail'");
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["pid"];
$username=$userfetch["pname"];

// Function to check for appointment conflicts using greedy algorithm
function checkAppointmentConflicts($database, $scheduleid, $patient_id, $appointment_date) {
    $conflicts = array();
    
    // Get schedule details
    $scheduleQuery = "SELECT * FROM schedule WHERE scheduleid = ?";
    $scheduleStmt = $database->prepare($scheduleQuery);
    $scheduleStmt->bind_param("i", $scheduleid);
    $scheduleStmt->execute();
    $scheduleResult = $scheduleStmt->get_result();
    $schedule = $scheduleResult->fetch_assoc();
    
    if (!$schedule) {
        return array('error' => 'Schedule not found');
    }
    
    // Check for duplicate booking (same patient, same schedule)
    $duplicateCheck = "SELECT COUNT(*) as count FROM appointment WHERE pid = ? AND scheduleid = ?";
    $duplicateStmt = $database->prepare($duplicateCheck);
    $duplicateStmt->bind_param("ii", $patient_id, $scheduleid);
    $duplicateStmt->execute();
    $duplicateResult = $duplicateStmt->get_result();
    $duplicateData = $duplicateResult->fetch_assoc();
    
    if ($duplicateData['count'] > 0) {
        $conflicts[] = array(
            'type' => 'duplicate_booking',
            'message' => 'You have already booked this session. Duplicate bookings are not allowed.'
        );
    }
    
    // Check capacity conflicts
    $capacityQuery = "SELECT COUNT(*) as booked_count FROM appointment WHERE scheduleid = ?";
    $capacityStmt = $database->prepare($capacityQuery);
    $capacityStmt->bind_param("i", $scheduleid);
    $capacityStmt->execute();
    $capacityResult = $capacityStmt->get_result();
    $capacityData = $capacityResult->fetch_assoc();
    
    if ($capacityData['booked_count'] >= $schedule['max_capacity']) {
        $conflicts[] = array(
            'type' => 'capacity_exceeded',
            'message' => 'Session is at full capacity'
        );
    }
    
    // Check for double booking (same patient, same session date)
    $doubleBookingQuery = "SELECT a.*, s.scheduledate, s.scheduletime, s.session_duration 
                          FROM appointment a 
                          JOIN schedule s ON a.scheduleid = s.scheduleid 
                          WHERE a.pid = ? AND s.scheduledate = ?";
    $doubleBookingStmt = $database->prepare($doubleBookingQuery);
    $doubleBookingStmt->bind_param("is", $patient_id, $schedule['scheduledate']);
    $doubleBookingStmt->execute();
    $doubleBookingResult = $doubleBookingStmt->get_result();
    
    while ($existingAppointment = $doubleBookingResult->fetch_assoc()) {
        $conflicts[] = array(
            'type' => 'double_booking',
            'message' => 'You already have an appointment on this date at ' . $existingAppointment['scheduletime']
        );
    }
    
    // Check for time overlaps (same patient, overlapping time slots)
    $overlapQuery = "SELECT a.*, s.scheduledate, s.scheduletime, s.session_duration 
                    FROM appointment a 
                    JOIN schedule s ON a.scheduleid = s.scheduleid 
                    WHERE a.pid = ? AND s.scheduledate = ? 
                    AND s.docid = ?";
    $overlapStmt = $database->prepare($overlapQuery);
    $overlapStmt->bind_param("isi", $patient_id, $schedule['scheduledate'], $schedule['docid']);
    $overlapStmt->execute();
    $overlapResult = $overlapStmt->get_result();
    
    while ($existingAppointment = $overlapResult->fetch_assoc()) {
        $existingStart = strtotime($existingAppointment['scheduletime']);
        $existingEnd = $existingStart + ($existingAppointment['session_duration'] * 60);
        $newStart = strtotime($schedule['scheduletime']);
        $newEnd = $newStart + ($schedule['session_duration'] * 60);
        
        // Check for time overlap
        if (($newStart < $existingEnd) && ($newEnd > $existingStart)) {
            $conflicts[] = array(
                'type' => 'time_overlap',
                'message' => 'Time slot overlaps with existing appointment at ' . $existingAppointment['scheduletime']
            );
        }
    }
    
    return $conflicts;
}

// Function to book appointment with conflict resolution
function bookAppointment($database, $scheduleid, $patient_id, $appointment_date) {
    // Check for conflicts first
    $conflicts = checkAppointmentConflicts($database, $scheduleid, $patient_id, $appointment_date);
    
    if (!empty($conflicts)) {
        return array('success' => false, 'conflicts' => $conflicts);
    }
    
    // Get next appointment number
    $appointmentNumQuery = "SELECT COUNT(*) as count FROM appointment WHERE scheduleid = ?";
    $appointmentNumStmt = $database->prepare($appointmentNumQuery);
    $appointmentNumStmt->bind_param("i", $scheduleid);
    $appointmentNumStmt->execute();
    $appointmentNumResult = $appointmentNumStmt->get_result();
    $appointmentNumData = $appointmentNumResult->fetch_assoc();
    $appointmentNum = $appointmentNumData['count'] + 1;
    
    // Insert appointment
    $insertQuery = "INSERT INTO appointment (pid, apponum, scheduleid, appodate) VALUES (?, ?, ?, ?)";
    $insertStmt = $database->prepare($insertQuery);
    $insertStmt->bind_param("iiis", $patient_id, $appointmentNum, $scheduleid, $appointment_date);
    
    if ($insertStmt->execute()) {
        return array('success' => true, 'appointment_num' => $appointmentNum);
    } else {
        return array('success' => false, 'error' => 'Failed to book appointment');
    }
}

// Handle booking request
if ($_POST && isset($_POST['book_appointment'])) {
    $scheduleid = $_POST['scheduleid'];
    $appointment_date = $_POST['appointment_date'];
    
    $result = bookAppointment($database, $scheduleid, $userid, $appointment_date);
    
    if ($result['success']) {
        header("location: booking-complete.php?success=1&appointment_num=" . $result['appointment_num']);
        exit();
    } else {
        $bookingError = $result;
    }
}

// Get schedule details if scheduleid is provided
$schedule = null;
if (isset($_GET['scheduleid'])) {
    $scheduleid = $_GET['scheduleid'];
    
    $scheduleQuery = "SELECT s.*, d.docname, d.docemail, d.doctel, sp.sname as specialty_name 
                     FROM schedule s 
                     JOIN doctor d ON s.docid = d.docid 
                     JOIN specialties sp ON d.specialties = sp.id 
                     WHERE s.scheduleid = ?";
    $scheduleStmt = $database->prepare($scheduleQuery);
    $scheduleStmt->bind_param("i", $scheduleid);
    $scheduleStmt->execute();
    $scheduleResult = $scheduleStmt->get_result();
    $schedule = $scheduleResult->fetch_assoc();
    
    if ($schedule) {
        // Check current booking status
        $currentBookingsQuery = "SELECT COUNT(*) as booked_count FROM appointment WHERE scheduleid = ?";
        $currentBookingsStmt = $database->prepare($currentBookingsQuery);
        $currentBookingsStmt->bind_param("i", $scheduleid);
        $currentBookingsStmt->execute();
        $currentBookingsResult = $currentBookingsStmt->get_result();
        $currentBookingsData = $currentBookingsResult->fetch_assoc();
        
        $schedule['booked_count'] = $currentBookingsData['booked_count'];
        $schedule['available_slots'] = $schedule['max_capacity'] - $currentBookingsData['booked_count'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Enhanced Booking</title>
    <style>
        .booking-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .booking-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .session-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .info-item h4 {
            margin: 0 0 5px 0;
            color: var(--btnice);
        }
        .capacity-indicator {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 15px 0;
        }
        .capacity-bar {
            flex: 1;
            height: 20px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }
        .capacity-fill {
            height: 100%;
            background: var(--btnice);
            transition: width 0.3s ease;
        }
        .conflict-alert {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .booking-form {
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--btnice);
        }
        .booking-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn-book {
            background: var(--btnice);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-book:hover {
            background: #0056b3;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-cancel:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo substr($username,0,13)  ?>..</p>
                                    <p class="profile-subtitle"><?php echo substr($useremail,0,22)  ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                <a href="../logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-home " >
                        <a href="index.php" class="non-style-link-menu "><div><p class="menu-text">Home</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctors.php" class="non-style-link-menu"><div><p class="menu-text">All Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctor-recommendation.php" class="non-style-link-menu"><div><p class="menu-text">Doctor Recommendations</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctor-search.php" class="non-style-link-menu"><div><p class="menu-text">Search Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-session menu-active menu-icon-session-active">
                        <a href="schedule.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Scheduled Sessions</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">My Bookings</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-settings">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%">
                        <a href="schedule.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">Enhanced Booking System</p>
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 
                            date_default_timezone_set('Asia/Kathmandu');
                            echo date('Y-m-d');
                            ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="4">
                        <div class="booking-container">
                            <?php if ($schedule): ?>
                                <div class="booking-card">
                                    <h2 style="color: var(--btnice); margin-bottom: 20px;">Session Booking Details</h2>
                                    
                                    <div class="session-info">
                                        <div class="info-item">
                                            <h4>Doctor</h4>
                                            <p><?php echo htmlspecialchars($schedule['docname']); ?></p>
                                        </div>
                                        <div class="info-item">
                                            <h4>Specialty</h4>
                                            <p><?php echo htmlspecialchars($schedule['specialty_name']); ?></p>
                                        </div>
                                        <div class="info-item">
                                            <h4>Session Title</h4>
                                            <p><?php echo htmlspecialchars($schedule['title']); ?></p>
                                        </div>
                                        <div class="info-item">
                                            <h4>Date & Time</h4>
                                            <p><?php echo $schedule['scheduledate'] . ' at ' . $schedule['scheduletime']; ?></p>
                                        </div>
                                        <div class="info-item">
                                            <h4>Duration</h4>
                                            <p><?php echo $schedule['session_duration']; ?> minutes</p>
                                        </div>
                                        <div class="info-item">
                                            <h4>Fee</h4>
                                            <p>LKR 2,000.00</p>
                                        </div>
                                    </div>
                                    
                                    <div class="capacity-indicator">
                                        <span>Availability:</span>
                                        <div class="capacity-bar">
                                            <?php 
                                            $capacityPercentage = ($schedule['booked_count'] / $schedule['max_capacity']) * 100;
                                            ?>
                                            <div class="capacity-fill" style="width: <?php echo $capacityPercentage; ?>%"></div>
                                        </div>
                                        <span><?php echo $schedule['available_slots']; ?> slots available</span>
                                    </div>
                                    
                                    <?php if (isset($bookingError) && !$bookingError['success']): ?>
                                        <div class="conflict-alert">
                                            <h4>Booking Conflicts Detected:</h4>
                                            <?php foreach ($bookingError['conflicts'] as $conflict): ?>
                                                <p>• <?php echo htmlspecialchars($conflict['message']); ?></p>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($schedule['available_slots'] > 0): ?>
                                        <form method="POST" class="booking-form">
                                            <input type="hidden" name="scheduleid" value="<?php echo $schedule['scheduleid']; ?>">
                                            <input type="hidden" name="appointment_date" value="<?php echo date('Y-m-d'); ?>">
                                            
                                            <div class="form-group">
                                                <label>Confirm Booking Date:</label>
                                                <input type="date" value="<?php echo date('Y-m-d'); ?>" readonly>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label>Patient Name:</label>
                                                <input type="text" value="<?php echo htmlspecialchars($username); ?>" readonly>
                                            </div>
                                            
                                            <div class="booking-actions">
                                                <button type="submit" name="book_appointment" class="btn-book">
                                                    Confirm Booking
                                                </button>
                                                <a href="schedule.php" class="btn-cancel">Cancel</a>
                                            </div>
                                        </form>
                                    <?php else: ?>
                                        <div class="conflict-alert">
                                            <h4>Session Full</h4>
                                            <p>This session has reached maximum capacity. Please try another session.</p>
                                            <a href="schedule.php" class="btn-cancel">Back to Sessions</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="booking-card">
                                    <h2 style="color: #dc3545;">Error</h2>
                                    <p>Session not found or invalid session ID.</p>
                                    <a href="schedule.php" class="btn-cancel">Back to Sessions</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html> 