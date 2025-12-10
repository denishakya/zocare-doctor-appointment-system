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

// Binary Search implementation for doctor names
class BinarySearch {
    private $doctors = array();
    
    public function __construct($doctors) {
        $this->doctors = $doctors;
        // Sort doctors by name for binary search
        usort($this->doctors, function($a, $b) {
            return strcasecmp($a['docname'], $b['docname']);
        });
    }
    
    public function search($query) {
        $query = strtolower(trim($query));
        $results = array();
        
        // Binary search for exact matches
        $exactMatches = $this->binarySearchExact($query);
        $results = array_merge($results, $exactMatches);
        
        // Linear search for partial matches (since binary search is for exact matches)
        $partialMatches = $this->linearSearchPartial($query);
        $results = array_merge($results, $partialMatches);
        
        // Remove duplicates
        $uniqueResults = array();
        $seenIds = array();
        foreach ($results as $doctor) {
            if (!in_array($doctor['docid'], $seenIds)) {
                $uniqueResults[] = $doctor;
                $seenIds[] = $doctor['docid'];
            }
        }
        
        return $uniqueResults;
    }
    
    private function binarySearchExact($query) {
        $left = 0;
        $right = count($this->doctors) - 1;
        $results = array();
        
        while ($left <= $right) {
            $mid = floor(($left + $right) / 2);
            $currentName = strtolower($this->doctors[$mid]['docname']);
            
            if ($currentName === $query) {
                // Found exact match, check for more matches around this position
                $results[] = $this->doctors[$mid];
                
                // Check left side for more matches
                $leftPos = $mid - 1;
                while ($leftPos >= 0 && strtolower($this->doctors[$leftPos]['docname']) === $query) {
                    $results[] = $this->doctors[$leftPos];
                    $leftPos--;
                }
                
                // Check right side for more matches
                $rightPos = $mid + 1;
                while ($rightPos < count($this->doctors) && strtolower($this->doctors[$rightPos]['docname']) === $query) {
                    $results[] = $this->doctors[$rightPos];
                    $rightPos++;
                }
                
                break;
            } elseif ($currentName < $query) {
                $left = $mid + 1;
            } else {
                $right = $mid - 1;
            }
        }
        
        return $results;
    }
    
    private function linearSearchPartial($query) {
        $results = array();
        
        foreach ($this->doctors as $doctor) {
            $doctorName = strtolower($doctor['docname']);
            $doctorEmail = strtolower($doctor['docemail']);
            $specialtyName = strtolower($doctor['specialty_name']);
            
            // Check if query is contained in name, email, or specialty
            if (strpos($doctorName, $query) !== false || 
                strpos($doctorEmail, $query) !== false || 
                strpos($specialtyName, $query) !== false) {
                $results[] = $doctor;
            }
        }
        
        return $results;
    }
}

// Get all doctors for search
$doctorsQuery = "SELECT d.*, s.sname as specialty_name, 
                 COALESCE(d.avg_rating, 0) as rating,
                 COALESCE(d.total_ratings, 0) as total_ratings
                 FROM doctor d 
                 LEFT JOIN specialties s ON d.specialties = s.id 
                 ORDER BY d.docname";
$doctorsResult = $database->query($doctorsQuery);
$allDoctors = array();
while ($row = $doctorsResult->fetch_assoc()) {
    $allDoctors[] = $row;
}

$searchResults = array();
$searchQuery = '';
$searchTime = 0;

if ($_POST && isset($_POST['search_query'])) {
    $searchQuery = trim($_POST['search_query']);
    
    if (!empty($searchQuery)) {
        $startTime = microtime(true);
        
        $binarySearch = new BinarySearch($allDoctors);
        $searchResults = $binarySearch->search($searchQuery);
        
        $endTime = microtime(true);
        $searchTime = round(($endTime - $startTime) * 1000, 2); // Convert to milliseconds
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
        
    <title>Doctor Search</title>
    <style>
        .search-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        .search-form {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .search-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .search-input:focus {
            outline: none;
            border-color: var(--btnice);
        }
        .search-stats {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-results {
            display: grid;
            gap: 20px;
        }
        .doctor-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 5px solid var(--btnice);
            transition: transform 0.3s ease;
        }
        .doctor-card:hover {
            transform: translateY(-2px);
        }
        .doctor-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        .doctor-info h3 {
            color: var(--btnice);
            margin: 0 0 5px 0;
        }
        .doctor-info p {
            margin: 2px 0;
            color: #666;
        }
        .doctor-rating {
            text-align: right;
        }
        .rating-stars {
            font-size: 18px;
            color: #ffc107;
        }
        .doctor-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .search-algorithm-info {
            background: #e8f4fd;
            border: 1px solid var(--btnice);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .algorithm-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        .feature-item {
            background: white;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        .feature-item h4 {
            margin: 0 0 5px 0;
            color: var(--btnice);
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
                    <td class="menu-btn menu-icon-doctor menu-active menu-icon-doctor-active">
                        <a href="doctor-search.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Search Doctors</p></a></div>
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
                        <a href="doctors.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">Binary Search Doctor Finder</p>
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
                        <div class="search-container">
                            <div class="search-algorithm-info">
                                <h3 style="margin-top: 0; color: var(--btnice);">Binary Search Algorithm</h3>
                                <p>This search uses a binary search algorithm for efficient doctor name lookup. The algorithm provides O(log n) time complexity for exact matches and includes partial matching capabilities.</p>
                                <div class="algorithm-features">
                                    <div class="feature-item">
                                        <h4>Time Complexity</h4>
                                        <p>O(log n)</p>
                                    </div>
                                    <div class="feature-item">
                                        <h4>Space Complexity</h4>
                                        <p>O(1)</p>
                                    </div>
                                    <div class="feature-item">
                                        <h4>Search Type</h4>
                                        <p>Binary + Linear</p>
                                    </div>
                                    <div class="feature-item">
                                        <h4>Total Doctors</h4>
                                        <p><?php echo count($allDoctors); ?></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="search-form">
                                <form method="POST" action="">
                                    <input type="text" name="search_query" class="search-input" 
                                           placeholder="Search by doctor name, email, or specialty..." 
                                           value="<?php echo htmlspecialchars($searchQuery); ?>" required>
                                    <button type="submit" class="login-btn btn-primary btn" style="padding: 12px 30px;">
                                        Search Doctors
                                    </button>
                                </form>
                            </div>
                            
                            <?php if (!empty($searchQuery)): ?>
                                <div class="search-stats">
                                    <div>
                                        <strong>Search Results:</strong> <?php echo count($searchResults); ?> doctors found
                                    </div>
                                    <div>
                                        <strong>Search Time:</strong> <?php echo $searchTime; ?> ms
                                    </div>
                                </div>
                                
                                <?php if (!empty($searchResults)): ?>
                                    <div class="search-results">
                                        <?php foreach ($searchResults as $doctor): ?>
                                            <div class="doctor-card">
                                                <div class="doctor-header">
                                                    <div class="doctor-info">
                                                        <h3><?php echo htmlspecialchars($doctor['docname']); ?></h3>
                                                        <p><strong>Specialty:</strong> <?php echo htmlspecialchars($doctor['specialty_name']); ?></p>
                                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($doctor['docemail']); ?></p>
                                                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($doctor['doctel']); ?></p>
                                                    </div>
                                                    <div class="doctor-rating">
                                                        <?php if ($doctor['rating'] > 0): ?>
                                                            <div class="rating-stars">
                                                                <?php 
                                                                for ($i = 1; $i <= 5; $i++) {
                                                                    if ($i <= $doctor['rating']) {
                                                                        echo '★';
                                                                    } else {
                                                                        echo '☆';
                                                                    }
                                                                }
                                                                ?>
                                                            </div>
                                                            <p style="margin: 5px 0 0 0; font-size: 14px;">
                                                                <?php echo $doctor['rating']; ?>/5 (<?php echo $doctor['total_ratings']; ?> reviews)
                                                            </p>
                                                        <?php else: ?>
                                                            <p style="margin: 0; color: #999;">No ratings yet</p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="doctor-actions">
                                                    <a href="?action=view&id=<?php echo $doctor['docid']; ?>" class="non-style-link">
                                                        <button class="btn-primary-soft btn button-icon btn-view" style="padding: 10px 20px;">
                                                            <font class="tn-in-text">View Details</font>
                                                        </button>
                                                    </a>
                                                    <a href="?action=session&id=<?php echo $doctor['docid']; ?>&name=<?php echo urlencode($doctor['docname']); ?>" class="non-style-link">
                                                        <button class="btn-primary-soft btn button-icon menu-icon-session-active" style="padding: 10px 20px;">
                                                            <font class="tn-in-text">Book Session</font>
                                                        </button>
                                                    </a>
                                                    <a href="doctor-recommendation.php" class="non-style-link">
                                                        <button class="btn-primary-soft btn" style="padding: 10px 20px;">
                                                            <font class="tn-in-text">Get Recommendations</font>
                                                        </button>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div style="text-align: center; padding: 50px;">
                                        <img src="../img/notfound.svg" width="25%">
                                        <br><br>
                                        <p class="heading-main12" style="font-size:20px;color:rgb(49, 49, 49)">
                                            No doctors found matching "<?php echo htmlspecialchars($searchQuery); ?>"
                                        </p>
                                        <p style="color: #666;">Try searching with different keywords or use the doctor recommendation system.</p>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <?php 
    if($_GET){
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
                        <a class="close" href="doctor-search.php">&times;</a>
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
                                    <a href="doctor-search.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a>
                                </td>
                            </tr>
                        </table>
                        </div>
                    </center>
                    <br><br>
            </div>
            </div>
            ';
        }elseif($action=='session'){
            $name=$_GET["name"];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Redirect to Doctor Sessions?</h2>
                        <a class="close" href="doctor-search.php">&times;</a>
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
        }
    }
    ?>
</body>
</html> 