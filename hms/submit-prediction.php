<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
include('include/DiseasePredictionAI.php');
check_login();

// Verify the request method and required fields
if($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: disease-prediction.php');
    exit;
}

// Get patient ID and information
$patientId = $_SESSION['id'];

// Retrieve and validate form data
$temperature = isset($_POST['temperature']) ? floatval($_POST['temperature']) : 0;
$bp = isset($_POST['bp']) ? htmlentities($_POST['bp']) : '';
$sugar = isset($_POST['sugar']) ? htmlentities($_POST['sugar']) : '';
$weight = isset($_POST['weight']) ? floatval($_POST['weight']) : 0;

// Validate vital signs
if($temperature < 95 || $temperature > 106) {
    $_SESSION['error_msg'] = 'Invalid temperature range (95-106°F)';
    header('Location: disease-prediction.php');
    exit;
}

if(empty($bp) || empty($sugar) || $weight <= 0) {
    $_SESSION['error_msg'] = 'Please fill all vital signs fields';
    header('Location: disease-prediction.php');
    exit;
}

// Process symptoms - convert to binary values
$symptoms = isset($_POST['symptoms']) ? $_POST['symptoms'] : array();

if(empty($symptoms)) {
    $_SESSION['error_msg'] = 'Please select at least one symptom';
    header('Location: disease-prediction.php');
    exit;
}

// Create binary values for each symptom (1 if selected, 0 if not)
$fever = in_array('fever', $symptoms) ? 1 : 0;
$cough = in_array('cough', $symptoms) ? 1 : 0;
$headache = in_array('headache', $symptoms) ? 1 : 0;
$fatigue = in_array('fatigue', $symptoms) ? 1 : 0;
$body_pain = in_array('body_pain', $symptoms) ? 1 : 0;
$vomiting = in_array('vomiting', $symptoms) ? 1 : 0;
$nausea = in_array('nausea', $symptoms) ? 1 : 0;
$dizziness = in_array('dizziness', $symptoms) ? 1 : 0;

// Get patient details
$patientQuery = mysqli_query($con, "SELECT age, gender FROM users WHERE id='$patientId'");
$patientInfo = mysqli_fetch_array($patientQuery);

if(!$patientInfo) {
    $_SESSION['error_msg'] = 'Patient information not found';
    header('Location: disease-prediction.php');
    exit;
}

$age = isset($patientInfo['age']) ? $patientInfo['age'] : 0;
$gender = htmlentities($patientInfo['gender']);

// Prepare data for prediction
$prediction_date = date('Y-m-d H:i:s');

// Insert into database (temporarily with null values, will update after prediction)
$insertQuery = "INSERT INTO disease_prediction 
    (patient_id, age, gender, temperature, bp, sugar, weight, fever, cough, headache, fatigue, body_pain, vomiting, nausea, dizziness, predicted_disease, confidence_score, recommended_specialist, prediction_date) 
    VALUES 
    ('$patientId', '$age', '$gender', '$temperature', '$bp', '$sugar', '$weight', '$fever', '$cough', '$headache', '$fatigue', '$body_pain', '$vomiting', '$nausea', '$dizziness', 'Processing...', '0', '', NOW())";

$result = mysqli_query($con, $insertQuery);

if(!$result) {
    $_SESSION['error_msg'] = 'Failed to save prediction request. Please try again.';
    header('Location: disease-prediction.php');
    exit;
}

// Get the inserted ID
$predictionId = mysqli_insert_id($con);

// Prepare data for ML model prediction
$predictionData = array(
    'age' => intval($age),
    'gender' => $gender,
    'temperature' => floatval($temperature),
    'bp' => $bp,
    'sugar' => $sugar,
    'weight' => floatval($weight),
    'fever' => $fever,
    'cough' => $cough,
    'headache' => $headache,
    'fatigue' => $fatigue,
    'body_pain' => $body_pain,
    'vomiting' => $vomiting,
    'nausea' => $nausea,
    'dizziness' => $dizziness
);

// Initialize AI helper
$ai = new DiseasePredictionAI('../ml/predict.py', 'python', false);

// Make prediction using helper class
$prediction = $ai->predict($predictionData);

if($prediction && $prediction !== false) {
    // Update database with prediction results
    $disease = htmlentities($prediction['disease']);
    $confidence = floatval($prediction['confidence']);
    $specialist = htmlentities($prediction['specialist']);

    $updateQuery = "UPDATE disease_prediction 
                    SET predicted_disease='$disease', 
                        confidence_score='$confidence', 
                        recommended_specialist='$specialist',
                        prediction_date=NOW()
                    WHERE id='$predictionId'";

    $updateResult = mysqli_query($con, $updateQuery);

    if($updateResult) {
        // Redirect to result page
        $_SESSION['prediction_id'] = $predictionId;
        header('Location: prediction-result.php?id=' . $predictionId);
        exit;
    } else {
        $_SESSION['error_msg'] = 'Failed to save prediction results';
        header('Location: disease-prediction.php');
        exit;
    }
} else {
    // ML prediction failed
    $_SESSION['error_msg'] = 'Prediction failed: ' . $ai->getLastError();
    header('Location: disease-prediction.php');
    exit;
}

?>
