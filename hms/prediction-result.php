<?php
session_start();
//error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$patientId = $_SESSION['id'];
$predictionId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get prediction data
if($predictionId > 0) {
    $query = mysqli_query($con, "SELECT dp.*, u.fullName FROM disease_prediction dp 
                                 JOIN users u ON dp.patient_id = u.id 
                                 WHERE dp.id='$predictionId' AND dp.patient_id='$patientId'");
} else {
    // If no ID provided, get latest prediction
    $query = mysqli_query($con, "SELECT dp.*, u.fullName FROM disease_prediction dp 
                                 JOIN users u ON dp.patient_id = u.id 
                                 WHERE dp.patient_id='$patientId' 
                                 ORDER BY dp.prediction_date DESC LIMIT 1");
}

if(!$query || mysqli_num_rows($query) == 0) {
    $_SESSION['error_msg'] = 'Prediction not found';
    header('Location: disease-prediction.php');
    exit;
}

$prediction = mysqli_fetch_array($query);

// Format symptoms display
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

// Determine alert color based on confidence
if($prediction['confidence_score'] >= 80) {
    $alertClass = 'alert-success';
    $confidenceText = 'High';
} elseif($prediction['confidence_score'] >= 60) {
    $alertClass = 'alert-info';
    $confidenceText = 'Medium';
} else {
    $alertClass = 'alert-warning';
    $confidenceText = 'Low';
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Prediction Result | HMS</title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
		<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/styles.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />

	</head>
	<body>
		<div id="app">		
<?php include('include/sidebar.php');?>
			<div class="app-content">
				
						<?php include('include/header.php');?>
						
				<!-- end: TOP NAVBAR -->
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">Prediction Result</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Health</span>
									</li>
									<li class="active">
										<span>Prediction Result</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: RESULT DISPLAY -->
						<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-md-8 col-md-offset-2">

									<!-- Result Alert -->
									<div class="alert <?php echo $alertClass; ?> alert-with-icon" data-notify="container">
										<span data-notify="icon" class="fa fa-check"></span>
										<span data-notify="message">
											<strong>Prediction Complete!</strong><br>
											Predicted Disease: <strong><?php echo htmlentities($prediction['predicted_disease']); ?></strong>
										</span>
									</div>

									<!-- Main Result Card -->
									<div class="panel panel-white no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">Prediction Analysis Report</h5>
										</div>
										<div class="panel-body">
											<table class="table table-striped">
												<tbody>
													<tr>
														<td><strong>Patient Name:</strong></td>
														<td><?php echo htmlentities($prediction['fullName']); ?></td>
													</tr>
													<tr>
														<td><strong>Age:</strong></td>
														<td><?php echo htmlentities($prediction['age']); ?> years</td>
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
										</div>
									</div>

									<!-- Vital Signs Card -->
									<div class="panel panel-info no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">Vital Signs Recorded</h5>
										</div>
										<div class="panel-body">
											<table class="table table-striped">
												<tbody>
													<tr>
														<td><strong>Temperature:</strong></td>
														<td><?php echo htmlentities($prediction['temperature']); ?>°F</td>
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
														<td><?php echo htmlentities($prediction['weight']); ?> kg</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<!-- Symptoms Card -->
									<div class="panel panel-warning no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">Reported Symptoms</h5>
										</div>
										<div class="panel-body">
											<p><?php echo htmlentities($symptoms_text); ?></p>
										</div>
									</div>

									<!-- Prediction Results Card -->
									<div class="panel panel-success no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">AI Prediction Results</h5>
										</div>
										<div class="panel-body">
											<table class="table table-striped">
												<tbody>
													<tr>
														<td><strong>Predicted Disease:</strong></td>
														<td>
															<span class="label label-success" style="font-size: 14px; padding: 8px 12px;">
																<?php echo htmlentities($prediction['predicted_disease']); ?>
															</span>
														</td>
													</tr>
													<tr>
														<td><strong>Confidence Score:</strong></td>
														<td>
															<?php echo number_format($prediction['confidence_score'], 2); ?>%
															<div class="progress" style="margin-top: 10px;">
																<div class="progress-bar progress-bar-<?php echo ($prediction['confidence_score'] >= 80) ? 'success' : (($prediction['confidence_score'] >= 60) ? 'info' : 'warning'); ?>" 
																	role="progressbar" 
																	style="width: <?php echo $prediction['confidence_score']; ?>%">
																	<?php echo number_format($prediction['confidence_score'], 1); ?>%
																</div>
															</div>
														</td>
													</tr>
													<tr>
														<td><strong>Recommended Specialist:</strong></td>
														<td>
															<span class="label label-primary" style="font-size: 14px; padding: 8px 12px;">
																<?php echo htmlentities($prediction['recommended_specialist']); ?>
															</span>
														</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<!-- Medical Disclaimer -->
									<div class="alert alert-warning alert-with-icon" data-notify="container">
										<span data-notify="icon" class="fa fa-exclamation-triangle"></span>
										<span data-notify="message">
											<strong>Disclaimer:</strong> This AI prediction is for informational purposes only and should not be considered as professional medical advice. 
											Please consult with a qualified healthcare professional for proper diagnosis and treatment. 
											Seek immediate medical attention if you experience severe symptoms.
										</span>
									</div>

									<!-- Action Buttons -->
									<div class="row" style="margin-top: 20px;">
										<div class="col-md-12">
											<a href="book-appointment.php" class="btn btn-primary btn-lg">Book Appointment with <?php echo htmlentities($prediction['recommended_specialist']); ?></a>
											<a href="prediction-history.php" class="btn btn-info btn-lg">View History</a>
											<a href="disease-prediction.php" class="btn btn-default btn-lg">New Prediction</a>
										</div>
									</div>

								</div>
							</div>
						</div>
						<!-- end: RESULT DISPLAY -->
					</div>
				</div>
				<!-- end: MAIN CONTENT -->
			</div>
			<!-- end: PAGE CONTENT-->
		</div>
		<!-- end: MAIN WRAPPER -->

		<!-- start: JAVASCRIPT PLACED AT THE END OF THE DOCUMENT SO THE PAGES LOAD FASTER -->
		<script src="vendor/jquery/jquery-1.11.1.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/bootstrap-hover-dropdown/bootstrap-hover-dropdown.min.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>

		<?php include('include/footer.php');?>
	</body>
</html>
