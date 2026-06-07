<?php
session_start();
//error_reporting(0);
include('../include/config.php');
include('../include/checklogin.php');
check_login();
// Check if user is admin
if($_SESSION['utype'] != 'a') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Manage Predictions | HMS Admin</title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="../vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="../vendor/themify-icons/themify-icons.min.css">
		<link href="../vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="../vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="../vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link href="../vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
		<link href="../vendor/select2/select2.min.css" rel="stylesheet" media="screen">
		<link href="../vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
		<link href="../vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
		<link href="../vendor/DataTables/datatables.min.css" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="../assets/css/styles.css">
		<link rel="stylesheet" href="../assets/css/plugins.css">
		<link rel="stylesheet" href="../assets/css/themes/theme-1.css" id="skin_color" />

	</head>
	<body>
		<div id="app">		
<?php include('../include/sidebar.php');?>
			<div class="app-content">
				
						<?php include('../include/header.php');?>
						
				<!-- end: TOP NAVBAR -->
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">Manage Disease Predictions</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Admin</span>
									</li>
									<li class="active">
										<span>Disease Predictions</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: FILTER SECTION -->
						<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-md-12">
									<div class="panel panel-default no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">Filter Options</h5>
										</div>
										<div class="panel-body">
											<form class="form-horizontal" id="filterForm">
												<div class="form-group">
													<label class="col-md-2 col-xs-12 control-label">From Date</label>
													<div class="col-md-3 col-xs-12">
														<input class="form-control" type="text" id="fromDate" name="fromDate" placeholder="From Date" data-dateformat="yy-mm-dd">
													</div>
													<label class="col-md-2 col-xs-12 control-label">To Date</label>
													<div class="col-md-3 col-xs-12">
														<input class="form-control" type="text" id="toDate" name="toDate" placeholder="To Date" data-dateformat="yy-mm-dd">
													</div>
												</div>

												<div class="form-group">
													<label class="col-md-2 col-xs-12 control-label">Disease</label>
													<div class="col-md-3 col-xs-12">
														<select class="form-control" id="diseaseFilter" name="diseaseFilter">
															<option value="">-- All Diseases --</option>
															<option value="Flu">Flu</option>
															<option value="Common Cold">Common Cold</option>
															<option value="Viral Fever">Viral Fever</option>
															<option value="Hypertension">Hypertension</option>
															<option value="Diabetes">Diabetes</option>
															<option value="Migraine">Migraine</option>
															<option value="Gastritis">Gastritis</option>
															<option value="Dengue">Dengue</option>
															<option value="Typhoid">Typhoid</option>
														</select>
													</div>
													<label class="col-md-2 col-xs-12 control-label">Patient</label>
													<div class="col-md-3 col-xs-12">
														<input class="form-control" type="text" id="patientFilter" name="patientFilter" placeholder="Patient Name">
													</div>
												</div>

												<div class="form-group">
													<div class="col-md-12 col-xs-12">
														<button type="button" class="btn btn-primary" id="applyFilter">Apply Filter</button>
														<button type="reset" class="btn btn-default">Reset</button>
														<button type="button" class="btn btn-info" id="exportBtn">Export Report</button>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- end: FILTER SECTION -->

						<!-- start: PREDICTIONS TABLE -->
						<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-md-12">
									<div class="panel panel-white no-radius">
										<div class="panel-heading">
											<h5 class="panel-title">All Disease Predictions</h5>
										</div>
										<div class="panel-body">
											<table class="table table-striped table-bordered table-hover table-full-width" id="predictionsTable">
												<thead>
													<tr>
														<th>ID</th>
														<th>Patient Name</th>
														<th>Age</th>
														<th>Gender</th>
														<th>Predicted Disease</th>
														<th>Confidence</th>
														<th>Specialist</th>
														<th>Temperature</th>
														<th>BP</th>
														<th>Sugar</th>
														<th>Prediction Date</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													<?php 
													// Base query
													$query = "SELECT dp.*, u.fullName FROM disease_prediction dp 
														         JOIN users u ON dp.patient_id = u.id 
														         WHERE 1=1";
													
													// Add filters if provided
													if(isset($_GET['disease']) && !empty($_GET['disease'])) {
														$disease = htmlentities($_GET['disease']);
														$query .= " AND dp.predicted_disease='$disease'";
													}
													
													if(isset($_GET['fromDate']) && !empty($_GET['fromDate'])) {
														$fromDate = htmlentities($_GET['fromDate']);
														$query .= " AND DATE(dp.prediction_date) >= '$fromDate'";
													}
													
													if(isset($_GET['toDate']) && !empty($_GET['toDate'])) {
														$toDate = htmlentities($_GET['toDate']);
														$query .= " AND DATE(dp.prediction_date) <= '$toDate'";
													}
													
													if(isset($_GET['patient']) && !empty($_GET['patient'])) {
														$patient = '%' . htmlentities($_GET['patient']) . '%';
														$query .= " AND u.fullName LIKE '$patient'";
													}
													
													$query .= " ORDER BY dp.prediction_date DESC";
													
													$result = mysqli_query($con, $query);
													
													if($result && mysqli_num_rows($result) > 0) {
														while($row = mysqli_fetch_array($result)) {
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
														<td><?php echo $row['id']; ?></td>
														<td><?php echo htmlentities($row['fullName']); ?></td>
														<td><?php echo $row['age']; ?></td>
														<td><?php echo htmlentities($row['gender']); ?></td>
														<td><strong><?php echo htmlentities($row['predicted_disease']); ?></strong></td>
														<td>
															<span class="label <?php echo $confidenceClass; ?>">
																<?php echo number_format($row['confidence_score'], 2); ?>%
															</span>
														</td>
														<td><?php echo htmlentities($row['recommended_specialist']); ?></td>
														<td><?php echo $row['temperature']; ?>°F</td>
														<td><?php echo htmlentities($row['bp']); ?></td>
														<td><?php echo htmlentities($row['sugar']); ?></td>
														<td><?php echo date('d-M-Y H:i', strtotime($row['prediction_date'])); ?></td>
														<td>
															<a href="#" class="btn btn-info btn-xs" onclick="viewDetails(<?php echo $row['id']; ?>)">View</a>
														</td>
													</tr>
													<?php 
														}
													} else {
													?>
													<tr>
														<td colspan="12" class="text-center">
															<p>No predictions found.</p>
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
						<!-- end: PREDICTIONS TABLE -->
					</div>
				</div>
				<!-- end: MAIN CONTENT -->
			</div>
			<!-- end: PAGE CONTENT-->
		</div>
		<!-- end: MAIN WRAPPER -->

		<!-- Details Modal -->
		<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Prediction Details</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body" id="modalBody">
						<!-- Content will be loaded here -->
					</div>
				</div>
			</div>
		</div>

		<!-- start: JAVASCRIPT PLACED AT THE END OF THE DOCUMENT SO THE PAGES LOAD FASTER -->
		<script src="../vendor/jquery/jquery-1.11.1.min.js"></script>
		<script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="../vendor/bootstrap-hover-dropdown/bootstrap-hover-dropdown.min.js"></script>
		<script src="../vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="../vendor/DataTables/datatables.min.js" type="text/javascript"></script>
		<script src="../vendor/bootstrap-datepicker/bootstrap-datepicker.min.js" type="text/javascript"></script>

		<script>
			$(function() {
				// Initialize DataTable
				$('#predictionsTable').DataTable({
					"lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
					"pageLength": 10,
					"order": [[10, "desc"]],
					"columnDefs": [
						{
							"targets": [11], // Action column
							"orderable": false,
							"searchable": false
						}
					]
				});

				// Apply Filter button
				$('#applyFilter').on('click', function() {
					var fromDate = $('#fromDate').val();
					var toDate = $('#toDate').val();
					var disease = $('#diseaseFilter').val();
					var patient = $('#patientFilter').val();

					var url = 'manage-predictions.php?';
					if(fromDate) url += '&fromDate=' + encodeURIComponent(fromDate);
					if(toDate) url += '&toDate=' + encodeURIComponent(toDate);
					if(disease) url += '&disease=' + encodeURIComponent(disease);
					if(patient) url += '&patient=' + encodeURIComponent(patient);

					window.location.href = url;
				});

				// Export button
				$('#exportBtn').on('click', function() {
					window.print();
				});

				// Initialize datepicker
				$('#fromDate, #toDate').datepicker({
					format: 'yyyy-mm-dd'
				});
			});

			function viewDetails(predictionId) {
				// Load details via AJAX
				$.ajax({
					url: 'get-prediction-details.php',
					type: 'GET',
					data: {id: predictionId},
					success: function(response) {
						$('#modalBody').html(response);
						$('#detailsModal').modal('show');
					},
					error: function() {
						alert('Failed to load details');
					}
				});
			}
		</script>

		<?php include('../include/footer.php');?>
	</body>
</html>
