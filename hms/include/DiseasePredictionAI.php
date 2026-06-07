<?php
/**
 * PHASE 6: PHP-Python Integration Helper
 * Hospital Management System - Disease Prediction Module
 * 
 * This class handles communication between PHP and Python ML model
 * 
 * Author: HMS Development Team
 * Date: 2024
 */

class DiseasePredictionAI {
    
    private $pythonScriptPath;
    private $pythonExecutable;
    private $lastError;
    private $debugMode;
    
    /**
     * Constructor
     * 
     * @param string $pythonScriptPath Path to Python prediction script
     * @param string $pythonExecutable Python executable (default: 'python')
     * @param bool $debugMode Enable debug output
     */
    public function __construct($pythonScriptPath = '../ml/predict.py', $pythonExecutable = 'python', $debugMode = false) {
        $this->pythonScriptPath = $pythonScriptPath;
        $this->pythonExecutable = $pythonExecutable;
        $this->debugMode = $debugMode;
        $this->lastError = '';
    }
    
    /**
     * Get last error message
     * 
     * @return string Error message
     */
    public function getLastError() {
        return $this->lastError;
    }
    
    /**
     * Set error message
     * 
     * @param string $error Error message
     */
    private function setError($error) {
        $this->lastError = $error;
        
        if($this->debugMode) {
            error_log("DiseasePredictionAI Error: " . $error);
        }
    }
    
    /**
     * Validate input data
     * 
     * @param array $data Input data
     * @return bool True if valid
     */
    public function validateInput($data) {
        $required_fields = array(
            'age', 'gender', 'temperature', 'bp', 'sugar', 'weight',
            'fever', 'cough', 'headache', 'fatigue', 'body_pain',
            'vomiting', 'nausea', 'dizziness'
        );
        
        // Check required fields
        foreach($required_fields as $field) {
            if(!isset($data[$field])) {
                $this->setError("Missing required field: $field");
                return false;
            }
        }
        
        // Validate numeric fields
        $numeric_fields = array('age', 'temperature', 'weight');
        foreach($numeric_fields as $field) {
            if(!is_numeric($data[$field])) {
                $this->setError("Invalid numeric value for $field");
                return false;
            }
        }
        
        // Validate binary fields
        $binary_fields = array('fever', 'cough', 'headache', 'fatigue', 'body_pain', 'vomiting', 'nausea', 'dizziness');
        foreach($binary_fields as $field) {
            if($data[$field] != 0 && $data[$field] != 1) {
                $this->setError("Invalid binary value for $field");
                return false;
            }
        }
        
        // Validate categorical fields
        $valid_genders = array('Male', 'Female');
        if(!in_array($data['gender'], $valid_genders)) {
            $this->setError("Invalid gender");
            return false;
        }
        
        $valid_bps = array('Low', 'Normal', 'Elevated', 'High', 'Very High');
        if(!in_array($data['bp'], $valid_bps)) {
            $this->setError("Invalid blood pressure");
            return false;
        }
        
        $valid_sugars = array('Low', 'Normal', 'Prediabetic', 'Diabetic', 'High');
        if(!in_array($data['sugar'], $valid_sugars)) {
            $this->setError("Invalid blood sugar");
            return false;
        }
        
        return true;
    }
    
    /**
     * Call Python prediction script
     * 
     * @param array $data Input data
     * @return array|bool Prediction result or false
     */
    public function predict($data) {
        // Validate input
        if(!$this->validateInput($data)) {
            return false;
        }
        
        // Convert to JSON
        $jsonData = json_encode($data);
        
        // Build command
        $command = $this->pythonExecutable . ' ' . escapeshellarg($this->pythonScriptPath);
        
        // Execute Python script
        $result = $this->executePythonScript($command, $jsonData);
        
        if($result === false) {
            return false;
        }
        
        // Parse JSON response
        $prediction = json_decode($result, true);
        
        if($prediction === null) {
            $this->setError("Invalid JSON response from Python script");
            return false;
        }
        
        if(!isset($prediction['success']) || !$prediction['success']) {
            $this->setError($prediction['error'] ?? 'Prediction failed');
            return false;
        }
        
        return $prediction;
    }
    
    /**
     * Execute Python script with input
     * 
     * @param string $command Command to execute
     * @param string $input Input data
     * @return string|bool Output or false
     */
    private function executePythonScript($command, $input) {
        // Prepare process descriptor
        $descriptorspec = array(
            0 => array("pipe", "r"),  // stdin
            1 => array("pipe", "w"),  // stdout
            2 => array("pipe", "w")   // stderr
        );
        
        // Open process
        $process = proc_open($command, $descriptorspec, $pipes);
        
        if(!is_resource($process)) {
            $this->setError("Failed to open Python process");
            return false;
        }
        
        // Send input
        fwrite($pipes[0], $input);
        fclose($pipes[0]);
        
        // Read output
        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        
        // Read errors
        $errors = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        
        // Close process
        $return_value = proc_close($process);
        
        if($return_value !== 0) {
            $this->setError("Python script returned error code: $return_value. Error: $errors");
            return false;
        }
        
        if(empty($output)) {
            $this->setError("No output from Python script. Errors: $errors");
            return false;
        }
        
        return $output;
    }
    
    /**
     * Get specialist for disease
     * 
     * @param string $disease Disease name
     * @return string Specialist name
     */
    public static function getSpecialist($disease) {
        $specialistMap = array(
            'Flu' => 'General Physician',
            'Common Cold' => 'General Physician',
            'Viral Fever' => 'General Physician',
            'Hypertension' => 'Cardiologist',
            'Diabetes' => 'Endocrinologist',
            'Migraine' => 'Neurologist',
            'Gastritis' => 'Gastroenterologist',
            'Dengue' => 'Infectious Disease Specialist',
            'Typhoid' => 'Infectious Disease Specialist'
        );
        
        return isset($specialistMap[$disease]) ? $specialistMap[$disease] : 'General Physician';
    }
    
    /**
     * Check if Python and required packages are available
     * 
     * @return bool True if available
     */
    public function checkPythonEnvironment() {
        $command = $this->pythonExecutable . ' -c "import sklearn; import pandas; import numpy; print(\'OK\')"';
        
        $output = shell_exec($command);
        
        if($output === null || strpos($output, 'OK') === false) {
            $this->setError("Python environment check failed. Required packages: sklearn, pandas, numpy");
            return false;
        }
        
        return true;
    }
    
    /**
     * Check if model files exist
     * 
     * @return bool True if files exist
     */
    public function checkModelFiles() {
        $modelPath = dirname($this->pythonScriptPath) . '/model/disease_model.pkl';
        $encodersPath = dirname($this->pythonScriptPath) . '/model/encoders.pkl';
        
        if(!file_exists($modelPath)) {
            $this->setError("Model file not found: $modelPath");
            return false;
        }
        
        if(!file_exists($encodersPath)) {
            $this->setError("Encoders file not found: $encodersPath");
            return false;
        }
        
        return true;
    }
}

?>
