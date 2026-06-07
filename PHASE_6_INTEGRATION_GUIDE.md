# PHASE 6: PHP-Python Integration Guide

## Overview
This guide explains how the PHP application communicates with the Python Machine Learning model for disease predictions.

## Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    PHP Application                          │
├─────────────────────────────────────────────────────────────┤
│  disease-prediction.php → submit-prediction.php             │
│         (UI)                    (Submission)                 │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ↓ (JSON via stdin/stdout)
            ┌────────────────────┐
            │  predict.py        │
            │  (Python Script)   │
            └────┬───────────────┘
                 ↓
        ┌────────────────────────┐
        │ disease_model.pkl      │
        │ encoders.pkl           │
        └────────────────────────┘
```

## Integration Steps

### 1. Database Setup

Execute the SQL schema in `database_schema.sql`:

```sql
-- Create disease_prediction table
CREATE TABLE disease_prediction (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    patient_id INT(11) NOT NULL,
    age INT(3),
    gender VARCHAR(10),
    temperature FLOAT,
    bp VARCHAR(50),
    sugar VARCHAR(50),
    weight FLOAT,
    fever INT(1) DEFAULT 0,
    cough INT(1) DEFAULT 0,
    headache INT(1) DEFAULT 0,
    fatigue INT(1) DEFAULT 0,
    body_pain INT(1) DEFAULT 0,
    vomiting INT(1) DEFAULT 0,
    nausea INT(1) DEFAULT 0,
    dizziness INT(1) DEFAULT 0,
    predicted_disease VARCHAR(100),
    confidence_score FLOAT,
    recommended_specialist VARCHAR(100),
    prediction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id),
    INDEX idx_patient_id (patient_id),
    INDEX idx_prediction_date (prediction_date)
);
```

### 2. Python Environment Setup

**Windows (XAMPP):**

```bash
# Install Python (if not installed)
# Download from python.org or use Windows Store

# Install required packages
pip install scikit-learn pandas numpy

# Verify installation
python -m pip list
```

**Linux/macOS:**

```bash
# Using apt (Ubuntu/Debian)
sudo apt-get install python3 python3-pip

# Using brew (macOS)
brew install python3

# Install packages
pip3 install scikit-learn pandas numpy
```

### 3. Generate Training Dataset

Run the dataset generation script:

```bash
cd hospital/dataset

# Windows
python generate_dataset.py

# Linux/macOS
python3 generate_dataset.py
```

Output: `disease_dataset.csv` (1500 records)

### 4. Train Machine Learning Model

Run the training script:

```bash
cd hospital/ml

# Windows
python train_model.py

# Linux/macOS
python3 train_model.py
```

This generates:
- `model/disease_model.pkl` - Trained model
- `model/encoders.pkl` - Label encoders
- `model/training_report.txt` - Training report

### 5. PHP Integration Implementation

#### Using the DiseasePredictionAI Helper Class

```php
<?php
// Include the helper class
include('include/DiseasePredictionAI.php');

// Initialize
$ai = new DiseasePredictionAI(
    '../ml/predict.py',  // Path to Python script
    'python',            // Python executable
    true                 // Debug mode
);

// Check environment
if(!$ai->checkPythonEnvironment()) {
    die("Python environment error: " . $ai->getLastError());
}

// Check model files
if(!$ai->checkModelFiles()) {
    die("Model files missing: " . $ai->getLastError());
}

// Prepare prediction data
$data = array(
    'age' => 28,
    'gender' => 'Male',
    'temperature' => 101.5,
    'bp' => 'Normal',
    'sugar' => 'Normal',
    'weight' => 70,
    'fever' => 1,
    'cough' => 1,
    'headache' => 1,
    'fatigue' => 1,
    'body_pain' => 1,
    'vomiting' => 0,
    'nausea' => 0,
    'dizziness' => 0
);

// Make prediction
$result = $ai->predict($data);

if($result) {
    echo "Predicted Disease: " . $result['disease'] . "\n";
    echo "Confidence: " . $result['confidence'] . "%\n";
    echo "Specialist: " . $result['specialist'] . "\n";
} else {
    echo "Prediction failed: " . $ai->getLastError() . "\n";
}
?>
```

#### Alternative: Direct Process Execution

```php
<?php
// Prepare data
$predictionData = array(
    'age' => 28,
    'gender' => 'Male',
    'temperature' => 101.5,
    'bp' => 'Normal',
    'sugar' => 'Normal',
    'weight' => 70,
    'fever' => 1,
    'cough' => 1,
    'headache' => 1,
    'fatigue' => 1,
    'body_pain' => 1,
    'vomiting' => 0,
    'nausea' => 0,
    'dizziness' => 0
);

$jsonData = json_encode($predictionData);

// Prepare descriptors
$descriptorspec = array(
    0 => array("pipe", "r"),   // stdin
    1 => array("pipe", "w"),   // stdout
    2 => array("pipe", "w")    // stderr
);

// Execute Python script
$process = proc_open('python ../ml/predict.py', $descriptorspec, $pipes);

if(is_resource($process)) {
    // Write input
    fwrite($pipes[0], $jsonData);
    fclose($pipes[0]);
    
    // Read output
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    
    // Read errors
    $errors = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    
    // Close process
    proc_close($process);
    
    // Parse response
    $prediction = json_decode($output, true);
    
    if($prediction['success']) {
        // Use results
        echo "Disease: " . $prediction['disease'];
        echo "Confidence: " . $prediction['confidence'];
    } else {
        echo "Error: " . $prediction['error'];
    }
}
?>
```

## Input Data Format

The PHP sends JSON to Python via stdin:

```json
{
  "age": 28,
  "gender": "Male",
  "temperature": 101.5,
  "bp": "Normal",
  "sugar": "Normal",
  "weight": 70,
  "fever": 1,
  "cough": 1,
  "headache": 1,
  "fatigue": 1,
  "body_pain": 1,
  "vomiting": 0,
  "nausea": 0,
  "dizziness": 0
}
```

### Valid Values:

**Gender:** Male, Female

**Blood Pressure (bp):** Low, Normal, Elevated, High, Very High

**Blood Sugar (sugar):** Low, Normal, Prediabetic, Diabetic, High

**Symptoms (fever, cough, etc.):** 0 (not present) or 1 (present)

**Temperature (Fahrenheit):** 95-106

**Age:** 1-100

**Weight (kg):** 30-300

## Output Data Format

Python returns JSON via stdout:

```json
{
  "success": true,
  "disease": "Flu",
  "confidence": 87.5,
  "specialist": "General Physician",
  "error": null
}
```

Or on error:

```json
{
  "success": false,
  "disease": null,
  "confidence": 0,
  "specialist": null,
  "error": "Invalid input data"
}
```

## File Structure

```
hospital/
├── ml/
│   ├── predict.py              # Prediction script
│   ├── train_model.py          # Training script
│   └── model/
│       ├── disease_model.pkl   # Trained model
│       ├── encoders.pkl        # Label encoders
│       └── training_report.txt # Training report
├── dataset/
│   ├── generate_dataset.py     # Dataset generator
│   └── disease_dataset.csv     # Training data
├── hms/
│   ├── include/
│   │   └── DiseasePredictionAI.php  # Helper class
│   ├── disease-prediction.php   # Form page
│   ├── submit-prediction.php    # Submission handler
│   ├── prediction-result.php    # Result display
│   └── prediction-history.php   # History view
└── database_schema.sql         # Database schema
```

## Troubleshooting

### Issue: "Python not found"
**Solution:** 
- Ensure Python is installed and in system PATH
- On Windows, use full path: `C:\Python39\python.exe`
- Verify with: `python --version`

### Issue: "Module not found" (sklearn, pandas, numpy)
**Solution:**
```bash
pip install scikit-learn pandas numpy
```

### Issue: "Model file not found"
**Solution:**
- Run `train_model.py` to generate model files
- Check that `model/` directory exists
- Verify file permissions

### Issue: "Empty output from Python"
**Solution:**
- Check Python syntax errors
- Enable debug mode in DiseasePredictionAI
- Run Python script directly: `python ml/predict.py < test.json`

### Issue: "Permission denied" (Linux/macOS)
**Solution:**
```bash
chmod +x ml/predict.py
chmod +x dataset/generate_dataset.py
chmod +x ml/train_model.py
```

## Testing Integration

Create a test file `test_integration.php`:

```php
<?php
include('hms/include/DiseasePredictionAI.php');

$ai = new DiseasePredictionAI('../ml/predict.py', 'python', true);

echo "=== PHP-Python Integration Test ===\n\n";

// Test 1: Python Environment
echo "1. Checking Python environment...\n";
if($ai->checkPythonEnvironment()) {
    echo "   ✓ Python environment OK\n\n";
} else {
    echo "   ✗ Error: " . $ai->getLastError() . "\n\n";
    exit;
}

// Test 2: Model Files
echo "2. Checking model files...\n";
if($ai->checkModelFiles()) {
    echo "   ✓ Model files OK\n\n";
} else {
    echo "   ✗ Error: " . $ai->getLastError() . "\n\n";
    exit;
}

// Test 3: Sample Prediction
echo "3. Making sample prediction...\n";
$testData = array(
    'age' => 28,
    'gender' => 'Male',
    'temperature' => 101.5,
    'bp' => 'Normal',
    'sugar' => 'Normal',
    'weight' => 70,
    'fever' => 1,
    'cough' => 1,
    'headache' => 1,
    'fatigue' => 1,
    'body_pain' => 1,
    'vomiting' => 0,
    'nausea' => 0,
    'dizziness' => 0
);

$result = $ai->predict($testData);

if($result) {
    echo "   ✓ Prediction successful:\n";
    echo "     - Disease: " . $result['disease'] . "\n";
    echo "     - Confidence: " . $result['confidence'] . "%\n";
    echo "     - Specialist: " . $result['specialist'] . "\n\n";
} else {
    echo "   ✗ Error: " . $ai->getLastError() . "\n\n";
}

echo "=== All tests completed ===\n";
?>
```

Run test:
```bash
php test_integration.php
```

## Performance Considerations

1. **Model Loading Time:** ~500ms on first prediction
2. **Prediction Time:** ~100-200ms per prediction
3. **Memory Usage:** ~50-100MB for model and encoders

## Security Notes

1. Validate all input before prediction
2. Use escapeshellarg() for command arguments
3. Sanitize output before displaying
4. Restrict file permissions on model files
5. Use error_log() instead of echo for errors

## Next Steps

- Proceed to PHASE 7: Doctor Recommendation System
- Proceed to PHASE 8: Project Documentation
