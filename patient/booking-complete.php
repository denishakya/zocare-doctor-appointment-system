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

$success = false;
$appointment_num = 0;
$booking_details = null;
$error_message = "";

// Handle POST request for booking appointment
if ($_POST && isset($_POST['booknow'])) {
    $scheduleid = $_POST['scheduleid'];
    $apponum = $_POST['apponum'];
    $appointment_date = $_POST['date'];
    
    // Check for duplicate booking (same patient, same schedule)
    $duplicateCheck = "SELECT COUNT(*) as count FROM appointment WHERE pid = ? AND scheduleid = ?";
    $duplicateStmt = $database->prepare($duplicateCheck);
    $duplicateStmt->bind_param("ii", $userid, $scheduleid);
    $duplicateStmt->execute();
    $duplicateResult = $duplicateStmt->get_result();
    $duplicateData = $duplicateResult->fetch_assoc();
    
    if ($duplicateData['count'] > 0) {
        $error_message = "You have already booked this session. Duplicate bookings are not allowed.";
    } else {
        // Check for capacity
        $capacityQuery = "SELECT s.max_capacity, COUNT(a.appoid) as booked_count 
                         FROM schedule s 
                         LEFT JOIN appointment a ON s.scheduleid = a.scheduleid 
                         WHERE s.scheduleid = ? 
                         GROUP BY s.scheduleid";
        $capacityStmt = $database->prepare($capacityQuery);
        $capacityStmt->bind_param("i", $scheduleid);
        $capacityStmt->execute();
        $capacityResult = $capacityStmt->get_result();
        $capacityData = $capacityResult->fetch_assoc();
        
        if ($capacityData && $capacityData['booked_count'] >= $capacityData['max_capacity']) {
            $error_message = "This session is at full capacity. Please try another session.";
        } else {
            // Insert the appointment
            $insertQuery = "INSERT INTO appointment (pid, apponum, scheduleid, appodate) VALUES (?, ?, ?, ?)";
            $insertStmt = $database->prepare($insertQuery);
            $insertStmt->bind_param("iiis", $userid, $apponum, $scheduleid, $appointment_date);
            
            if ($insertStmt->execute()) {
                $success = true;
                $appointment_num = $apponum;
                
                // Get booking details for display
                $bookingQuery = "SELECT a.*, s.title, s.scheduledate, s.scheduletime, s.session_duration,
                                d.docname, d.docemail, d.doctel, sp.sname as specialty_name
                                FROM appointment a 
                                JOIN schedule s ON a.scheduleid = s.scheduleid
                                JOIN doctor d ON s.docid = d.docid
                                JOIN specialties sp ON d.specialties = sp.id
                                WHERE a.pid = ? AND a.scheduleid = ? AND a.apponum = ?
                                ORDER BY a.appoid DESC 
                                LIMIT 1";
                $bookingStmt = $database->prepare($bookingQuery);
                $bookingStmt->bind_param("iii", $userid, $scheduleid, $apponum);
                $bookingStmt->execute();
                $bookingResult = $bookingStmt->get_result();
                $booking_details = $bookingResult->fetch_assoc();
            } else {
                $error_message = "Failed to book appointment. Please try again.";
            }
        }
    }
}

// Handle success redirect from enhanced booking
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $success = true;
    $appointment_num = isset($_GET['appointment_num']) ? $_GET['appointment_num'] : 0;
    
    // Get the latest booking details for this patient
    $bookingQuery = "SELECT a.*, s.title, s.scheduledate, s.scheduletime, s.session_duration,
                     d.docname, d.docemail, d.doctel, sp.sname as specialty_name
                     FROM appointment a 
                     JOIN schedule s ON a.scheduleid = s.scheduleid
                     JOIN doctor d ON s.docid = d.docid
                     JOIN specialties sp ON d.specialties = sp.id
                     WHERE a.pid = ? 
                     ORDER BY a.appoid DESC 
                     LIMIT 1";
    $bookingStmt = $database->prepare($bookingQuery);
    $bookingStmt->bind_param("i", $userid);
    $bookingStmt->execute();
    $bookingResult = $bookingStmt->get_result();
    $booking_details = $bookingResult->fetch_assoc();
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
        
    <title>Booking Complete</title>
    <style>
        .success-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .success-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin: 20px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
        .error-icon {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .appointment-number {
            background: var(--btnice);
            color: white;
            padding: 20px;
            border-radius: 10px;
            font-size: 48px;
            font-weight: bold;
            margin: 20px 0;
            display: inline-block;
        }
        .booking-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 20px 0;
            text-align: left;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: bold;
            color: #333;
        }
        .detail-value {
            color: #666;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        .btn-primary-action {
            background: var(--btnice);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s ease;
        }
        .btn-primary-action:hover {
            background: #0056b3;
        }
        .btn-secondary-action {
            background: #6c757d;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s ease;
        }
        .btn-secondary-action:hover {
            background: #5a6268;
        }
        .conflict-free-badge {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            margin: 10px 0;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #f5c6cb;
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
                    <td class="menu-btn menu-icon-session">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Scheduled Sessions</p></div></a>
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
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">Booking Confirmation</p>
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
                        <div class="success-container">
                            <?php if ($success && $booking_details): ?>
                                <div class="success-card">
                                    <div class="success-icon">✓</div>
                                    <h2 style="color: #28a745; margin-bottom: 10px;">Booking Successful!</h2>
                                    <p style="color: #666; margin-bottom: 20px;">Your appointment has been confirmed with duplicate prevention.</p>
                                    
                                    <div class="conflict-free-badge">
                                        ✓ Duplicate Prevention Active
                                    </div>
                                    
                                    <div class="appointment-number">
                                        <?php echo $appointment_num; ?>
                                    </div>
                                    <p style="color: #666; margin-bottom: 30px;">Your Appointment Number</p>
                                    
                                    <div class="booking-details">
                                        <h3 style="color: var(--btnice); margin-bottom: 20px;">Booking Details</h3>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Patient Name:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($username); ?></span>
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Doctor:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($booking_details['docname']); ?></span>
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Specialty:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($booking_details['specialty_name']); ?></span>
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Session:</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($booking_details['title']); ?></span>
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Date:</span>
                                            <span class="detail-value"><?php echo $booking_details['scheduledate']; ?></span>
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Time:</span>
                                            <span class="detail-value"><?php echo $booking_details['scheduletime']; ?> (<?php echo $booking_details['session_duration']; ?> minutes)</span>
                                        </div>
                                        
                                        <div class="detail-row">
                                            <span class="detail-label">Fee:</span>
                                            <span class="detail-value">LKR 2,000.00</span>
                                        </div>
                                    </div>
                                    
                                    <div class="action-buttons">
                                        <a href="appointment.php" class="btn-primary-action">
                                            View My Bookings
                                        </a>
                                        <a href="schedule.php" class="btn-secondary-action">
                                            Book Another Session
                                        </a>
                                        <a href="doctor-recommendation.php" class="btn-secondary-action">
                                            Get Recommendations
                                        </a>
                                    </div>
                                </div>
                            <?php elseif ($error_message): ?>
                                <div class="success-card">
                                    <div class="error-icon">✗</div>
                                    <h2 style="color: #dc3545; margin-bottom: 10px;">Booking Failed</h2>
                                    
                                    <div class="error-message">
                                        <?php echo htmlspecialchars($error_message); ?>
                                    </div>
                                    
                                    <div class="action-buttons">
                                        <a href="schedule.php" class="btn-primary-action">
                                            Try Another Session
                                        </a>
                                        <a href="appointment.php" class="btn-secondary-action">
                                            View My Bookings
                                        </a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="success-card">
                                    <div style="font-size: 80px; color: #dc3545; margin-bottom: 20px;">✗</div>
                                    <h2 style="color: #dc3545; margin-bottom: 10px;">Booking Failed</h2>
                                    <p style="color: #666; margin-bottom: 30px;">There was an issue with your booking. Please try again.</p>
                                    
                                    <div class="action-buttons">
                                        <a href="schedule.php" class="btn-primary-action">
                                            Try Again
                                        </a>
                                        <a href="appointment.php" class="btn-secondary-action">
                                            View My Bookings
                                        </a>
                                    </div>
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