-- ========================================
-- PHASE 2: DATABASE SCHEMA
-- Disease Prediction Module
-- Hospital Management System
-- ========================================

-- Drop existing table if needed (for fresh install)
-- DROP TABLE IF EXISTS disease_prediction;

-- ========================================
-- Main Disease Prediction Table
-- ========================================
CREATE TABLE IF NOT EXISTS disease_prediction (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    patient_id INT(11) NOT NULL,
    age INT(3),
    gender VARCHAR(10),
    temperature FLOAT,
    bp VARCHAR(50),
    sugar VARCHAR(50),
    weight FLOAT,
    
    -- Symptom flags (binary 0 or 1)
    fever INT(1) DEFAULT 0,
    cough INT(1) DEFAULT 0,
    headache INT(1) DEFAULT 0,
    fatigue INT(1) DEFAULT 0,
    body_pain INT(1) DEFAULT 0,
    vomiting INT(1) DEFAULT 0,
    nausea INT(1) DEFAULT 0,
    dizziness INT(1) DEFAULT 0,
    
    -- Prediction results
    predicted_disease VARCHAR(100),
    confidence_score FLOAT,
    recommended_specialist VARCHAR(100),
    
    -- Timestamps
    prediction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    CONSTRAINT fk_patient_id FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    
    -- Indexes for query optimization
    INDEX idx_patient_id (patient_id),
    INDEX idx_prediction_date (prediction_date),
    INDEX idx_predicted_disease (predicted_disease),
    INDEX idx_confidence_score (confidence_score),
    UNIQUE KEY unique_prediction (patient_id, prediction_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Additional Indexes for Performance
-- ========================================
-- Index for admin filtering by date range
CREATE INDEX idx_prediction_date_range ON disease_prediction(prediction_date DESC);

-- Index for filtering by specialist recommendation
CREATE INDEX idx_recommended_specialist ON disease_prediction(recommended_specialist);

-- Composite index for common filter combinations
CREATE INDEX idx_patient_disease_date ON disease_prediction(patient_id, predicted_disease, prediction_date DESC);

-- ========================================
-- Sample Data Insert Statements
-- ========================================

-- Note: Replace patient IDs (1, 2, 3, etc.) with actual patient IDs from your users table
-- These are sample inserts to demonstrate the table structure

INSERT INTO disease_prediction 
(patient_id, age, gender, temperature, bp, sugar, weight, fever, cough, headache, fatigue, body_pain, vomiting, nausea, dizziness, predicted_disease, confidence_score, recommended_specialist, prediction_date) 
VALUES 
(1, 28, 'Male', 101.5, 'Normal', 'Normal', 70, 1, 1, 1, 1, 1, 0, 0, 0, 'Flu', 87.5, 'General Physician', NOW());

INSERT INTO disease_prediction 
(patient_id, age, gender, temperature, bp, sugar, weight, fever, cough, headache, fatigue, body_pain, vomiting, nausea, dizziness, predicted_disease, confidence_score, recommended_specialist, prediction_date) 
VALUES 
(2, 35, 'Female', 102.0, 'Elevated', 'Prediabetic', 65, 1, 1, 0, 1, 0, 0, 0, 0, 'Viral Fever', 82.3, 'General Physician', NOW());

INSERT INTO disease_prediction 
(patient_id, age, gender, temperature, bp, sugar, weight, fever, cough, headache, fatigue, body_pain, vomiting, nausea, dizziness, predicted_disease, confidence_score, recommended_specialist, prediction_date) 
VALUES 
(3, 45, 'Male', 98.6, 'High', 'Diabetic', 85, 0, 0, 0, 0, 0, 0, 0, 0, 'Hypertension', 91.2, 'Cardiologist', NOW());

INSERT INTO disease_prediction 
(patient_id, age, gender, temperature, bp, sugar, weight, fever, cough, headache, fatigue, body_pain, vomiting, nausea, dizziness, predicted_disease, confidence_score, recommended_specialist, prediction_date) 
VALUES 
(1, 28, 'Male', 99.2, 'Normal', 'High', 70, 0, 0, 1, 1, 0, 0, 0, 0, 'Migraine', 78.9, 'Neurologist', NOW());

INSERT INTO disease_prediction 
(patient_id, age, gender, temperature, bp, sugar, weight, fever, cough, headache, fatigue, body_pain, vomiting, nausea, dizziness, predicted_disease, confidence_score, recommended_specialist, prediction_date) 
VALUES 
(4, 52, 'Female', 98.8, 'Normal', 'Prediabetic', 68, 0, 0, 0, 0, 0, 1, 1, 0, 'Gastritis', 85.6, 'Gastroenterologist', NOW());

INSERT INTO disease_prediction 
(patient_id, age, gender, temperature, bp, sugar, weight, fever, cough, headache, fatigue, body_pain, vomiting, nausea, dizziness, predicted_disease, confidence_score, recommended_specialist, prediction_date) 
VALUES 
(5, 30, 'Male', 103.5, 'Normal', 'Normal', 72, 1, 0, 1, 1, 1, 0, 0, 1, 'Dengue', 88.4, 'Infectious Disease Specialist', NOW());

-- ========================================
-- Database Verification Queries
-- ========================================

-- Verify table creation
-- SELECT * FROM disease_prediction;

-- Check table structure
-- DESCRIBE disease_prediction;

-- Check indexes
-- SHOW INDEX FROM disease_prediction;

-- Sample aggregate queries for dashboard
-- Total predictions: SELECT COUNT(*) FROM disease_prediction;
-- Unique patients: SELECT COUNT(DISTINCT patient_id) FROM disease_prediction;
-- Average confidence: SELECT AVG(confidence_score) FROM disease_prediction;
-- Disease distribution: SELECT predicted_disease, COUNT(*) as count FROM disease_prediction GROUP BY predicted_disease;

-- ========================================
-- Database Notes
-- ========================================
-- 1. Foreign key references users table (id column)
-- 2. Symptom fields are binary (0=not present, 1=present)
-- 3. Confidence score is stored as percentage (0-100)
-- 4. Timestamps auto-update for tracking changes
-- 5. Indexes optimize common filtering operations
-- 6. Charset set to utf8mb4 for international character support
-- 7. InnoDB engine for transaction support and foreign keys
