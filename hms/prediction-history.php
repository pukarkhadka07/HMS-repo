<?php
session_start();
//error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

$patientId = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Prediction History | HMS</title>
		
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
		<link href="vendor/DataTables/datatables.min.css" rel="stylesheet" type="text/css" />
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
									<h1 class="mainTitle">Prediction History</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Health</span>
									</li>
									<li class="active">
										<span>Prediction History</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: PREDICTION HISTORY TABLE -->
						<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-md-12">
									<div class="panel panel-white no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">Your Prediction History</h5>
											<div class="tools">
												<a href="disease-prediction.php" class="btn btn-primary btn-sm">New Prediction</a>
											</div>
										</div>
										<div class="panel-body">
											<table class="table table-striped table-bordered table-hover table-full-width" id="predictionTable">
												<thead>
													<tr>
														<th>Date</th>
														<th>Predicted Disease</th>
														<th>Confidence Score</th>
														<th>Specialist Recommendation</th>
														<th>Symptoms</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													<?php 
													// Fetch all predictions for this patient
													$predictionsQuery = mysqli_query($con, "SELECT * FROM disease_prediction WHERE patient_id='$patientId' ORDER BY prediction_date DESC");
													
													if($predictionsQuery && mysqli_num_rows($predictionsQuery) > 0) {
														while($row = mysqli_fetch_array($predictionsQuery)) {
															// Format symptoms
															$symptoms_array = array();
															if($row['fever'] == 1) $symptoms_array[] = 'Fever';
															if($row['cough'] == 1) $symptoms_array[] = 'Cough';
															if($row['headache'] == 1) $symptoms_array[] = 'Headache';
															if($row['fatigue'] == 1) $symptoms_array[] = 'Fatigue';
															if($row['body_pain'] == 1) $symptoms_array[] = 'Body Pain';
															if($row['vomiting'] == 1) $symptoms_array[] = 'Vomiting';
															if($row['nausea'] == 1) $symptoms_array[] = 'Nausea';
															if($row['dizziness'] == 1) $symptoms_array[] = 'Dizziness';
															$symptoms_text = implode(', ', $symptoms_array);
															
															// Determine confidence color
															if($row['confidence_score'] >= 80) {
																$confidenceClass = 'label-success';
															} elseif($row['confidence_score'] >= 60) {
																$confidenceClass = 'label-info';
															} else {
																$confidenceClass = 'label-warning';
															}
													?>
													<tr>
														<td><?php echo date('d-M-Y H:i', strtotime($row['prediction_date'])); ?></td>
														<td><strong><?php echo htmlentities($row['predicted_disease']); ?></strong></td>
														<td>
															<span class="label <?php echo $confidenceClass; ?>">
																<?php echo number_format($row['confidence_score'], 2); ?>%
															</span>
														</td>
														<td><?php echo htmlentities($row['recommended_specialist']); ?></td>
														<td>
															<small><?php echo htmlentities($symptoms_text); ?></small>
														</td>
														<td>
															<a href="prediction-result.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-xs">View Details</a>
														</td>
													</tr>
													<?php 
														}
													} else {
													?>
													<tr>
														<td colspan="6" class="text-center">
															<p>No predictions found. <a href="disease-prediction.php">Create your first prediction</a></p>
														</td>
													</tr>
													<?php 
													}
													?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- end: PREDICTION HISTORY TABLE -->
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
		<script src="vendor/DataTables/datatables.min.js" type="text/javascript"></script>

		<script>
			$(function() {
				// Initialize DataTables
				$('#predictionTable').DataTable({
					"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
					"pageLength": 10,
					"order": [[0, "desc"]],
					"columnDefs": [
						{
							"targets": [5], // Action column
							"orderable": false,
							"searchable": false
						}
					]
				});
			});
		</script>

		<?php include('include/footer.php');?>
	</body>
</html>
