<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Doctor Recommendation</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .symptom-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .symptom-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .symptom-card:hover {
            border-color: var(--btnice);
            transform: translateY(-2px);
        }
        .symptom-card.selected {
            border-color: var(--btnice);
            background-color: #f0f8ff;
        }
        .symptom-card input[type="checkbox"] {
            margin-right: 10px;
        }
        .recommendation-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin: 15px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 5px solid var(--btnice);
        }
        .doctor-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .doctor-details h3 {
            color: var(--btnice);
            margin: 0 0 5px 0;
        }
        .doctor-details p {
            margin: 2px 0;
            color: #666;
        }
        .match-score {
            background: var(--btnice);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        .specialty-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin: 10px 0;
        }
        .specialty-tag {
            background: #e8f4fd;
            color: var(--btnice);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .filter-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .search-box {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .search-box:focus {
            outline: none;
            border-color: var(--btnice);
        }
    </style>
</head>
<body>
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

    // Function to get doctor recommendations based on symptoms
    function getDoctorRecommendations($database, $selectedSymptoms, $searchTerm = '') {
        $recommendations = array();
        
        if (empty($selectedSymptoms)) {
            // If no symptoms selected, return all doctors
            $sql = "SELECT d.*, s.sname as specialty_name, 
                    COALESCE(d.avg_rating, 0) as rating,
                    COALESCE(d.total_ratings, 0) as total_ratings
                    FROM doctor d 
                    LEFT JOIN specialties s ON d.specialties = s.id";
            
            if (!empty($searchTerm)) {
                $sql .= " WHERE d.docname LIKE '%$searchTerm%' OR s.sname LIKE '%$searchTerm%'";
            }
            
            $sql .= " ORDER BY d.avg_rating DESC, d.docname ASC";
        } else {
            // Get doctors based on symptom matching
            $symptomIds = implode(',', $selectedSymptoms);
            
            $sql = "SELECT DISTINCT d.*, s.sname as specialty_name,
                    COALESCE(d.avg_rating, 0) as rating,
                    COALESCE(d.total_ratings, 0) as total_ratings,
                    COUNT(dsm.symptom_id) as matched_symptoms,
                    AVG(dsm.priority) as avg_priority
                    FROM doctor d 
                    LEFT JOIN specialties s ON d.specialties = s.id
                    LEFT JOIN doctor_symptom_mapping dsm ON d.docid = dsm.docid 
                    AND dsm.symptom_id IN ($symptomIds)
                    WHERE dsm.symptom_id IS NOT NULL";
            
            if (!empty($searchTerm)) {
                $sql .= " AND (d.docname LIKE '%$searchTerm%' OR s.sname LIKE '%$searchTerm%')";
            }
            
            $sql .= " GROUP BY d.docid 
                    ORDER BY matched_symptoms DESC, avg_priority ASC, d.avg_rating DESC";
        }
        
        $result = $database->query($sql);
        
        while ($row = $result->fetch_assoc()) {
            $recommendations[] = $row;
        }
        
        return $recommendations;
    }

    // Get all symptoms for the form
    $symptomsQuery = "SELECT * FROM symptoms ORDER BY category, symptom_name";
    $symptomsResult = $database->query($symptomsQuery);
    $symptoms = array();
    while ($row = $symptomsResult->fetch_assoc()) {
        $symptoms[] = $row;
    }

    // Get all specialties for filtering
    $specialtiesQuery = "SELECT * FROM specialties ORDER BY sname";
    $specialtiesResult = $database->query($specialtiesQuery);
    $specialties = array();
    while ($row = $specialtiesResult->fetch_assoc()) {
        $specialties[] = $row;
    }

    $selectedSymptoms = array();
    $searchTerm = '';
    $recommendations = array();

    if ($_POST) {
        if (isset($_POST['symptoms'])) {
            $selectedSymptoms = $_POST['symptoms'];
        }
        if (isset($_POST['search'])) {
            $searchTerm = $_POST['search'];
        }
        
        $recommendations = getDoctorRecommendations($database, $selectedSymptoms, $searchTerm);
    }
    ?>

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
                    <td class="menu-btn menu-icon-doctor menu-active menu-icon-doctor-active">
                        <a href="doctor-recommendation.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Doctor Recommendations</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctor-search.php" class="non-style-link-menu"><div><p class="menu-text">Search Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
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
                        <a href="doctors.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">Doctor Recommendation System</p>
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
                    <td colspan="4" style="padding-top:10px;">
                        <div class="filter-section">
                            <h3 style="margin-top: 0; color: var(--btnice);">Doctor Recommendation System</h3>
                            <p style="color: #666; margin-bottom: 20px;">Select symptoms to get personalized doctor recommendations based on your health needs.</p>
                            
                            <!-- Advanced Algorithm Link -->
                            <div style="background: #e8f4fd; border-radius: 8px; padding: 15px; margin-bottom: 20px; border-left: 4px solid var(--btnice);">
                                <h4 style="margin: 0 0 10px 0; color: var(--btnice);">🚀 Advanced Mathematical Algorithm</h4>
                                <p style="margin: 0 0 15px 0; color: #666; font-size: 14px;">
                                    Try our new advanced recommendation system using mathematical algorithms including Vector Space Model, 
                                    Cosine Similarity, Weighted Euclidean Distance, and Matrix-based Collaborative Filtering.
                                </p>
                                <a href="advanced-doctor-recommendation.php" class="non-style-link">
                                    <button class="btn-primary btn" style="padding: 10px 20px; font-size: 14px;">
                                        <font class="tn-in-text">Try Advanced Algorithm</font>
                                    </button>
                                </a>
                            </div>
                            
                            <form method="POST" action="">
                                <h3 style="margin-top: 0; color: var(--btnice);">Step 1: Select Your Symptoms</h3>
                                <p style="color: #666; margin-bottom: 20px;">Select all symptoms that apply to you. This helps us recommend the most suitable doctors.</p>
                                
                                <div class="symptom-grid">
                                    <?php foreach ($symptoms as $symptom): ?>
                                    <div class="symptom-card">
                                        <label style="display: flex; align-items: center; cursor: pointer;">
                                            <input type="checkbox" name="symptoms[]" value="<?php echo $symptom['symptom_id']; ?>" 
                                                   <?php echo in_array($symptom['symptom_id'], $selectedSymptoms) ? 'checked' : ''; ?>>
                                            <div>
                                                <strong><?php echo $symptom['symptom_name']; ?></strong>
                                                <br><small style="color: #666;"><?php echo $symptom['category']; ?></small>
                                            </div>
                                        </label>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <h3 style="margin-top: 30px; color: var(--btnice);">Step 2: Search (Optional)</h3>
                                <input type="text" name="search" class="search-box" placeholder="Search by doctor name or specialty..." 
                                       value="<?php echo htmlspecialchars($searchTerm); ?>">
                                
                                <div style="text-align: center; margin-top: 20px;">
                                    <input type="submit" value="Get Recommendations" class="login-btn btn-primary btn" style="padding: 12px 30px;">
                                </div>
                            </form>
                        </div>
                    </td>
                </tr>
                
                <?php if (!empty($recommendations)): ?>
                <tr>
                    <td colspan="4">
                        <div style="padding: 20px;">
                            <h3 style="color: var(--btnice); margin-bottom: 20px;">
                                Recommended Doctors (<?php echo count($recommendations); ?> found)
                            </h3>
                            
                            <?php foreach ($recommendations as $index => $doctor): ?>
                            <div class="recommendation-card">
                                <div class="doctor-info">
                                    <div class="doctor-details">
                                        <h3><?php echo htmlspecialchars($doctor['docname']); ?></h3>
                                        <p><strong>Specialty:</strong> <?php echo htmlspecialchars($doctor['specialty_name']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($doctor['docemail']); ?></p>
                                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($doctor['doctel']); ?></p>
                                        <?php if ($doctor['rating'] > 0): ?>
                                        <p><strong>Rating:</strong> 
                                            <?php 
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $doctor['rating']) {
                                                    echo '★';
                                                } else {
                                                    echo '☆';
                                                }
                                            }
                                            echo ' (' . $doctor['rating'] . '/5 - ' . $doctor['total_ratings'] . ' reviews)';
                                            ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="match-score">
                                        <?php 
                                        if (isset($doctor['matched_symptoms'])) {
                                            $matchPercentage = ($doctor['matched_symptoms'] / count($selectedSymptoms)) * 100;
                                            echo round($matchPercentage) . '% Match';
                                        } else {
                                            echo 'General';
                                        }
                                        ?>
                                    </div>
                                </div>
                                
                                <div class="action-buttons">
                                    <a href="?action=view&id=<?php echo $doctor['docid']; ?>" class="non-style-link">
                                        <button class="btn-primary-soft btn" style="padding: 10px 20px;">
                                            <font class="tn-in-text">View Details</font>
                                        </button>
                                    </a>
                                    <a href="?action=session&id=<?php echo $doctor['docid']; ?>&name=<?php echo urlencode($doctor['docname']); ?>" class="non-style-link">
                                        <button class="btn-primary-soft btn" style="padding: 10px 20px;">
                                            <font class="tn-in-text">Book Session</font>
                                        </button>
                                    </a>
                                    <a href="?action=rate&id=<?php echo $doctor['docid']; ?>&name=<?php echo urlencode($doctor['docname']); ?>" class="non-style-link">
                                        <button class="btn-primary-soft btn" style="padding: 10px 20px;">
                                            <font class="tn-in-text">Rate Doctor</font>
                                        </button>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                </tr>
                <?php elseif ($_POST): ?>
                <tr>
                    <td colspan="4">
                        <center>
                            <br><br><br><br>
                            <img src="../img/notfound.svg" width="25%">
                            <br>
                            <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">
                                No doctors found matching your criteria. Try selecting different symptoms or search terms.
                            </p>
                        </center>
                        <br><br><br><br>
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <?php 
    if($_GET && isset($_GET["id"]) && isset($_GET["action"])){
        $id=$_GET["id"];
        $action=$_GET["action"];
        
        if($action=='view'){
            $sqlmain= "select * from doctor where docid='$id'";
            $result= $database->query($sqlmain);
            $row=$result->fetch_assoc();
            $name=$row["docname"];
            $email=$row["docemail"];
            $spe=$row["specialties"];
            
            $spcil_res= $database->query("select sname from specialties where id='$spe'");
            $spcil_array= $spcil_res->fetch_assoc();
            $spcil_name=$spcil_array["sname"];
            $nic=$row['docnic'];
            $tele=$row['doctel'];
            
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2></h2>
                        <a class="close" href="doctor-recommendation.php">&times;</a>
                        <div class="content">
                            Zocare Web App<br>
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                            <tr>
                                <td>
                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Doctor Details</p><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Name: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$name.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="Email" class="form-label">Email: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                '.$email.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="spec" class="form-label">Specialty: </label>
                                </td>
                            </tr>
                            <tr>
                            <td class="label-td" colspan="2">
                            '.$spcil_name.'<br><br>
                            </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="doctor-recommendation.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a>
                                </td>
                            </tr>
                        </table>
                        </div>
                    </center>
                    <br><br>
            </div>
            </div>
            ';
        }elseif($action=='session' && isset($_GET["name"])){
            $name=$_GET["name"];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Redirect to Doctor Sessions?</h2>
                        <a class="close" href="doctor-recommendation.php">&times;</a>
                        <div class="content">
                            You want to view all sessions by <br>('.substr($name,0,40).').
                        </div>
                        <form action="schedule.php" method="post" style="display: flex">
                                <input type="hidden" name="search" value="'.$name.'">
                        <div style="display: flex;justify-content:center;margin-left:45%;margin-top:6%;;margin-bottom:6%;">
                        <input type="submit"  value="Yes" class="btn-primary btn"   >
                        </div>
                    </center>
            </div>
            </div>
            ';
        }elseif($action=='rate' && isset($_GET["name"])){
            $name=$_GET["name"];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Rate Doctor</h2>
                        <a class="close" href="doctor-recommendation.php">&times;</a>
                        <div class="content">
                            Rate your experience with '.$name.'
                        </div>
                        <form action="rate-doctor.php" method="post">
                            <input type="hidden" name="docid" value="'.$id.'">
                            <input type="hidden" name="patient_id" value="'.$userid.'">
                            <div style="margin: 20px 0;">
                                <label>Rating:</label><br>
                                <select name="rating" required style="padding: 8px; margin: 10px 0; width: 200px;">
                                    <option value="">Select Rating</option>
                                    <option value="5">5 - Excellent</option>
                                    <option value="4">4 - Very Good</option>
                                    <option value="3">3 - Good</option>
                                    <option value="2">2 - Fair</option>
                                    <option value="1">1 - Poor</option>
                                </select>
                            </div>
                            <div style="margin: 20px 0;">
                                <label>Review (Optional):</label><br>
                                <textarea name="review" rows="3" style="padding: 8px; margin: 10px 0; width: 300px;" placeholder="Share your experience..."></textarea>
                            </div>
                            <div style="display: flex;justify-content:center;margin-top:6%;margin-bottom:6%;">
                                <input type="submit" value="Submit Rating" class="btn-primary btn">
                            </div>
                        </form>
                    </center>
            </div>
            </div>
            ';
        }
    }
    ?>

    <script>
        // Add interactivity to symptom cards
        document.addEventListener('DOMContentLoaded', function() {
            const symptomCards = document.querySelectorAll('.symptom-card');
            
            symptomCards.forEach(card => {
                const checkbox = card.querySelector('input[type="checkbox"]');
                
                card.addEventListener('click', function(e) {
                    if (e.target !== checkbox) {
                        checkbox.checked = !checkbox.checked;
                    }
                    
                    if (checkbox.checked) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }
                });
                
                // Update card appearance on checkbox change
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }
                });
            });
        });
    </script>
</body>
</html> 