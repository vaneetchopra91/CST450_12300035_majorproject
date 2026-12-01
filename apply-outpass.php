<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();
$aid=$_SESSION['id'];

if(isset($_POST['submit']))
{
$leaveFrom=str_replace('T',' ',$_POST['leavefrom']);
$leaveTo=str_replace('T',' ',$_POST['leaveto']);
$destination=$_POST['destination'];
$reason=$_POST['reason'];
$outpassNumber=mt_rand(100000000,999999999);

if(strtotime($leaveTo) <= strtotime($leaveFrom))
{
echo "<script>alert('Return date/time must be after leaving date/time');</script>";
}
else
{
$query="INSERT INTO outpass(outpassNumber,userId,leaveFrom,leaveTo,destination,reason,status) VALUES(?,?,?,?,?,?,?)";
$stmt = $mysqli->prepare($query);
$status='Pending';
$rc=$stmt->bind_param('iisssss',$outpassNumber,$aid,$leaveFrom,$leaveTo,$destination,$reason,$status);
$stmt->execute();

echo "<script>alert('Outpass request submitted. Outpass number is: $outpassNumber');</script>";
echo "<script type='text/javascript'> document.location = 'my-outpasses.php'; </script>";
}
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
	<title>Apply Outpass</title>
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
						<h2 class="page-title">Apply for Outpass</h2>
						<div class="row">
							<div class="col-md-12">
								<div class="panel panel-primary">
									<div class="panel-heading">Outpass Request Form</div>
									<div class="panel-body">
<form method="post" action="" name="outpass" class="form-horizontal">

<div class="form-group">
<label class="col-sm-2 control-label">Leaving From</label>
<div class="col-sm-8">
<input type="datetime-local" name="leavefrom" class="form-control" required>
</div>
</div>

<div class="form-group">
<label class="col-sm-2 control-label">Return By</label>
<div class="col-sm-8">
<input type="datetime-local" name="leaveto" class="form-control" required>
</div>
</div>

<div class="form-group">
<label class="col-sm-2 control-label">Destination</label>
<div class="col-sm-8">
<input type="text" name="destination" class="form-control" placeholder="Where are you going?" required maxlength="255">
</div>
</div>

<div class="form-group">
<label class="col-sm-2 control-label">Reason</label>
<div class="col-sm-8">
<textarea name="reason" class="form-control" rows="5" placeholder="Reason for leaving hostel" required></textarea>
</div>
</div>

<div class="col-sm-8 col-sm-offset-2">
<input type="submit" name="submit" class="btn btn-primary" value="Submit Outpass">
</div>

</form>
									</div>
								</div>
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
