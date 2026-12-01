<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();

$fromDate = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01');
$toDate = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
$studentId = isset($_GET['student']) ? intval($_GET['student']) : 0;
$reportType = isset($_GET['type']) ? $_GET['type'] : 'summary';

if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate)) $fromDate = date('Y-m-01');
if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) $toDate = date('Y-m-d');

$studentsList = $mysqli->query("SELECT id, firstName, lastName, regNo, email FROM userregistration ORDER BY firstName");
$allowedStatus = array('Present','Absent','Leave','Half Day');
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="theme-color" content="#3e454c">
	<title>Attendance Report</title>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<link rel="stylesheet" href="css/fileinput.min.css">
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<link rel="stylesheet" href="css/style.css">
<script type="text/javascript">
function CallPrint() {
	var prtContent = document.getElementById("print-area");
	var WinPrint = window.open('', '', 'left=0,top=0,width=900,height=900,toolbar=0,scrollbars=1,status=0');
	WinPrint.document.write('<html><head><title>Attendance Report</title><link rel="stylesheet" href="css/bootstrap.min.css"></head><body>' + prtContent.innerHTML + '</body></html>');
	WinPrint.document.close();
	WinPrint.focus();
	WinPrint.print();
}
</script>
</head>
<body>
	<?php include('includes/header.php');?>
	<div class="ts-main-content">
		<?php include('includes/sidebar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<h2 class="page-title" style="margin-top:4%">Attendance Reports</h2>

						<div class="panel panel-default">
							<div class="panel-heading">Filters</div>
							<div class="panel-body">
								<form method="get" class="form-horizontal">
									<div class="form-group">
										<label class="col-sm-2 control-label">From Date</label>
										<div class="col-sm-3">
											<input type="date" name="from" class="form-control" value="<?php echo htmlentities($fromDate);?>" required>
										</div>
										<label class="col-sm-2 control-label">To Date</label>
										<div class="col-sm-3">
											<input type="date" name="to" class="form-control" value="<?php echo htmlentities($toDate);?>" required>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label">Student</label>
										<div class="col-sm-3">
											<select name="student" class="form-control">
												<option value="0">All Students</option>
<?php
if($studentsList){
	while($s = $studentsList->fetch_object()){
		$sel = ($studentId == $s->id) ? 'selected' : '';
		echo '<option value="'.$s->id.'" '.$sel.'>'.htmlentities($s->firstName.' '.$s->lastName.' ('.$s->regNo.')').'</option>';
	}
}
?>
											</select>
										</div>
										<label class="col-sm-2 control-label">Status</label>
										<div class="col-sm-3">
											<select name="status" class="form-control">
												<option value="">All Status</option>
<?php foreach($allowedStatus as $st){
	$sel = ($statusFilter === $st) ? 'selected' : '';
	echo '<option value="'.htmlentities($st).'" '.$sel.'>'.htmlentities($st).'</option>';
} ?>
											</select>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-2 control-label">Report Type</label>
										<div class="col-sm-3">
											<select name="type" class="form-control">
												<option value="summary" <?php echo $reportType=='summary'?'selected':'';?>>Summary (% wise)</option>
												<option value="detailed" <?php echo $reportType=='detailed'?'selected':'';?>>Detailed (day wise)</option>
											</select>
										</div>
										<div class="col-sm-3">
											<button type="submit" class="btn btn-primary">Generate Report</button>
											<button type="button" class="btn btn-default" onclick="CallPrint()"><i class="fa fa-print"></i> Print</button>
										</div>
									</div>
								</form>
							</div>
						</div>

						<div class="panel panel-primary" id="print-area">
							<div class="panel-heading">
								Report: <?php echo date('d M Y', strtotime($fromDate));?> to <?php echo date('d M Y', strtotime($toDate));?>
							</div>
							<div class="panel-body">
<?php if($reportType === 'summary'){ ?>
<table class="table table-bordered table-striped table-hover" id="zctb">
	<thead>
		<tr>
			<th>#</th>
			<th>Reg No</th>
			<th>Student</th>
			<th>Present</th>
			<th>Absent</th>
			<th>Leave</th>
			<th>Half Day</th>
			<th>Total Days</th>
			<th>Attendance %</th>
		</tr>
	</thead>
	<tbody>
<?php
$sql = "SELECT u.id, u.regNo, u.firstName, u.lastName,
	SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) AS presentCnt,
	SUM(CASE WHEN a.status='Absent' THEN 1 ELSE 0 END) AS absentCnt,
	SUM(CASE WHEN a.status='Leave' THEN 1 ELSE 0 END) AS leaveCnt,
	SUM(CASE WHEN a.status='Half Day' THEN 1 ELSE 0 END) AS halfCnt,
	COUNT(a.id) AS totalDays,
	SUM(CASE
		WHEN a.status='Present' THEN 1
		WHEN a.status='Half Day' THEN 0.5
		ELSE 0 END) AS score
FROM userregistration u
INNER JOIN attendance a ON a.userId=u.id
WHERE a.attendanceDate BETWEEN ? AND ?";
$types = 'ss';
$params = array($fromDate, $toDate);
if($studentId > 0){
	$sql .= " AND u.id=?";
	$types .= 'i';
	$params[] = $studentId;
}
if($statusFilter !== '' && in_array($statusFilter, $allowedStatus, true)){
	$sql .= " AND a.status=?";
	$types .= 's';
	$params[] = $statusFilter;
}
$sql .= " GROUP BY u.id ORDER BY u.firstName, u.lastName";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$cnt=1;
$hasRows=false;
while($row = $result->fetch_object()){
	$hasRows=true;
	$pct = $row->totalDays > 0 ? round(($row->score / $row->totalDays) * 100, 2) : 0;
?>
<tr>
	<td><?php echo $cnt;?></td>
	<td><?php echo htmlentities($row->regNo);?></td>
	<td><?php echo htmlentities($row->firstName.' '.$row->lastName);?></td>
	<td><?php echo intval($row->presentCnt);?></td>
	<td><?php echo intval($row->absentCnt);?></td>
	<td><?php echo intval($row->leaveCnt);?></td>
	<td><?php echo intval($row->halfCnt);?></td>
	<td><?php echo intval($row->totalDays);?></td>
	<td><strong><?php echo $pct;?>%</strong></td>
</tr>
<?php
$cnt++;
}
if(!$hasRows){
	echo '<tr><td colspan="9" class="text-center">No attendance records found for selected filters.</td></tr>';
}
?>
	</tbody>
</table>
<p><small>Formula: Present = 1, Half Day = 0.5, Absent/Leave = 0. Percentage = (score / total marked days) × 100</small></p>
<?php } else {
// Detailed day-wise
$sql = "SELECT a.attendanceDate, a.status, a.notes, u.regNo, u.firstName, u.lastName
FROM attendance a
INNER JOIN userregistration u ON u.id=a.userId
WHERE a.attendanceDate BETWEEN ? AND ?";
$types = 'ss';
$params = array($fromDate, $toDate);
if($studentId > 0){
	$sql .= " AND u.id=?";
	$types .= 'i';
	$params[] = $studentId;
}
if($statusFilter !== '' && in_array($statusFilter, $allowedStatus, true)){
	$sql .= " AND a.status=?";
	$types .= 's';
	$params[] = $statusFilter;
}
$sql .= " ORDER BY a.attendanceDate DESC, u.firstName ASC";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<table class="table table-bordered table-striped table-hover" id="zctb">
	<thead>
		<tr>
			<th>#</th>
			<th>Date</th>
			<th>Reg No</th>
			<th>Student</th>
			<th>Status</th>
			<th>Notes</th>
		</tr>
	</thead>
	<tbody>
<?php
$cnt=1;
$hasRows=false;
while($row = $result->fetch_object()){
	$hasRows=true;
	$badge = 'default';
	if($row->status=='Present') $badge='success';
	elseif($row->status=='Absent') $badge='danger';
	elseif($row->status=='Leave') $badge='warning';
	elseif($row->status=='Half Day') $badge='info';
?>
<tr>
	<td><?php echo $cnt;?></td>
	<td><?php echo date('d M Y', strtotime($row->attendanceDate));?></td>
	<td><?php echo htmlentities($row->regNo);?></td>
	<td><?php echo htmlentities($row->firstName.' '.$row->lastName);?></td>
	<td><span class="label label-<?php echo $badge;?>"><?php echo htmlentities($row->status);?></span></td>
	<td><?php echo $row->notes ? htmlentities($row->notes) : '-';?></td>
</tr>
<?php
$cnt++;
}
if(!$hasRows){
	echo '<tr><td colspan="6" class="text-center">No attendance records found for selected filters.</td></tr>';
}
?>
	</tbody>
</table>
<?php } ?>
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
