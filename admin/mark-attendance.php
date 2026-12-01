<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();

$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)){
	$selectedDate = date('Y-m-d');
}

if(isset($_POST['save_attendance']))
{
	$attDate = $_POST['attendance_date'];
	$statuses = isset($_POST['status']) ? $_POST['status'] : array();
	$notesArr = isset($_POST['notes']) ? $_POST['notes'] : array();
	$adminId = $_SESSION['id'];
	$now = date('Y-m-d H:i:s');
	$allowed = array('Present','Absent','Leave','Half Day');

	$stmt = $mysqli->prepare("INSERT INTO attendance (userId, attendanceDate, status, notes, markedBy, updatedAt)
		VALUES (?,?,?,?,?,?)
		ON DUPLICATE KEY UPDATE status=VALUES(status), notes=VALUES(notes), markedBy=VALUES(markedBy), updatedAt=VALUES(updatedAt)");

	$saved = 0;
	foreach($statuses as $userId => $status){
		$userId = intval($userId);
		if(!in_array($status, $allowed, true)){
			$status = 'Present';
		}
		$note = isset($notesArr[$userId]) ? trim($notesArr[$userId]) : '';
		$stmt->bind_param('isssis', $userId, $attDate, $status, $note, $adminId, $now);
		if($stmt->execute()){
			$saved++;
		}
	}
	echo "<script>alert('Attendance saved for $saved student(s)');</script>";
	echo "<script>document.location='mark-attendance.php?date=".urlencode($attDate)."';</script>";
	exit;
}

// Existing attendance for selected date
$existing = array();
$q = $mysqli->prepare("SELECT userId, status, notes FROM attendance WHERE attendanceDate=?");
$q->bind_param('s', $selectedDate);
$q->execute();
$res = $q->get_result();
while($r = $res->fetch_assoc()){
	$existing[$r['userId']] = $r;
}
$q->close();

$students = $mysqli->query("SELECT u.id, u.regNo, u.firstName, u.middleName, u.lastName, u.email, u.contactNo,
	(SELECT r.roomno FROM registration r WHERE r.emailid=u.email ORDER BY r.id DESC LIMIT 1) AS roomno
	FROM userregistration u
	ORDER BY u.firstName ASC, u.lastName ASC");
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="theme-color" content="#3e454c">
	<title>Mark Attendance</title>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<link rel="stylesheet" href="css/fileinput.min.css">
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<link rel="stylesheet" href="css/style.css">
	<style>
		.att-radio label { margin-right: 10px; font-weight: normal; }
		.att-table td { vertical-align: middle !important; }
		.att-notes { min-width: 160px; }
	</style>
</head>
<body>
	<?php include('includes/header.php');?>
	<div class="ts-main-content">
		<?php include('includes/sidebar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<h2 class="page-title" style="margin-top:4%">Mark Attendance</h2>

						<div class="panel panel-default">
							<div class="panel-heading">Select Date</div>
							<div class="panel-body">
								<form method="get" class="form-inline">
									<div class="form-group">
										<label>Attendance Date&nbsp;</label>
										<input type="date" name="date" class="form-control" value="<?php echo htmlentities($selectedDate);?>" required>
									</div>
									<button type="submit" class="btn btn-primary">Load Students</button>
								</form>
							</div>
						</div>

						<div class="panel panel-primary">
							<div class="panel-heading">
								Student Attendance List — <?php echo date('d M Y', strtotime($selectedDate));?>
								<span class="pull-right">Default: Present</span>
							</div>
							<div class="panel-body">
<?php if($students && $students->num_rows > 0){ ?>
<form method="post">
<input type="hidden" name="attendance_date" value="<?php echo htmlentities($selectedDate);?>">
<div class="table-responsive">
<table class="table table-bordered table-striped att-table">
	<thead>
		<tr>
			<th width="5%">#</th>
			<th>Reg No</th>
			<th>Student</th>
			<th>Room</th>
			<th>Status</th>
			<th>Notes</th>
		</tr>
	</thead>
	<tbody>
<?php
$cnt=1;
while($row = $students->fetch_object()){
	$cur = isset($existing[$row->id]) ? $existing[$row->id]['status'] : 'Present';
	$note = isset($existing[$row->id]) ? $existing[$row->id]['notes'] : '';
	$name = trim($row->firstName.' '.$row->middleName.' '.$row->lastName);
?>
<tr>
	<td><?php echo $cnt;?></td>
	<td><?php echo htmlentities($row->regNo);?></td>
	<td><?php echo htmlentities($name);?><br><small><?php echo htmlentities($row->email);?></small></td>
	<td><?php echo $row->roomno ? htmlentities($row->roomno) : 'N/A';?></td>
	<td class="att-radio">
		<label><input type="radio" name="status[<?php echo $row->id;?>]" value="Present" <?php echo ($cur=='Present')?'checked':'';?>> Present</label>
		<label><input type="radio" name="status[<?php echo $row->id;?>]" value="Absent" <?php echo ($cur=='Absent')?'checked':'';?>> Absent</label>
		<label><input type="radio" name="status[<?php echo $row->id;?>]" value="Leave" <?php echo ($cur=='Leave')?'checked':'';?>> Leave</label>
		<label><input type="radio" name="status[<?php echo $row->id;?>]" value="Half Day" <?php echo ($cur=='Half Day')?'checked':'';?>> Half Day</label>
	</td>
	<td>
		<input type="text" name="notes[<?php echo $row->id;?>]" class="form-control att-notes" value="<?php echo htmlentities($note);?>" maxlength="500" placeholder="Optional note">
	</td>
</tr>
<?php
$cnt++;
}
?>
	</tbody>
</table>
</div>
<button type="submit" name="save_attendance" class="btn btn-success">Save Attendance</button>
<a href="attendance-report.php" class="btn btn-default">View Reports</a>
</form>
<?php } else { ?>
<div class="alert alert-warning">No students found. Please register students first.</div>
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
	<script src="js/main.js"></script>
</body>
</html>
