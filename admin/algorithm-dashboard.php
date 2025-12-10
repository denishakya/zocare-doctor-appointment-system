<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
    }
}else{
    header("location: ../login.php");
}

include("../connection.php");

// Get algorithm performance statistics
$performance_query = "SELECT 
    algorithm_name,
    AVG(processing_time_ms) as avg_processing_time,
    AVG(doctors_processed) as avg_doctors_processed,
    AVG(accuracy_score) as avg_accuracy,
    COUNT(*) as total_runs,
    MAX(created_at) as last_run
FROM algorithm_performance 
GROUP BY algorithm_name
ORDER BY avg_accuracy DESC";

$performance_result = $database->query($performance_query);
$performance_data = [];
while ($row = $performance_result->fetch_assoc()) {
    $performance_data[] = $row;
}

// Get recent algorithm logs
$logs_query = "SELECT 
    al.*,
    p.pname as patient_name
FROM algorithm_logs al
LEFT JOIN patient p ON al.patient_id = p.pid
ORDER BY al.created_at DESC
LIMIT 20";

$logs_result = $database->query($logs_query);
$logs_data = [];
while ($row = $logs_result->fetch_assoc()) {
    $logs_data[] = $row;
}

// Get algorithm settings
$settings_query = "SELECT * FROM algorithm_settings WHERE is_active = 1";
$settings_result = $database->query($settings_query);
$settings_data = [];
while ($row = $settings_result->fetch_assoc()) {
    $settings_data[$row['setting_name']] = $row;
}

// Handle settings update
if ($_POST && isset($_POST['update_settings'])) {
    foreach ($_POST['settings'] as $setting_name => $value) {
        $update_query = "UPDATE algorithm_settings SET setting_value = ? WHERE setting_name = ?";
        $stmt = $database->prepare($update_query);
        $stmt->bind_param("ss", $value, $setting_name);
        $stmt->execute();
    }
    header("location: algorithm-dashboard.php?success=1");
    exit();
}

// Get top performing doctors by algorithm scores
$top_doctors_query = "SELECT 
    d.docname,
    d.algorithm_score,
    d.vector_similarity_score,
    d.euclidean_distance_score,
    d.collaborative_filtering_score,
    d.avg_rating,
    s.sname as specialty
FROM doctor d
LEFT JOIN specialties s ON d.specialties = s.id
WHERE d.algorithm_score > 0
ORDER BY d.algorithm_score DESC
LIMIT 10";

$top_doctors_result = $database->query($top_doctors_query);
$top_doctors = [];
while ($row = $top_doctors_result->fetch_assoc()) {
    $top_doctors[] = $row;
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
    <title>Algorithm Dashboard</title>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid var(--btnice);
        }
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: var(--btnice);
            margin-bottom: 5px;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        .performance-table {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .settings-form {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .setting-item:last-child {
            border-bottom: none;
        }
        .setting-input {
            width: 100px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .algorithm-badge {
            background: var(--btnice);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            margin-right: 5px;
        }
        .score-bar {
            background: #f0f0f0;
            border-radius: 10px;
            height: 8px;
            margin: 5px 0;
        }
        .score-fill {
            background: var(--btnice);
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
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
                                    <p class="profile-title">Administrator</p>
                                    <p class="profile-subtitle">admin@zocare.com</p>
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
                    <td class="menu-btn menu-icon-dashbord">
                        <a href="index.php" class="non-style-link-menu"><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctors.php" class="non-style-link-menu"><div><p class="menu-text">Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Schedule</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">Appointment</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Patients</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-session menu-active menu-icon-session-active">
                        <a href="algorithm-dashboard.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Algorithm Dashboard</p></div></a>
                    </td>
                </tr>
            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; " >
                <tr >
                    <td width="13%">
                        <a href="index.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">Mathematical Algorithm Dashboard</p>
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
                
                <?php if (isset($_GET['success'])): ?>
                <tr>
                    <td colspan="4">
                        <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; padding: 15px; margin: 20px 0; color: #155724;">
                            ✅ Algorithm settings updated successfully!
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
                
                <tr>
                    <td colspan="4">
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-value"><?php echo count($performance_data); ?></div>
                                <div class="stat-label">Active Algorithms</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value"><?php echo count($logs_data); ?></div>
                                <div class="stat-label">Recent Recommendations</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">
                                    <?php 
                                    $avg_accuracy = array_sum(array_column($performance_data, 'avg_accuracy')) / count($performance_data);
                                    echo round($avg_accuracy * 100, 1) . '%';
                                    ?>
                                </div>
                                <div class="stat-label">Average Accuracy</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">
                                    <?php 
                                    $avg_time = array_sum(array_column($performance_data, 'avg_processing_time')) / count($performance_data);
                                    echo round($avg_time, 0) . 'ms';
                                    ?>
                                </div>
                                <div class="stat-label">Average Processing Time</div>
                            </div>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="4">
                        <div class="performance-table">
                            <h3 style="margin-top: 0; color: var(--btnice);">Algorithm Performance Statistics</h3>
                            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                                <tr style="background: #f8f9fa;">
                                    <th style="padding: 12px; text-align: left;">Algorithm</th>
                                    <th style="padding: 12px; text-align: center;">Accuracy</th>
                                    <th style="padding: 12px; text-align: center;">Processing Time</th>
                                    <th style="padding: 12px; text-align: center;">Total Runs</th>
                                    <th style="padding: 12px; text-align: center;">Last Run</th>
                                </tr>
                                <?php foreach ($performance_data as $algorithm): ?>
                                <tr>
                                    <td style="padding: 12px;">
                                        <span class="algorithm-badge"><?php echo ucfirst(str_replace('_', ' ', $algorithm['algorithm_name'])); ?></span>
                                    </td>
                                    <td style="padding: 12px; text-align: center;">
                                        <div style="display: flex; align-items: center; justify-content: center;">
                                            <span style="margin-right: 10px;"><?php echo round($algorithm['avg_accuracy'] * 100, 1); ?>%</span>
                                            <div class="score-bar" style="width: 100px;">
                                                <div class="score-fill" style="width: <?php echo $algorithm['avg_accuracy'] * 100; ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 12px; text-align: center;"><?php echo round($algorithm['avg_processing_time'], 0); ?>ms</td>
                                    <td style="padding: 12px; text-align: center;"><?php echo $algorithm['total_runs']; ?></td>
                                    <td style="padding: 12px; text-align: center;"><?php echo date('M j, Y', strtotime($algorithm['last_run'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="4">
                        <div class="settings-form">
                            <h3 style="margin-top: 0; color: var(--btnice);">Algorithm Settings</h3>
                            <form method="POST" action="">
                                <?php foreach ($settings_data as $setting_name => $setting): ?>
                                <div class="setting-item">
                                    <div>
                                        <strong><?php echo ucwords(str_replace('_', ' ', $setting_name)); ?></strong>
                                        <br><small style="color: #666;"><?php echo $setting['description']; ?></small>
                                    </div>
                                    <input type="number" name="settings[<?php echo $setting_name; ?>]" 
                                           value="<?php echo $setting['setting_value']; ?>" 
                                           step="0.01" min="0" max="1" 
                                           class="setting-input">
                                </div>
                                <?php endforeach; ?>
                                <div style="text-align: center; margin-top: 20px;">
                                    <input type="submit" name="update_settings" value="Update Settings" class="login-btn btn-primary btn">
                                </div>
                            </form>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="4">
                        <div class="performance-table">
                            <h3 style="margin-top: 0; color: var(--btnice);">Top Performing Doctors by Algorithm Scores</h3>
                            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                                <tr style="background: #f8f9fa;">
                                    <th style="padding: 12px; text-align: left;">Doctor</th>
                                    <th style="padding: 12px; text-align: center;">Ensemble Score</th>
                                    <th style="padding: 12px; text-align: center;">Vector Score</th>
                                    <th style="padding: 12px; text-align: center;">Euclidean Score</th>
                                    <th style="padding: 12px; text-align: center;">Collaborative Score</th>
                                    <th style="padding: 12px; text-align: center;">Rating</th>
                                </tr>
                                <?php foreach ($top_doctors as $doctor): ?>
                                <tr>
                                    <td style="padding: 12px;">
                                        <strong><?php echo htmlspecialchars($doctor['docname']); ?></strong>
                                        <br><small style="color: #666;"><?php echo htmlspecialchars($doctor['specialty']); ?></small>
                                    </td>
                                    <td style="padding: 12px; text-align: center;">
                                        <div class="score-bar" style="width: 100px; margin: 0 auto;">
                                            <div class="score-fill" style="width: <?php echo $doctor['algorithm_score'] * 100; ?>%"></div>
                                        </div>
                                        <small><?php echo round($doctor['algorithm_score'] * 100, 1); ?>%</small>
                                    </td>
                                    <td style="padding: 12px; text-align: center;"><?php echo round($doctor['vector_similarity_score'] * 100, 1); ?>%</td>
                                    <td style="padding: 12px; text-align: center;"><?php echo round($doctor['euclidean_distance_score'] * 100, 1); ?>%</td>
                                    <td style="padding: 12px; text-align: center;"><?php echo round($doctor['collaborative_filtering_score'] * 100, 1); ?>%</td>
                                    <td style="padding: 12px; text-align: center;">
                                        <?php echo $doctor['avg_rating']; ?>/5
                                        (<?php echo round($doctor['avg_rating'] * 20, 0); ?>%)
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <td colspan="4">
                        <div class="performance-table">
                            <h3 style="margin-top: 0; color: var(--btnice);">Recent Algorithm Usage Logs</h3>
                            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                                <tr style="background: #f8f9fa;">
                                    <th style="padding: 12px; text-align: left;">Patient</th>
                                    <th style="padding: 12px; text-align: center;">Algorithm</th>
                                    <th style="padding: 12px; text-align: center;">Processing Time</th>
                                    <th style="padding: 12px; text-align: center;">Doctors Found</th>
                                    <th style="padding: 12px; text-align: center;">Top Score</th>
                                    <th style="padding: 12px; text-align: center;">Date</th>
                                </tr>
                                <?php foreach ($logs_data as $log): ?>
                                <tr>
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($log['patient_name']); ?></td>
                                    <td style="padding: 12px; text-align: center;">
                                        <span class="algorithm-badge"><?php echo ucfirst(str_replace('_', ' ', $log['algorithm_type'])); ?></span>
                                    </td>
                                    <td style="padding: 12px; text-align: center;"><?php echo $log['processing_time_ms']; ?>ms</td>
                                    <td style="padding: 12px; text-align: center;"><?php echo $log['doctors_found']; ?></td>
                                    <td style="padding: 12px; text-align: center;"><?php echo round($log['top_recommendation_score'] * 100, 1); ?>%</td>
                                    <td style="padding: 12px; text-align: center;"><?php echo date('M j, Y H:i', strtotime($log['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
