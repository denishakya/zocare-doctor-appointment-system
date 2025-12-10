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

// Handle actions for View Details, Book Session, and Rate Doctor
// (Popup overlays will be handled in the HTML section)

$userrow = $database->query("select * from patient where pemail='$useremail'");
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["pid"];
$username=$userfetch["pname"];

/**
 * Mathematical Algorithm-Based Doctor Recommendation System
 * Uses advanced mathematical algorithms with minimal SQL queries
 */

class MathematicalRecommender {
    private $database;
    private $patient_id;
    private $doctors_data = [];
    private $symptoms_data = [];
    private $ratings_data = [];
    
    public function __construct($database, $patient_id) {
        $this->database = $database;
        $this->patient_id = $patient_id;
        $this->loadData();
    }
    
    private function loadData() {
        // Single query to load all doctors with their data
        $query = "SELECT d.*, s.sname as specialty_name, COALESCE(d.avg_rating, 0) as rating, 
                  COALESCE(d.total_ratings, 0) as total_ratings, d.availability_status,
                  GROUP_CONCAT(dsm.symptom_id) as symptom_ids
                  FROM doctor d 
                  LEFT JOIN specialties s ON d.specialties = s.id
                  LEFT JOIN doctor_symptom_mapping dsm ON d.docid = dsm.docid
                  GROUP BY d.docid";
        
        $result = $this->database->query($query);
        while ($row = $result->fetch_assoc()) {
            $this->doctors_data[$row['docid']] = $row;
        }
        
        // Load symptoms
        $symptoms_result = $this->database->query("SELECT * FROM symptoms ORDER BY symptom_id");
        while ($row = $symptoms_result->fetch_assoc()) {
            $this->symptoms_data[$row['symptom_id']] = $row;
        }
        
        // Load ratings
        $ratings_result = $this->database->query("SELECT * FROM doctor_rating");
        while ($row = $ratings_result->fetch_assoc()) {
            $this->ratings_data[] = $row;
        }
    }
    
    /**
     * Vector Space Model with Cosine Similarity
     * cos(θ) = (A·B) / (||A|| × ||B||)
     */
    public function vectorSpaceRecommendation($selected_symptoms) {
        $patient_vector = $this->createSymptomVector($selected_symptoms);
        $recommendations = [];
        
        foreach ($this->doctors_data as $doctor_id => $doctor) {
            $doctor_vector = $this->createDoctorSymptomVector($doctor['symptom_ids']);
            $cosine_similarity = $this->cosineSimilarity($patient_vector, $doctor_vector);
            
            $recommendations[$doctor_id] = [
                'doctor' => $doctor,
                'vector_score' => $cosine_similarity,
                'algorithm' => 'vector_space'
            ];
        }
        
        return $this->sortByScore($recommendations, 'vector_score');
    }
    
    /**
     * Create symptom vector from selected symptoms
     */
    private function createSymptomVector($selected_symptoms) {
        $vector = array_fill(1, count($this->symptoms_data), 0);
        foreach ($selected_symptoms as $symptom_id) {
            $vector[$symptom_id] = 1;
        }
        return $vector;
    }
    
    /**
     * Create doctor symptom vector from symptom IDs string
     */
    private function createDoctorSymptomVector($symptom_ids) {
        $vector = array_fill(1, count($this->symptoms_data), 0);
        if ($symptom_ids) {
            $symptom_array = explode(',', $symptom_ids);
            foreach ($symptom_array as $symptom_id) {
                $vector[$symptom_id] = 1;
            }
        }
        return $vector;
    }
    
    /**
     * Calculate cosine similarity between two vectors
     */
    private function cosineSimilarity($vector_a, $vector_b) {
        $dot_product = 0;
        $magnitude_a = 0;
        $magnitude_b = 0;
        
        foreach ($vector_a as $key => $value_a) {
            $value_b = $vector_b[$key] ?? 0;
            $dot_product += $value_a * $value_b;
            $magnitude_a += $value_a * $value_a;
            $magnitude_b += $value_b * $value_b;
        }
        
        $magnitude_a = sqrt($magnitude_a);
        $magnitude_b = sqrt($magnitude_b);
        
        return ($magnitude_a * $magnitude_b) > 0 ? $dot_product / ($magnitude_a * $magnitude_b) : 0;
    }
    
    /**
     * Weighted Euclidean Distance Algorithm
     * d = √(Σwᵢ(xᵢ-yᵢ)²)
     */
    public function weightedEuclideanRecommendation($selected_symptoms) {
        $patient_vector = $this->createSymptomVector($selected_symptoms);
        $recommendations = [];
        
        $weights = [
            'symptom_match' => 0.4,
            'rating' => 0.3,
            'availability' => 0.2,
            'popularity' => 0.1
        ];
        
        foreach ($this->doctors_data as $doctor_id => $doctor) {
            $doctor_vector = $this->createDoctorSymptomVector($doctor['symptom_ids']);
            $symptom_distance = $this->euclideanDistance($patient_vector, $doctor_vector);
            $rating_score = $this->sigmoidNormalize($doctor['rating']);
            $availability_score = $this->getAvailabilityScore($doctor['availability_status']);
            $popularity_score = $this->calculatePopularityScore($doctor_id);
            
            // Weighted combination
            $weighted_score = 
                $weights['symptom_match'] * (1 - $symptom_distance) +
                $weights['rating'] * $rating_score +
                $weights['availability'] * $availability_score +
                $weights['popularity'] * $popularity_score;
            
            $recommendations[$doctor_id] = [
                'doctor' => $doctor,
                'weighted_score' => $weighted_score,
                'components' => [
                    'symptom_match' => 1 - $symptom_distance,
                    'rating' => $rating_score,
                    'availability' => $availability_score,
                    'popularity' => $popularity_score
                ],
                'algorithm' => 'weighted_euclidean'
            ];
        }
        
        return $this->sortByScore($recommendations, 'weighted_score');
    }
    
    /**
     * Calculate Euclidean distance
     */
    private function euclideanDistance($vector_a, $vector_b) {
        $sum_squares = 0;
        foreach ($vector_a as $key => $value_a) {
            $value_b = $vector_b[$key] ?? 0;
            $sum_squares += pow($value_a - $value_b, 2);
        }
        return sqrt($sum_squares);
    }
    
    /**
     * Sigmoid function for rating normalization
     * σ(x) = 1 / (1 + e^(-x))
     */
    private function sigmoidNormalize($rating) {
        return 1 / (1 + exp(-($rating - 2.5)));
    }
    
    /**
     * Get availability score
     */
    private function getAvailabilityScore($status) {
        $scores = ['available' => 1, 'busy' => 0.5, 'offline' => 0];
        return $scores[$status] ?? 0;
    }
    
    /**
     * Calculate popularity score
     */
    private function calculatePopularityScore($doctor_id) {
        $total_ratings = $this->doctors_data[$doctor_id]['total_ratings'];
        $max_ratings = max(array_column($this->doctors_data, 'total_ratings'));
        return $max_ratings > 0 ? $total_ratings / $max_ratings : 0;
    }
    
    /**
     * Matrix-based Collaborative Filtering
     */
    public function matrixCollaborativeRecommendation($selected_symptoms) {
        $patient_similarity = $this->calculatePatientSimilarity();
        $recommendations = [];
        
        foreach ($this->doctors_data as $doctor_id => $doctor) {
            $collaborative_score = $this->calculateCollaborativeScore($doctor_id, $patient_similarity);
            $recommendations[$doctor_id] = [
                'doctor' => $doctor,
                'collaborative_score' => $collaborative_score,
                'algorithm' => 'matrix_collaborative'
            ];
        }
        
        return $this->sortByScore($recommendations, 'collaborative_score');
    }
    
    /**
     * Calculate patient similarity using ratings
     */
    private function calculatePatientSimilarity() {
        $patient_ratings = [];
        foreach ($this->ratings_data as $rating) {
            $patient_ratings[$rating['patient_id']][$rating['docid']] = $rating['rating'];
        }
        
        $similarity = 0;
        foreach ($patient_ratings as $other_patient => $ratings) {
            if ($other_patient != $this->patient_id) {
                $similarity += $this->pearsonCorrelation($patient_ratings[$this->patient_id] ?? [], $ratings);
            }
        }
        
        return $similarity;
    }
    
    /**
     * Calculate Pearson correlation
     */
    private function pearsonCorrelation($ratings_a, $ratings_b) {
        $common_doctors = array_intersect(array_keys($ratings_a), array_keys($ratings_b));
        
        if (count($common_doctors) < 2) return 0;
        
        $sum_xy = 0;
        $sum_x = 0;
        $sum_y = 0;
        $sum_x2 = 0;
        $sum_y2 = 0;
        $n = count($common_doctors);
        
        foreach ($common_doctors as $doctor_id) {
            $x = $ratings_a[$doctor_id];
            $y = $ratings_b[$doctor_id];
            
            $sum_xy += $x * $y;
            $sum_x += $x;
            $sum_y += $y;
            $sum_x2 += $x * $x;
            $sum_y2 += $y * $y;
        }
        
        $numerator = $n * $sum_xy - $sum_x * $sum_y;
        $denominator = sqrt(($n * $sum_x2 - $sum_x * $sum_x) * ($n * $sum_y2 - $sum_y * $sum_y));
        
        return $denominator > 0 ? $numerator / $denominator : 0;
    }
    
    /**
     * Calculate collaborative score
     */
    private function calculateCollaborativeScore($doctor_id, $patient_similarity) {
        $score = 0;
        $total_weight = 0;
        
        foreach ($this->ratings_data as $rating) {
            if ($rating['docid'] == $doctor_id && $rating['patient_id'] != $this->patient_id) {
                $score += $patient_similarity * $rating['rating'];
                $total_weight += $patient_similarity;
            }
        }
        
        return $total_weight > 0 ? $score / $total_weight : 0;
    }
    
    /**
     * Sort recommendations by score
     */
    private function sortByScore($recommendations, $score_key) {
        uasort($recommendations, function($a, $b) use ($score_key) {
            return $b[$score_key] <=> $a[$score_key];
        });
        return $recommendations;
    }
    
    /**
     * Get comprehensive recommendations using mathematical ensemble
     */
    public function getMathematicalRecommendations($selected_symptoms, $search_term = '') {
        $vector_results = $this->vectorSpaceRecommendation($selected_symptoms);
        $weighted_results = $this->weightedEuclideanRecommendation($selected_symptoms);
        $collaborative_results = $this->matrixCollaborativeRecommendation($selected_symptoms);
        
        $ensemble_scores = [];
        
        foreach ($this->doctors_data as $doctor_id => $doctor) {
            // Check if doctor has at least one matching symptom
            $matched_symptoms = $this->getMatchedSymptoms($doctor_id, $selected_symptoms);
            
            // Only include doctors that have at least one matching symptom
            if (empty($matched_symptoms)) {
                continue;
            }
            
            $vector_score = $vector_results[$doctor_id]['vector_score'] ?? 0;
            $weighted_score = $weighted_results[$doctor_id]['weighted_score'] ?? 0;
            $collaborative_score = $collaborative_results[$doctor_id]['collaborative_score'] ?? 0;
            
            // Ensemble formula: weighted average
            $ensemble_score = 0.4 * $vector_score + 0.4 * $weighted_score + 0.2 * $collaborative_score;
            
            // Apply search filter
            if (!empty($search_term)) {
                $name_similarity = $this->stringSimilarity($doctor['docname'], $search_term);
                $specialty_similarity = $this->stringSimilarity($doctor['specialty_name'], $search_term);
                $search_score = max($name_similarity, $specialty_similarity);
                $ensemble_score *= $search_score;
            }
            
            if ($ensemble_score > 0) {
                $ensemble_scores[$doctor_id] = [
                    'doctor' => $doctor,
                    'ensemble_score' => $ensemble_score,
                    'algorithm_scores' => [
                        'vector_space' => $vector_score,
                        'weighted_euclidean' => $weighted_score,
                        'collaborative' => $collaborative_score
                    ],
                    'matched_symptoms' => $matched_symptoms
                ];
            }
        }
        
        return $this->sortByScore($ensemble_scores, 'ensemble_score');
    }
    
    /**
     * Calculate string similarity
     */
    private function stringSimilarity($str1, $str2) {
        $str1 = strtolower($str1);
        $str2 = strtolower($str2);
        
        $len1 = strlen($str1);
        $len2 = strlen($str2);
        
        if ($len1 == 0 || $len2 == 0) return 0;
        
        $levenshtein = $this->levenshteinDistance($str1, $str2);
        $max_len = max($len1, $len2);
        
        return 1 - ($levenshtein / $max_len);
    }
    
    /**
     * Calculate Levenshtein distance
     */
    private function levenshteinDistance($str1, $str2) {
        $len1 = strlen($str1);
        $len2 = strlen($str2);
        
        $matrix = [];
        for ($i = 0; $i <= $len1; $i++) {
            $matrix[$i][0] = $i;
        }
        for ($j = 0; $j <= $len2; $j++) {
            $matrix[0][$j] = $j;
        }
        
        for ($i = 1; $i <= $len1; $i++) {
            for ($j = 1; $j <= $len2; $j++) {
                $cost = $str1[$i-1] == $str2[$j-1] ? 0 : 1;
                $matrix[$i][$j] = min(
                    $matrix[$i-1][$j] + 1,
                    $matrix[$i][$j-1] + 1,
                    $matrix[$i-1][$j-1] + $cost
                );
            }
        }
        
        return $matrix[$len1][$len2];
    }
    
    /**
     * Get matched symptoms
     */
    private function getMatchedSymptoms($doctor_id, $selected_symptoms) {
        $doctor_symptoms = explode(',', $this->doctors_data[$doctor_id]['symptom_ids']);
        return array_intersect($selected_symptoms, $doctor_symptoms);
    }
}

// Initialize recommender
$recommender = new MathematicalRecommender($database, $userid);

// Get symptoms
$symptoms_result = $database->query("SELECT * FROM symptoms ORDER BY category, symptom_name");
$symptoms = [];
while ($row = $symptoms_result->fetch_assoc()) {
    $symptoms[] = $row;
}

$selected_symptoms = [];
$search_term = '';
$recommendations = [];
$algorithm_stats = [];

if ($_POST) {
    $selected_symptoms = $_POST['symptoms'] ?? [];
    $search_term = $_POST['search'] ?? '';
    
    $start_time = microtime(true);
    $recommendations = $recommender->getMathematicalRecommendations($selected_symptoms, $search_term);
    $end_time = microtime(true);
    
    $algorithm_stats = [
        'processing_time' => round(($end_time - $start_time) * 1000, 2),
        'total_doctors' => count($recommendations),
        'algorithms_used' => ['Vector Space Model', 'Weighted Euclidean Distance', 'Matrix Collaborative Filtering'],
        'mathematical_operations' => ['Cosine Similarity', 'Pearson Correlation', 'Sigmoid Normalization', 'Ensemble Scoring']
    ];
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
    <title>Mathematical Doctor Recommendation</title>
    <style>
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
        .recommendation-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin: 15px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 5px solid var(--btnice);
        }
        .score-badge {
            background: var(--btnice);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        .algorithm-scores {
            display: flex;
            gap: 10px;
            margin: 10px 0;
            flex-wrap: wrap;
        }
        .algorithm-score {
            background: #e8f4fd;
            color: var(--btnice);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .popup {
            background: white;
            border-radius: 10px;
            padding: 20px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
        }
        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
            color: #666;
        }
        .close:hover {
            color: #000;
        }
        .stats-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .stat-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 8px;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: var(--btnice);
        }
        .stat-label {
            font-size: 14px;
            color: #666;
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
                    <td class="menu-btn menu-icon-home">
                        <a href="index.php" class="non-style-link-menu"><div><p class="menu-text">Home</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctors.php" class="non-style-link-menu"><div><p class="menu-text">All Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-session menu-active menu-icon-session-active">
                        <a href="doctor-recommendation.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Doctor Recommendations</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Scheduled Sessions</p></a></div>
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
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; " >
                <tr >
                    <td width="13%">
                        <a href="doctor-recommendation.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">Mathematical Algorithm Doctor Recommendation</p>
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
                        <div style="background: white; border-radius: 10px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <h3 style="margin-top: 0; color: var(--btnice);">Mathematical Algorithm-Based Recommendation System</h3>
                            <p style="color: #666; margin-bottom: 20px;">
                                This system uses advanced mathematical algorithms including Vector Space Model, Cosine Similarity, 
                                Weighted Euclidean Distance, and Matrix-based Collaborative Filtering for precise doctor recommendations.
                            </p>
                            
                            <form method="POST" action="">
                                <h4 style="color: var(--btnice);">Step 1: Select Your Symptoms</h4>
                                <p style="color: #666; margin-bottom: 15px;">Select symptoms for vector-based matching.</p>
                                
                                <div class="symptom-grid">
                                    <?php foreach ($symptoms as $symptom): ?>
                                    <div class="symptom-card">
                                        <label style="display: flex; align-items: center; cursor: pointer;">
                                            <input type="checkbox" name="symptoms[]" value="<?php echo $symptom['symptom_id']; ?>" 
                                                   <?php echo in_array($symptom['symptom_id'], $selected_symptoms) ? 'checked' : ''; ?>>
                                            <div>
                                                <strong><?php echo $symptom['symptom_name']; ?></strong>
                                                <br><small style="color: #666;"><?php echo $symptom['category']; ?></small>
                                            </div>
                                        </label>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <h4 style="margin-top: 30px; color: var(--btnice);">Step 2: Search (Optional)</h4>
                                <input type="text" name="search" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; margin-bottom: 15px; font-size: 16px;" 
                                       placeholder="Search by doctor name or specialty..." 
                                       value="<?php echo htmlspecialchars($search_term); ?>">
                                
                                <div style="text-align: center; margin-top: 20px;">
                                    <input type="submit" value="Get Mathematical Recommendations" class="login-btn btn-primary btn" style="padding: 12px 30px;">
                                </div>
                            </form>
                        </div>
                    </td>
                </tr>
                
                <?php if (!empty($algorithm_stats)): ?>
                <tr>
                    <td colspan="4">
                        <div class="stats-container">
                            <h3 style="margin-top: 0; color: var(--btnice);">Mathematical Algorithm Performance</h3>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-value"><?php echo $algorithm_stats['processing_time']; ?>ms</div>
                                    <div class="stat-label">Processing Time</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value"><?php echo $algorithm_stats['total_doctors']; ?></div>
                                    <div class="stat-label">Doctors Found</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value"><?php echo count($algorithm_stats['algorithms_used']); ?></div>
                                    <div class="stat-label">Algorithms Used</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value"><?php echo count($selected_symptoms); ?></div>
                                    <div class="stat-label">Symptoms Selected</div>
                                </div>
                            </div>
                            <div style="margin-top: 15px;">
                                <strong>Mathematical Operations:</strong>
                                <?php echo implode(', ', $algorithm_stats['mathematical_operations']); ?>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
                
                <?php if (!empty($recommendations)): ?>
                <tr>
                    <td colspan="4">
                        <h3 style="color: var(--btnice); margin-bottom: 20px;">
                            Mathematical Recommendations (<?php echo count($recommendations); ?> doctors found)
                        </h3>
                        
                        <?php foreach ($recommendations as $index => $recommendation): ?>
                        <div class="recommendation-card">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <div>
                                    <h3 style="color: var(--btnice); margin: 0 0 5px 0;"><?php echo htmlspecialchars($recommendation['doctor']['docname']); ?></h3>
                                    <p style="margin: 2px 0; color: #666;"><strong>Specialty:</strong> <?php echo htmlspecialchars($recommendation['doctor']['specialty_name']); ?></p>
                                    <p style="margin: 2px 0; color: #666;"><strong>Email:</strong> <?php echo htmlspecialchars($recommendation['doctor']['docemail']); ?></p>
                                    <p style="margin: 2px 0; color: #666;"><strong>Phone:</strong> <?php echo htmlspecialchars($recommendation['doctor']['doctel']); ?></p>
                                    <?php if ($recommendation['doctor']['rating'] > 0): ?>
                                    <p style="margin: 2px 0; color: #666;"><strong>Rating:</strong> 
                                        <?php 
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $recommendation['doctor']['rating']) {
                                                echo '★';
                                            } else {
                                                echo '☆';
                                            }
                                        }
                                        echo ' (' . $recommendation['doctor']['rating'] . '/5 - ' . $recommendation['doctor']['total_ratings'] . ' reviews)';
                                        ?>
                                    </p>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="score-badge">
                                    <?php echo round($recommendation['ensemble_score'] * 100, 1); ?>% Match
                                </div>
                            </div>
                            
                            <div class="algorithm-scores">
                                <?php foreach ($recommendation['algorithm_scores'] as $algorithm => $score): ?>
                                <div class="algorithm-score">
                                    <?php echo ucfirst(str_replace('_', ' ', $algorithm)); ?>: <?php echo round($score * 100, 1); ?>%
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if (!empty($recommendation['matched_symptoms'])): ?>
                            <div style="margin: 10px 0;">
                                <strong>Matched Symptoms:</strong>
                                <?php 
                                $matched_symptom_names = [];
                                foreach ($recommendation['matched_symptoms'] as $symptom_id) {
                                    foreach ($symptoms as $symptom) {
                                        if ($symptom['symptom_id'] == $symptom_id) {
                                            $matched_symptom_names[] = $symptom['symptom_name'];
                                            break;
                                        }
                                    }
                                }
                                echo implode(', ', $matched_symptom_names);
                                ?>
                            </div>
                            <?php endif; ?>
                            
                            <div style="display: flex; gap: 10px; margin-top: 15px;">
                                <a href="?action=view&id=<?php echo $recommendation['doctor']['docid']; ?>" class="non-style-link">
                                    <button class="btn-primary-soft btn" style="padding: 10px 20px;">
                                        <font class="tn-in-text">View Details</font>
                                    </button>
                                </a>
                                <a href="?action=session&id=<?php echo $recommendation['doctor']['docid']; ?>&name=<?php echo urlencode($recommendation['doctor']['docname']); ?>" class="non-style-link">
                                    <button class="btn-primary-soft btn" style="padding: 10px 20px;">
                                        <font class="tn-in-text">Book Session</font>
                                    </button>
                                </a>
                                <a href="?action=rate&id=<?php echo $recommendation['doctor']['docid']; ?>&name=<?php echo urlencode($recommendation['doctor']['docname']); ?>" class="non-style-link">
                                    <button class="btn-primary-soft btn" style="padding: 10px 20px;">
                                        <font class="tn-in-text">Rate Doctor</font>
                                    </button>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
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
                        <a class="close" href="advanced-doctor-recommendation.php">&times;</a>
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
                                <td class="label-td" colspan="2">
                                    <label for="phone" class="form-label">Phone: </label>
                                </td>
                            </tr>
                            <tr>
                            <td class="label-td" colspan="2">
                            '.$tele.'<br><br>
                            </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="advanced-doctor-recommendation.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a>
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
                        <a class="close" href="advanced-doctor-recommendation.php">&times;</a>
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
                        <a class="close" href="advanced-doctor-recommendation.php">&times;</a>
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
