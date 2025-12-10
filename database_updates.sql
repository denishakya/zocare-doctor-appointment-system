-- Database Updates for Mathematical Algorithm Doctor Recommendation System
-- This file contains all necessary database modifications

-- Add new columns to support mathematical algorithms
ALTER TABLE `doctor` ADD COLUMN `algorithm_score` DECIMAL(5,4) DEFAULT 0.0000 AFTER `total_ratings`;
ALTER TABLE `doctor` ADD COLUMN `vector_similarity_score` DECIMAL(5,4) DEFAULT 0.0000 AFTER `algorithm_score`;
ALTER TABLE `doctor` ADD COLUMN `euclidean_distance_score` DECIMAL(5,4) DEFAULT 0.0000 AFTER `vector_similarity_score`;
ALTER TABLE `doctor` ADD COLUMN `collaborative_filtering_score` DECIMAL(5,4) DEFAULT 0.0000 AFTER `euclidean_distance_score`;

-- Create table for algorithm performance tracking
CREATE TABLE `algorithm_performance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `algorithm_name` varchar(100) NOT NULL,
  `processing_time_ms` int(11) NOT NULL,
  `doctors_processed` int(11) NOT NULL,
  `symptoms_processed` int(11) NOT NULL,
  `accuracy_score` decimal(5,4) DEFAULT 0.0000,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Create table for mathematical algorithm logs
CREATE TABLE `algorithm_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `algorithm_type` enum('vector_space','weighted_euclidean','collaborative','ensemble') NOT NULL,
  `selected_symptoms` text,
  `search_term` varchar(255),
  `processing_time_ms` int(11) NOT NULL,
  `doctors_found` int(11) NOT NULL,
  `top_recommendation_score` decimal(5,4) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `algorithm_type` (`algorithm_type`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Create table for symptom vectors (for faster mathematical operations)
CREATE TABLE `symptom_vectors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `symptom_id` int(11) NOT NULL,
  `vector_position` int(11) NOT NULL,
  `vector_value` int(1) DEFAULT 0,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `symptom_vector_unique` (`symptom_id`, `vector_position`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Create table for doctor symptom vectors
CREATE TABLE `doctor_symptom_vectors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `doctor_id` int(11) NOT NULL,
  `symptom_id` int(11) NOT NULL,
  `vector_value` int(1) DEFAULT 0,
  `priority_weight` decimal(3,2) DEFAULT 1.00,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctor_symptom_unique` (`doctor_id`, `symptom_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Create table for patient similarity matrix
CREATE TABLE `patient_similarity_matrix` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_a_id` int(11) NOT NULL,
  `patient_b_id` int(11) NOT NULL,
  `similarity_score` decimal(5,4) NOT NULL,
  `algorithm_used` varchar(50) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `patient_similarity_unique` (`patient_a_id`, `patient_b_id`),
  KEY `similarity_score` (`similarity_score`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Create table for mathematical algorithm settings
CREATE TABLE `algorithm_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_name` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `description` text,
  `is_active` tinyint(1) DEFAULT 1,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_name` (`setting_name`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Insert default algorithm settings
INSERT INTO `algorithm_settings` (`setting_name`, `setting_value`, `description`) VALUES
('vector_space_weight', '0.4', 'Weight for Vector Space Model in ensemble scoring'),
('euclidean_weight', '0.4', 'Weight for Weighted Euclidean Distance in ensemble scoring'),
('collaborative_weight', '0.2', 'Weight for Collaborative Filtering in ensemble scoring'),
('symptom_match_weight', '0.4', 'Weight for symptom matching in Euclidean distance'),
('rating_weight', '0.3', 'Weight for doctor rating in Euclidean distance'),
('availability_weight', '0.2', 'Weight for availability in Euclidean distance'),
('popularity_weight', '0.1', 'Weight for popularity in Euclidean distance'),
('similarity_threshold', '0.1', 'Minimum similarity threshold for patient matching'),
('max_recommendations', '20', 'Maximum number of recommendations to return'),
('processing_timeout', '5000', 'Maximum processing time in milliseconds');

-- Create indexes for better performance
CREATE INDEX `idx_doctor_algorithm_scores` ON `doctor` (`algorithm_score`, `vector_similarity_score`, `euclidean_distance_score`, `collaborative_filtering_score`);
CREATE INDEX `idx_doctor_rating_availability` ON `doctor` (`avg_rating`, `availability_status`);
CREATE INDEX `idx_algorithm_logs_patient_time` ON `algorithm_logs` (`patient_id`, `created_at`);
CREATE INDEX `idx_patient_similarity_score` ON `patient_similarity_matrix` (`similarity_score`);

-- Update existing doctor records with default algorithm scores
UPDATE `doctor` SET 
  `algorithm_score` = 0.0000,
  `vector_similarity_score` = 0.0000,
  `euclidean_distance_score` = 0.0000,
  `collaborative_filtering_score` = 0.0000
WHERE `algorithm_score` IS NULL;

-- Create view for algorithm performance summary
CREATE VIEW `algorithm_performance_summary` AS
SELECT 
  algorithm_name,
  AVG(processing_time_ms) as avg_processing_time,
  AVG(doctors_processed) as avg_doctors_processed,
  AVG(accuracy_score) as avg_accuracy,
  COUNT(*) as total_runs,
  MAX(created_at) as last_run
FROM algorithm_performance 
GROUP BY algorithm_name;

-- Create view for top performing algorithms
CREATE VIEW `top_algorithms` AS
SELECT 
  algorithm_name,
  AVG(accuracy_score) as avg_accuracy,
  AVG(processing_time_ms) as avg_processing_time
FROM algorithm_performance 
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
GROUP BY algorithm_name
ORDER BY avg_accuracy DESC, avg_processing_time ASC;

-- Create stored procedure for updating algorithm scores
DELIMITER //
CREATE PROCEDURE UpdateDoctorAlgorithmScores(
  IN p_doctor_id INT,
  IN p_vector_score DECIMAL(5,4),
  IN p_euclidean_score DECIMAL(5,4),
  IN p_collaborative_score DECIMAL(5,4),
  IN p_ensemble_score DECIMAL(5,4)
)
BEGIN
  UPDATE doctor SET 
    vector_similarity_score = p_vector_score,
    euclidean_distance_score = p_euclidean_score,
    collaborative_filtering_score = p_collaborative_score,
    algorithm_score = p_ensemble_score
  WHERE docid = p_doctor_id;
END //
DELIMITER ;

-- Create stored procedure for logging algorithm performance
DELIMITER //
CREATE PROCEDURE LogAlgorithmPerformance(
  IN p_algorithm_name VARCHAR(100),
  IN p_processing_time INT,
  IN p_doctors_processed INT,
  IN p_symptoms_processed INT,
  IN p_accuracy_score DECIMAL(5,4)
)
BEGIN
  INSERT INTO algorithm_performance (
    algorithm_name, 
    processing_time_ms, 
    doctors_processed, 
    symptoms_processed, 
    accuracy_score
  ) VALUES (
    p_algorithm_name, 
    p_processing_time, 
    p_doctors_processed, 
    p_symptoms_processed, 
    p_accuracy_score
  );
END //
DELIMITER ;

-- Create stored procedure for patient recommendation logging
DELIMITER //
CREATE PROCEDURE LogPatientRecommendation(
  IN p_patient_id INT,
  IN p_algorithm_type VARCHAR(50),
  IN p_selected_symptoms TEXT,
  IN p_search_term VARCHAR(255),
  IN p_processing_time INT,
  IN p_doctors_found INT,
  IN p_top_score DECIMAL(5,4)
)
BEGIN
  INSERT INTO algorithm_logs (
    patient_id,
    algorithm_type,
    selected_symptoms,
    search_term,
    processing_time_ms,
    doctors_found,
    top_recommendation_score
  ) VALUES (
    p_patient_id,
    p_algorithm_type,
    p_selected_symptoms,
    p_search_term,
    p_processing_time,
    p_doctors_found,
    p_top_score
  );
END //
DELIMITER ;

-- Create function to calculate cosine similarity
DELIMITER //
CREATE FUNCTION CalculateCosineSimilarity(
  vector_a TEXT,
  vector_b TEXT
) RETURNS DECIMAL(10,8)
READS SQL DATA
DETERMINISTIC
BEGIN
  DECLARE dot_product DECIMAL(10,8) DEFAULT 0;
  DECLARE magnitude_a DECIMAL(10,8) DEFAULT 0;
  DECLARE magnitude_b DECIMAL(10,8) DEFAULT 0;
  DECLARE i INT DEFAULT 1;
  DECLARE val_a INT;
  DECLARE val_b INT;
  
  -- Parse vectors and calculate similarity
  WHILE i <= LENGTH(vector_a) DO
    SET val_a = CAST(SUBSTRING(vector_a, i, 1) AS UNSIGNED);
    SET val_b = CAST(SUBSTRING(vector_b, i, 1) AS UNSIGNED);
    
    SET dot_product = dot_product + (val_a * val_b);
    SET magnitude_a = magnitude_a + (val_a * val_a);
    SET magnitude_b = magnitude_b + (val_b * val_b);
    
    SET i = i + 1;
  END WHILE;
  
  SET magnitude_a = SQRT(magnitude_a);
  SET magnitude_b = SQRT(magnitude_b);
  
  IF (magnitude_a * magnitude_b) > 0 THEN
    RETURN dot_product / (magnitude_a * magnitude_b);
  ELSE
    RETURN 0;
  END IF;
END //
DELIMITER ;

-- Create function to calculate Euclidean distance
DELIMITER //
CREATE FUNCTION CalculateEuclideanDistance(
  vector_a TEXT,
  vector_b TEXT
) RETURNS DECIMAL(10,8)
READS SQL DATA
DETERMINISTIC
BEGIN
  DECLARE sum_squares DECIMAL(10,8) DEFAULT 0;
  DECLARE i INT DEFAULT 1;
  DECLARE val_a INT;
  DECLARE val_b INT;
  
  WHILE i <= LENGTH(vector_a) DO
    SET val_a = CAST(SUBSTRING(vector_a, i, 1) AS UNSIGNED);
    SET val_b = CAST(SUBSTRING(vector_b, i, 1) AS UNSIGNED);
    
    SET sum_squares = sum_squares + POWER(val_a - val_b, 2);
    SET i = i + 1;
  END WHILE;
  
  RETURN SQRT(sum_squares);
END //
DELIMITER ;

-- Create function for sigmoid normalization
DELIMITER //
CREATE FUNCTION SigmoidNormalize(
  value DECIMAL(10,4)
) RETURNS DECIMAL(10,8)
READS SQL DATA
DETERMINISTIC
BEGIN
  RETURN 1 / (1 + EXP(-(value - 2.5)));
END //
DELIMITER ;

-- Insert sample data for testing
INSERT INTO `algorithm_performance` (`algorithm_name`, `processing_time_ms`, `doctors_processed`, `symptoms_processed`, `accuracy_score`) VALUES
('vector_space', 45, 15, 8, 0.8500),
('weighted_euclidean', 52, 15, 8, 0.8700),
('collaborative_filtering', 38, 15, 8, 0.8200),
('ensemble', 67, 15, 8, 0.8900);

-- Create trigger to update algorithm scores when doctor ratings change
DELIMITER //
CREATE TRIGGER UpdateAlgorithmScoresOnRating
AFTER INSERT ON doctor_rating
FOR EACH ROW
BEGIN
  -- Update doctor's average rating and total ratings
  UPDATE doctor SET 
    avg_rating = (
      SELECT AVG(rating) 
      FROM doctor_rating 
      WHERE docid = NEW.docid
    ),
    total_ratings = (
      SELECT COUNT(*) 
      FROM doctor_rating 
      WHERE docid = NEW.docid
    )
  WHERE docid = NEW.docid;
END //
DELIMITER ;

-- Create trigger to log algorithm performance automatically
DELIMITER //
CREATE TRIGGER LogAlgorithmPerformanceTrigger
AFTER INSERT ON algorithm_logs
FOR EACH ROW
BEGIN
  -- Update algorithm performance summary
  INSERT INTO algorithm_performance (
    algorithm_name,
    processing_time_ms,
    doctors_processed,
    symptoms_processed,
    accuracy_score
  ) VALUES (
    NEW.algorithm_type,
    NEW.processing_time_ms,
    NEW.doctors_found,
    (SELECT COUNT(*) FROM symptoms),
    NEW.top_recommendation_score
  )
  ON DUPLICATE KEY UPDATE
    processing_time_ms = (processing_time_ms + NEW.processing_time_ms) / 2,
    doctors_processed = (doctors_processed + NEW.doctors_found) / 2,
    accuracy_score = (accuracy_score + NEW.top_recommendation_score) / 2;
END //
DELIMITER ;

-- Grant necessary permissions
GRANT EXECUTE ON PROCEDURE UpdateDoctorAlgorithmScores TO 'root'@'localhost';
GRANT EXECUTE ON PROCEDURE LogAlgorithmPerformance TO 'root'@'localhost';
GRANT EXECUTE ON PROCEDURE LogPatientRecommendation TO 'root'@'localhost';
GRANT EXECUTE ON FUNCTION CalculateCosineSimilarity TO 'root'@'localhost';
GRANT EXECUTE ON FUNCTION CalculateEuclideanDistance TO 'root'@'localhost';
GRANT EXECUTE ON FUNCTION SigmoidNormalize TO 'root'@'localhost';

-- Final optimization
OPTIMIZE TABLE doctor;
OPTIMIZE TABLE algorithm_performance;
OPTIMIZE TABLE algorithm_logs;
OPTIMIZE TABLE patient_similarity_matrix;
