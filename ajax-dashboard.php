<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();
header('Content-Type: application/json');
date_default_timezone_set('Asia/Kolkata');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'stats';
$uid = intval($_SESSION['id']);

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
	$stmt = $mysqli->prepare("INSERT INTO dashboard_todos (userType, userId, task) VALUES ('student', ?, ?)");
	$stmt->bind_param('is', $uid, $task);
	$stmt->execute();
	echo json_encode(array('ok' => true, 'id' => $stmt->insert_id, 'task' => $task));
	exit;
}

if ($action === 'todo_toggle') {
	$id = intval($_POST['id']);
	$stmt = $mysqli->prepare("UPDATE dashboard_todos SET isDone = IF(isDone=1,0,1) WHERE id=? AND userType='student' AND userId=?");
	$stmt->bind_param('ii', $id, $uid);
	$stmt->execute();
	echo json_encode(array('ok' => true));
	exit;
}

if ($action === 'todo_delete') {
	$id = intval($_POST['id']);
	$stmt = $mysqli->prepare("DELETE FROM dashboard_todos WHERE id=? AND userType='student' AND userId=?");
	$stmt->bind_param('ii', $id, $uid);
	$stmt->execute();
	echo json_encode(array('ok' => true));
	exit;
}

if ($action === 'todos') {
	$stmt = $mysqli->prepare("SELECT id, task, isDone FROM dashboard_todos WHERE userType='student' AND userId=? ORDER BY isDone ASC, id DESC LIMIT 20");
	$stmt->bind_param('i', $uid);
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
$monthEnd = date('Y-m-t');
$today = date('Y-m-d');

// profile / room
$profile = array('name' => '', 'regNo' => '', 'email' => '', 'roomno' => 'N/A');
$ps = $mysqli->prepare("SELECT firstName, middleName, lastName, regNo, email FROM userregistration WHERE id=?");
$ps->bind_param('i', $uid);
$ps->execute();
$pr = $ps->get_result()->fetch_assoc();
if ($pr) {
	$profile['name'] = trim($pr['firstName'].' '.$pr['middleName'].' '.$pr['lastName']);
	$profile['regNo'] = $pr['regNo'];
	$profile['email'] = $pr['email'];
	$rs = $mysqli->prepare("SELECT roomno FROM registration WHERE emailid=? ORDER BY id DESC LIMIT 1");
	$rs->bind_param('s', $pr['email']);
	$rs->execute();
	$rr = $rs->get_result()->fetch_assoc();
	if ($rr && $rr['roomno']) $profile['roomno'] = $rr['roomno'];
}

$complaints_total = 0;
$complaints_open = 0;
$cs = $mysqli->prepare("SELECT COUNT(*) AS c FROM complaints WHERE userId=?");
$cs->bind_param('i', $uid);
$cs->execute();
$complaints_total = intval($cs->get_result()->fetch_assoc()['c']);
$cs2 = $mysqli->prepare("SELECT COUNT(*) AS c FROM complaints WHERE userId=? AND (complaintStatus IS NULL OR complaintStatus='' OR complaintStatus='In Process')");
$cs2->bind_param('i', $uid);
$cs2->execute();
$complaints_open = intval($cs2->get_result()->fetch_assoc()['c']);

$out_pending = 0; $out_approved = 0; $out_rejected = 0;
$os = $mysqli->prepare("SELECT status, COUNT(*) AS c FROM outpass WHERE userId=? GROUP BY status");
$os->bind_param('i', $uid);
$os->execute();
$ores = $os->get_result();
while ($row = $ores->fetch_assoc()) {
	if ($row['status'] === 'Pending') $out_pending = intval($row['c']);
	if ($row['status'] === 'Approved') $out_approved = intval($row['c']);
	if ($row['status'] === 'Rejected') $out_rejected = intval($row['c']);
}

$att = array('present'=>0,'absent'=>0,'leave'=>0,'half'=>0,'total'=>0,'pct'=>0);
$as = $mysqli->prepare("SELECT
	SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) AS presentCnt,
	SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) AS absentCnt,
	SUM(CASE WHEN status='Leave' THEN 1 ELSE 0 END) AS leaveCnt,
	SUM(CASE WHEN status='Half Day' THEN 1 ELSE 0 END) AS halfCnt,
	COUNT(id) AS totalDays,
	SUM(CASE WHEN status='Present' THEN 1 WHEN status='Half Day' THEN 0.5 ELSE 0 END) AS score
	FROM attendance WHERE userId=? AND attendanceDate BETWEEN ? AND ?");
$as->bind_param('iss', $uid, $monthStart, $monthEnd);
$as->execute();
$ar = $as->get_result()->fetch_assoc();
if ($ar) {
	$att['present'] = intval($ar['presentCnt']);
	$att['absent'] = intval($ar['absentCnt']);
	$att['leave'] = intval($ar['leaveCnt']);
	$att['half'] = intval($ar['halfCnt']);
	$att['total'] = intval($ar['totalDays']);
	$att['pct'] = $att['total'] > 0 ? round((floatval($ar['score']) / $att['total']) * 100, 2) : 0;
}

$todayStatus = 'Not Marked';
$ts = $mysqli->prepare("SELECT status FROM attendance WHERE userId=? AND attendanceDate=?");
$ts->bind_param('is', $uid, $today);
$ts->execute();
$tr = $ts->get_result()->fetch_assoc();
if ($tr) $todayStatus = $tr['status'];

$recentComplaints = array();
$rc = $mysqli->prepare("SELECT ComplainNumber, complaintType, complaintStatus, registrationDate FROM complaints WHERE userId=? ORDER BY id DESC LIMIT 5");
$rc->bind_param('i', $uid);
$rc->execute();
$rcr = $rc->get_result();
while ($row = $rcr->fetch_assoc()) $recentComplaints[] = $row;

$recentOutpass = array();
$ro = $mysqli->prepare("SELECT outpassNumber, status, destination, leaveFrom, leaveTo, postingDate FROM outpass WHERE userId=? ORDER BY id DESC LIMIT 5");
$ro->bind_param('i', $uid);
$ro->execute();
$ror = $ro->get_result();
while ($row = $ror->fetch_assoc()) $recentOutpass[] = $row;

$events = array();
$y = date('Y'); $m = date('m');
$ev = $mysqli->prepare("SELECT DAY(attendanceDate) AS d FROM attendance WHERE userId=? AND YEAR(attendanceDate)=? AND MONTH(attendanceDate)=?");
$ev->bind_param('iii', $uid, $y, $m);
$ev->execute();
$evr = $ev->get_result();
while ($row = $evr->fetch_assoc()) $events[] = intval($row['d']);
$ev2 = $mysqli->prepare("SELECT DAY(leaveFrom) AS d FROM outpass WHERE userId=? AND YEAR(leaveFrom)=? AND MONTH(leaveFrom)=?");
$ev2->bind_param('iii', $uid, $y, $m);
$ev2->execute();
$evr2 = $ev2->get_result();
while ($row = $evr2->fetch_assoc()) $events[] = intval($row['d']);
$events = array_values(array_unique($events));

echo json_encode(array(
	'ok' => true,
	'profile' => $profile,
	'stats' => array(
		'roomno' => $profile['roomno'],
		'complaints_total' => $complaints_total,
		'complaints_open' => $complaints_open,
		'out_pending' => $out_pending,
		'out_approved' => $out_approved,
		'out_rejected' => $out_rejected,
		'att_pct' => $att['pct'],
		'att_total' => $att['total'],
		'today_status' => $todayStatus,
		'server_time' => date('d M Y h:i:s A')
	),
	'charts' => array(
		'attendance' => array(
			'present' => $att['present'],
			'absent' => $att['absent'],
			'leave' => $att['leave'],
			'half' => $att['half']
		),
		'outpass' => array(
			'pending' => $out_pending,
			'approved' => $out_approved,
			'rejected' => $out_rejected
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
