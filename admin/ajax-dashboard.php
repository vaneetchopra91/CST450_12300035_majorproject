<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();
header('Content-Type: application/json');
date_default_timezone_set('Asia/Kolkata');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'stats';
$adminId = intval($_SESSION['id']);

function qcount($mysqli, $sql) {
	$r = $mysqli->query($sql);
	if (!$r) return 0;
	$row = $r->fetch_row();
	return intval($row[0]);
}

if ($action === 'todo_add') {
	$task = trim(isset($_POST['task']) ? $_POST['task'] : '');
	if ($task === '') {
		echo json_encode(array('ok' => false, 'msg' => 'Empty task'));
		exit;
	}
	$stmt = $mysqli->prepare("INSERT INTO dashboard_todos (userType, userId, task) VALUES ('admin', ?, ?)");
	$stmt->bind_param('is', $adminId, $task);
	$stmt->execute();
	echo json_encode(array('ok' => true, 'id' => $stmt->insert_id, 'task' => $task));
	exit;
}

if ($action === 'todo_toggle') {
	$id = intval($_POST['id']);
	$stmt = $mysqli->prepare("UPDATE dashboard_todos SET isDone = IF(isDone=1,0,1) WHERE id=? AND userType='admin' AND userId=?");
	$stmt->bind_param('ii', $id, $adminId);
	$stmt->execute();
	echo json_encode(array('ok' => true));
	exit;
}

if ($action === 'todo_delete') {
	$id = intval($_POST['id']);
	$stmt = $mysqli->prepare("DELETE FROM dashboard_todos WHERE id=? AND userType='admin' AND userId=?");
	$stmt->bind_param('ii', $id, $adminId);
	$stmt->execute();
	echo json_encode(array('ok' => true));
	exit;
}

if ($action === 'todos') {
	$stmt = $mysqli->prepare("SELECT id, task, isDone FROM dashboard_todos WHERE userType='admin' AND userId=? ORDER BY isDone ASC, id DESC LIMIT 20");
	$stmt->bind_param('i', $adminId);
	$stmt->execute();
	$res = $stmt->get_result();
	$todos = array();
	while ($row = $res->fetch_assoc()) {
		$todos[] = $row;
	}
	echo json_encode(array('ok' => true, 'todos' => $todos));
	exit;
}

$monthStart = date('Y-m-01');
$today = date('Y-m-d');

$stats = array(
	'students' => qcount($mysqli, "SELECT COUNT(*) FROM userregistration"),
	'bookings' => qcount($mysqli, "SELECT COUNT(*) FROM registration"),
	'rooms' => qcount($mysqli, "SELECT COUNT(*) FROM rooms"),
	'courses' => qcount($mysqli, "SELECT COUNT(*) FROM courses"),
	'complaints_total' => qcount($mysqli, "SELECT COUNT(*) FROM complaints"),
	'complaints_new' => qcount($mysqli, "SELECT COUNT(*) FROM complaints WHERE complaintStatus IS NULL OR complaintStatus=''"),
	'complaints_process' => qcount($mysqli, "SELECT COUNT(*) FROM complaints WHERE complaintStatus='In Process'"),
	'complaints_closed' => qcount($mysqli, "SELECT COUNT(*) FROM complaints WHERE complaintStatus='Closed'"),
	'feedback' => qcount($mysqli, "SELECT COUNT(*) FROM feedback"),
	'outpass_pending' => qcount($mysqli, "SELECT COUNT(*) FROM outpass WHERE status='Pending'"),
	'outpass_approved' => qcount($mysqli, "SELECT COUNT(*) FROM outpass WHERE status='Approved'"),
	'outpass_rejected' => qcount($mysqli, "SELECT COUNT(*) FROM outpass WHERE status='Rejected'"),
	'att_present' => qcount($mysqli, "SELECT COUNT(*) FROM attendance WHERE attendanceDate='$today' AND status='Present'"),
	'att_absent' => qcount($mysqli, "SELECT COUNT(*) FROM attendance WHERE attendanceDate='$today' AND status='Absent'"),
	'att_leave' => qcount($mysqli, "SELECT COUNT(*) FROM attendance WHERE attendanceDate='$today' AND status='Leave'"),
	'att_half' => qcount($mysqli, "SELECT COUNT(*) FROM attendance WHERE attendanceDate='$today' AND status='Half Day'"),
	'att_marked' => qcount($mysqli, "SELECT COUNT(*) FROM attendance WHERE attendanceDate='$today'"),
	'server_time' => date('d M Y h:i:s A')
);

// attendance last 7 days
$attTrendLabels = array();
$attTrendPresent = array();
$attTrendAbsent = array();
for ($i = 6; $i >= 0; $i--) {
	$d = date('Y-m-d', strtotime("-$i days"));
	$attTrendLabels[] = date('d M', strtotime($d));
	$attTrendPresent[] = qcount($mysqli, "SELECT COUNT(*) FROM attendance WHERE attendanceDate='$d' AND status='Present'");
	$attTrendAbsent[] = qcount($mysqli, "SELECT COUNT(*) FROM attendance WHERE attendanceDate='$d' AND status='Absent'");
}

// recent complaints
$recentComplaints = array();
$rc = $mysqli->query("SELECT ComplainNumber, complaintType, complaintStatus, registrationDate FROM complaints ORDER BY id DESC LIMIT 6");
if ($rc) {
	while ($row = $rc->fetch_assoc()) {
		$recentComplaints[] = $row;
	}
}

// recent outpass
$recentOutpass = array();
$ro = $mysqli->query("SELECT o.outpassNumber, o.status, o.destination, o.postingDate, u.firstName, u.lastName
	FROM outpass o LEFT JOIN userregistration u ON u.id=o.userId ORDER BY o.id DESC LIMIT 6");
if ($ro) {
	while ($row = $ro->fetch_assoc()) {
		$recentOutpass[] = $row;
	}
}

// calendar events this month (outpass leave dates + attendance absents)
$events = array();
$y = date('Y');
$m = date('m');
$ev = $mysqli->query("SELECT DISTINCT DAY(attendanceDate) AS d FROM attendance WHERE YEAR(attendanceDate)=$y AND MONTH(attendanceDate)=$m AND status IN ('Absent','Leave')");
if ($ev) {
	while ($row = $ev->fetch_assoc()) {
		$events[] = intval($row['d']);
	}
}
$ev2 = $mysqli->query("SELECT DISTINCT DAY(leaveFrom) AS d FROM outpass WHERE YEAR(leaveFrom)=$y AND MONTH(leaveFrom)=$m");
if ($ev2) {
	while ($row = $ev2->fetch_assoc()) {
		$events[] = intval($row['d']);
	}
}
$events = array_values(array_unique($events));

echo json_encode(array(
	'ok' => true,
	'stats' => $stats,
	'charts' => array(
		'complaints' => array(
			'new' => $stats['complaints_new'],
			'process' => $stats['complaints_process'],
			'closed' => $stats['complaints_closed']
		),
		'attendance_today' => array(
			'present' => $stats['att_present'],
			'absent' => $stats['att_absent'],
			'leave' => $stats['att_leave'],
			'half' => $stats['att_half']
		),
		'outpass' => array(
			'pending' => $stats['outpass_pending'],
			'approved' => $stats['outpass_approved'],
			'rejected' => $stats['outpass_rejected']
		),
		'att_trend' => array(
			'labels' => $attTrendLabels,
			'present' => $attTrendPresent,
			'absent' => $attTrendAbsent
		)
	),
	'recent_complaints' => $recentComplaints,
	'recent_outpass' => $recentOutpass,
	'calendar' => array(
		'year' => intval($y),
		'month' => intval($m),
		'events' => $events,
		'today' => intval(date('j'))
	)
));
