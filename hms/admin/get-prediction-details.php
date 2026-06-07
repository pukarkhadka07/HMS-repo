<?php
session_start();
//error_reporting(0);
include('../include/config.php');
include('../include/checklogin.php');
check_login();

// Check if user is admin
if($_SESSION['utype'] != 'a') {
    echo 'Unauthorized access';
    exit;
}

$predictionId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($predictionId <= 0) {
    echo 'Invalid prediction ID';
    exit;
}

// Get prediction details
$query = mysqli_query($con, "SELECT dp.*, u.fullName FROM disease_prediction dp 
                            JOIN users u ON dp.patient_id = u.id 
                            WHERE dp.id='$predictionId'");

if(!$query || mysqli_num_rows($query) == 0) {
    echo 'Prediction not found';
    exit;
}

$prediction = mysqli_fetch_array($query);

// Format symptoms
$symptoms_array = array();
if($prediction['fever'] == 1) $symptoms_array[] = 'Fever';
if($prediction['cough'] == 1) $symptoms_array[] = 'Cough';
if($prediction['headache'] == 1) $symptoms_array[] = 'Headache';
if($prediction['fatigue'] == 1) $symptoms_array[] = 'Fatigue';
if($prediction['body_pain'] == 1) $symptoms_array[] = 'Body Pain';
if($prediction['vomiting'] == 1) $symptoms_array[] = 'Vomiting';
if($prediction['nausea'] == 1) $symptoms_array[] = 'Nausea';
if($prediction['dizziness'] == 1) $symptoms_array[] = 'Dizziness';
$symptoms_text = implode(', ', $symptoms_array);
?>

<div class="row">
    <div class="col-md-12">
        <table class="table table-striped">
            <tbody>
                <tr>
                    <td><strong>Patient Name:</strong></td>
                    <td><?php echo htmlentities($prediction['fullName']); ?></td>
                </tr>
                <tr>
                    <td><strong>Age:</strong></td>
                    <td><?php echo $prediction['age']; ?> years</td>
                </tr>
                <tr>
                    <td><strong>Gender:</strong></td>
                    <td><?php echo htmlentities($prediction['gender']); ?></td>
                </tr>
                <tr>
                    <td><strong>Prediction Date:</strong></td>
                    <td><?php echo date('d-M-Y H:i:s', strtotime($prediction['prediction_date'])); ?></td>
                </tr>
            </tbody>
        </table>

        <h6><strong>Vital Signs:</strong></h6>
        <table class="table table-striped">
            <tbody>
                <tr>
                    <td><strong>Temperature:</strong></td>
                    <td><?php echo $prediction['temperature']; ?>°F</td>
                </tr>
                <tr>
                    <td><strong>Blood Pressure:</strong></td>
                    <td><?php echo htmlentities($prediction['bp']); ?></td>
                </tr>
                <tr>
                    <td><strong>Blood Sugar:</strong></td>
                    <td><?php echo htmlentities($prediction['sugar']); ?></td>
                </tr>
                <tr>
                    <td><strong>Weight:</strong></td>
                    <td><?php echo $prediction['weight']; ?> kg</td>
                </tr>
            </tbody>
        </table>

        <h6><strong>Reported Symptoms:</strong></h6>
        <p><?php echo htmlentities($symptoms_text); ?></p>

        <h6><strong>Prediction Results:</strong></h6>
        <table class="table table-striped">
            <tbody>
                <tr>
                    <td><strong>Predicted Disease:</strong></td>
                    <td><span class="label label-success"><?php echo htmlentities($prediction['predicted_disease']); ?></span></td>
                </tr>
                <tr>
                    <td><strong>Confidence Score:</strong></td>
                    <td><?php echo number_format($prediction['confidence_score'], 2); ?>%</td>
                </tr>
                <tr>
                    <td><strong>Recommended Specialist:</strong></td>
                    <td><span class="label label-primary"><?php echo htmlentities($prediction['recommended_specialist']); ?></span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
