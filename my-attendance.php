<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();

$uid = $_SESSION['id'];
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
if(!preg_match('/^\d{4}-\d{2}$/', $month)){
	$month = date('Y-m');
}
$fromDate = $month.'-01';
$toDate = date('Y-m-t', strtotime($fromDate));

// Summary for selected month
$sumSql = "SELECT
	SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) AS presentCnt,
	SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) AS absentCnt,
	SUM(CASE WHEN status='Leave' THEN 1 ELSE 0 END) AS leaveCnt,
	SUM(CASE WHEN status='Half Day' THEN 1 ELSE 0 END) AS halfCnt,
	COUNT(id) AS totalDays,
	SUM(CASE
		WHEN status='Present' THEN 1
		WHEN status='Half Day' THEN 0.5
		ELSE 0 END) AS score
FROM attendance
WHERE userId=? AND attendanceDate BETWEEN ? AND ?";
$stmt = $mysqli->prepare($sumSql);
$stmt->bind_param('iss', $uid, $fromDate, $toDate);
$stmt->execute();
$sum = $stmt->get_result()->fetch_object();
$stmt->close();

$totalDays = $sum && $sum->totalDays ? intval($sum->totalDays) : 0;
$score = $sum && $sum->score ? floatval($sum->score) : 0;
$pct = $totalDays > 0 ? round(($score / $totalDays) * 100, 2) : 0;

// Day-wise records
$listSql = "SELECT attendanceDate, status, notes FROM attendance WHERE userId=? AND attendanceDate BETWEEN ? AND ? ORDER BY attendanceDate ASC";
$stmt2 = $mysqli->prepare($listSql);
$stmt2->bind_param('iss', $uid, $fromDate, $toDate);
$stmt2->execute();
$list = $stmt2->get_result();
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="theme-color" content="#3e454c">
	<title>My Attendance</title>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<link rel="stylesheet" href="css/fileinput.min.css">
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<?php include('includes/header.php');?>
	<div class="ts-main-content">
		<?php include('includes/sidebar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<h2 class="page-title" style="margin-top:4%">My Attendance</h2>

						<div class="panel panel-default">
							<div class="panel-heading">Select Month</div>
							<div class="panel-body">
								<form method="get" class="form-inline">
									<div class="form-group">
										<label>Month&nbsp;</label>
										<input type="month" name="month" class="form-control" value="<?php echo htmlentities($month);?>" required>
									</div>
									<button type="submit" class="btn btn-primary">View</button>
								</form>
							</div>
						</div>

						<div class="row">
							<div class="col-md-3">
								<div class="panel panel-success">
									<div class="panel-heading">Attendance %</div>
									<div class="panel-body text-center">
										<h1 style="margin:0;"><?php echo $pct;?>%</h1>
										<small><?php echo date('F Y', strtotime($fromDate));?></small>
									</div>
								</div>
							</div>
							<div class="col-md-2">
								<div class="panel panel-default">
									<div class="panel-heading">Present</div>
									<div class="panel-body text-center"><h3><?php echo $sum ? intval($sum->presentCnt) : 0;?></h3></div>
								</div>
							</div>
							<div class="col-md-2">
								<div class="panel panel-default">
									<div class="panel-heading">Absent</div>
									<div class="panel-body text-center"><h3><?php echo $sum ? intval($sum->absentCnt) : 0;?></h3></div>
								</div>
							</div>
							<div class="col-md-2">
								<div class="panel panel-default">
									<div class="panel-heading">Leave</div>
									<div class="panel-body text-center"><h3><?php echo $sum ? intval($sum->leaveCnt) : 0;?></h3></div>
								</div>
							</div>
							<div class="col-md-3">
								<div class="panel panel-default">
									<div class="panel-heading">Half Day / Total</div>
									<div class="panel-body text-center"><h3><?php echo ($sum ? intval($sum->halfCnt) : 0).' / '.$totalDays;?></h3></div>
								</div>
							</div>
						</div>

						<div class="panel panel-primary">
							<div class="panel-heading">Day-wise Attendance — <?php echo date('F Y', strtotime($fromDate));?></div>
							<div class="panel-body">
								<table class="table table-bordered table-striped" id="zctb">
									<thead>
										<tr>
											<th>#</th>
											<th>Date</th>
											<th>Day</th>
											<th>Status</th>
											<th>Notes</th>
										</tr>
									</thead>
									<tbody>
<?php
$cnt=1;
$has=false;
while($row = $list->fetch_object()){
	$has=true;
	$badge='default';
	if($row->status=='Present') $badge='success';
	elseif($row->status=='Absent') $badge='danger';
	elseif($row->status=='Leave') $badge='warning';
	elseif($row->status=='Half Day') $badge='info';
?>
<tr>
	<td><?php echo $cnt;?></td>
	<td><?php echo date('d M Y', strtotime($row->attendanceDate));?></td>
	<td><?php echo date('l', strtotime($row->attendanceDate));?></td>
	<td><span class="label label-<?php echo $badge;?>"><?php echo htmlentities($row->status);?></span></td>
	<td><?php echo $row->notes ? htmlentities($row->notes) : '-';?></td>
</tr>
<?php
$cnt++;
}
if(!$has){
	echo '<tr><td colspan="5" class="text-center">No attendance marked for this month yet.</td></tr>';
}
?>
									</tbody>
								</table>
								<p><small>Present = 1, Half Day = 0.5, Absent/Leave = 0</small></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
