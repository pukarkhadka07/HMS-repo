<?php
session_start();
//error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

// Get patient information
$patientId = $_SESSION['id'];
$query = mysqli_query($con, "SELECT * FROM users WHERE id='$patientId'");
$patientData = mysqli_fetch_array($query);

// Age calculation if date of birth exists
$age = '';
if(isset($patientData['dob']) && !empty($patientData['dob'])) {
    $birthDate = new DateTime($patientData['dob']);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;
}

// Get latest vital signs from medical history
$vitalsQuery = mysqli_query($con, "SELECT * FROM tblmedicalhistory WHERE PatientID='$patientId' ORDER BY CreationDate DESC LIMIT 1");
$vitalsData = mysqli_fetch_array($vitalsQuery);
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Disease Prediction | HMS</title>
		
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
									<h1 class="mainTitle">Disease Prediction</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Health</span>
									</li>
									<li class="active">
										<span>Disease Prediction</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: DISEASE PREDICTION FORM -->
						<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-md-12">
									<div class="panel panel-white no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">AI Disease Prediction Form</h5>
										</div>
										<div class="panel-body">
											<form method="POST" action="submit-prediction.php" class="form-horizontal" id="predictionForm">
												
												<!-- Personal Information Section -->
												<div class="form-group">
													<label class="col-md-3 col-xs-12 control-label">Patient Name</label>
													<div class="col-md-6 col-xs-12">
														<input class="form-control" type="text" value="<?php echo htmlentities($patientData['fullName']); ?>" disabled>
													</div>
												</div>

												<div class="form-group">
													<label class="col-md-3 col-xs-12 control-label">Age</label>
													<div class="col-md-6 col-xs-12">
														<input class="form-control" type="text" id="age" name="age" value="<?php echo $age; ?>" disabled>
													</div>
												</div>

												<div class="form-group">
													<label class="col-md-3 col-xs-12 control-label">Gender</label>
													<div class="col-md-6 col-xs-12">
														<input class="form-control" type="text" value="<?php echo htmlentities($patientData['gender']); ?>" disabled>
													</div>
												</div>

												<!-- Vital Signs Section -->
												<div class="panel panel-info">
													<div class="panel-heading">
														<h5 class="panel-title">Vital Signs</h5>
													</div>
													<div class="panel-body">
														<div class="form-group">
															<label class="col-md-3 col-xs-12 control-label">Temperature (°F) <span class="required">*</span></label>
															<div class="col-md-6 col-xs-12">
																<input class="form-control" type="number" id="temperature" name="temperature" 
																	value="<?php echo isset($vitalsData['BP']) ? '' : ''; ?>" 
																	step="0.1" min="95" max="106" required placeholder="Enter temperature in Fahrenheit">
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 col-xs-12 control-label">Blood Pressure <span class="required">*</span></label>
															<div class="col-md-6 col-xs-12">
																<select class="form-control" id="bp" name="bp" required>
																	<option value="">-- Select Blood Pressure --</option>
																	<option value="Low">Low (Less than 90/60)</option>
																	<option value="Normal">Normal (90/60 - 120/80)</option>
																	<option value="Elevated">Elevated (120/80 - 130/89)</option>
																	<option value="High">High (Stage 1: 130/89 - 139/99)</option>
																	<option value="Very High">Very High (Stage 2: 140+/90+)</option>
																</select>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 col-xs-12 control-label">Blood Sugar (mg/dL) <span class="required">*</span></label>
															<div class="col-md-6 col-xs-12">
																<select class="form-control" id="sugar" name="sugar" required>
																	<option value="">-- Select Blood Sugar Level --</option>
																	<option value="Normal">Normal (70-100 fasting, <140 random)</option>
																	<option value="Prediabetic">Prediabetic (100-125 fasting, 140-199 random)</option>
																	<option value="Diabetic">Diabetic (>125 fasting, >200 random)</option>
																	<option value="High">High (>180)</option>
																	<option value="Low">Low (<70)</option>
																</select>
															</div>
														</div>

														<div class="form-group">
															<label class="col-md-3 col-xs-12 control-label">Weight (kg) <span class="required">*</span></label>
															<div class="col-md-6 col-xs-12">
																<input class="form-control" type="number" id="weight" name="weight" 
																	step="0.1" min="30" max="300" required placeholder="Enter weight in kilograms">
															</div>
														</div>
													</div>
												</div>

												<!-- Symptoms Section -->
												<div class="panel panel-warning">
													<div class="panel-heading">
														<h5 class="panel-title">Select Your Symptoms (Check all that apply)</h5>
													</div>
													<div class="panel-body">
														<div class="row">
															<div class="col-md-6">
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="fever"> Fever
																	</label>
																</div>
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="cough"> Cough
																	</label>
																</div>
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="headache"> Headache
																	</label>
																</div>
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="fatigue"> Fatigue
																	</label>
																</div>
															</div>
															<div class="col-md-6">
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="body_pain"> Body Pain
																	</label>
																</div>
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="vomiting"> Vomiting
																	</label>
																</div>
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="nausea"> Nausea
																	</label>
																</div>
																<div class="checkbox">
																	<label>
																		<input type="checkbox" name="symptoms" value="dizziness"> Dizziness
																	</label>
																</div>
															</div>
														</div>
													</div>
												</div>

												<!-- Form Actions -->
												<div class="form-group">
													<div class="col-md-9 col-xs-12 col-md-offset-3">
														<button type="submit" class="btn btn-primary">Get Prediction</button>
														<button type="reset" class="btn btn-default">Clear Form</button>
														<a href="prediction-history.php" class="btn btn-info">View History</a>
													</div>
												</div>

											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- end: DISEASE PREDICTION FORM -->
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
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="assets/js/main.js"></script>

		<script>
			$(function() {
				// Form validation
				$('#predictionForm').on('submit', function(e) {
					var symptoms = $('input[name="symptoms"]:checked').length;
					if(symptoms === 0) {
						e.preventDefault();
						alert('Please select at least one symptom');
						return false;
					}
				});
			});
		</script>

		<?php include('include/footer.php');?>
	</body>
</html>
