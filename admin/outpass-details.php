<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();

$oid=intval($_GET['oid']);

if(isset($_POST['submit']))
{
$status=$_POST['status'];
$remark=$_POST['remark'];
$actionDate=date('Y-m-d H:i:s');

$query="UPDATE outpass SET status=?, adminRemark=?, actionDate=? WHERE id=? AND status='Pending'";
$stmt = $mysqli->prepare($query);
$rc=$stmt->bind_param('sssi',$status,$remark,$actionDate,$oid);
$stmt->execute();

echo "<script>alert('Outpass ".$status." successfully');</script>";
echo "<script type='text/javascript'> document.location = 'all-outpasses.php'; </script>";
}
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="theme-color" content="#3e454c">
	<title>Outpass Details</title>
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
	var prtContent = document.getElementById("print");
	var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
	WinPrint.document.write('<html><head><title>Outpass</title></head><body>' + prtContent.innerHTML + '</body></html>');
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
				<div class="row" id="print">
<?php
$ret="SELECT o.*, u.firstName, u.middleName, u.lastName, u.regNo, u.contactNo, u.email, r.roomno
FROM outpass o
LEFT JOIN userregistration u ON u.id=o.userId
LEFT JOIN registration r ON r.emailid=u.email
WHERE o.id=?";
$stmt= $mysqli->prepare($ret);
$stmt->bind_param('i',$oid);
$stmt->execute();
$res=$stmt->get_result();
$row=$res->fetch_object();
if(!$row){
	echo "<div class='col-md-12'><div class='alert alert-danger'>Outpass not found.</div></div>";
}else{
?>
					<div class="col-md-12">
						<h2 class="page-title" style="margin-top:3%">#<?php echo $row->outpassNumber;?> Outpass Details</h2>
						<div class="panel panel-default">
							<div class="panel-heading">#<?php echo $row->outpassNumber;?> Details</div>
							<div class="panel-body">
								<table class="table table-bordered" cellspacing="0" width="100%" border="1">
									<span style="float:left"><i class="fa fa-print fa-2x" aria-hidden="true" OnClick="CallPrint()" style="cursor:pointer" title="Print Outpass"></i></span>
									<tbody>
<tr>
<td colspan="4" style="text-align:center; color:blue"><h4>Hostel Outpass</h4></td>
</tr>
<tr>
<th>Outpass Number</th>
<td><?php echo $row->outpassNumber;?></td>
<th>Applied On</th>
<td><?php echo $row->postingDate;?></td>
</tr>
<tr>
<th>Student Name</th>
<td><?php echo htmlentities(trim($row->firstName.' '.$row->middleName.' '.$row->lastName));?></td>
<th>Reg No</th>
<td><?php echo htmlentities($row->regNo);?></td>
</tr>
<tr>
<th>Email</th>
<td><?php echo htmlentities($row->email);?></td>
<th>Contact</th>
<td><?php echo htmlentities($row->contactNo);?></td>
</tr>
<tr>
<th>Room No</th>
<td colspan="3"><?php echo $row->roomno ? htmlentities($row->roomno) : 'N/A';?></td>
</tr>
<tr>
<th>Leaving From</th>
<td><?php echo $row->leaveFrom;?></td>
<th>Return By</th>
<td><?php echo $row->leaveTo;?></td>
</tr>
<tr>
<th>Destination</th>
<td colspan="3"><?php echo htmlentities($row->destination);?></td>
</tr>
<tr>
<th>Reason</th>
<td colspan="3"><?php echo htmlentities($row->reason);?></td>
</tr>
<tr>
<th>Status</th>
<td colspan="3">
<?php
if($row->status=='Approved'){
	echo '<span class="label label-success">Approved</span>';
}elseif($row->status=='Rejected'){
	echo '<span class="label label-danger">Rejected</span>';
}else{
	echo '<span class="label label-warning">Pending</span>';
}
?>
</td>
</tr>
<?php if($row->adminRemark){ ?>
<tr>
<th>Admin Remark</th>
<td colspan="3"><?php echo htmlentities($row->adminRemark);?></td>
</tr>
<?php } ?>
<?php if($row->actionDate){ ?>
<tr>
<th>Action Date</th>
<td colspan="3"><?php echo $row->actionDate;?></td>
</tr>
<?php } ?>
									</tbody>
								</table>

<?php if($row->status=='Pending'){ ?>
<hr />
<form method="post" class="form-horizontal">
<div class="form-group">
<label class="col-sm-2 control-label">Take Action</label>
<div class="col-sm-6">
<select name="status" class="form-control" required>
<option value="">Select</option>
<option value="Approved">Approve</option>
<option value="Rejected">Reject</option>
</select>
</div>
</div>
<div class="form-group">
<label class="col-sm-2 control-label">Remark</label>
<div class="col-sm-6">
<textarea name="remark" class="form-control" rows="4" placeholder="Admin remark (optional)"></textarea>
</div>
</div>
<div class="col-sm-6 col-sm-offset-2">
<input type="submit" name="submit" class="btn btn-primary" value="Submit">
</div>
</form>
<?php } ?>

							</div>
						</div>
					</div>
<?php } ?>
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
