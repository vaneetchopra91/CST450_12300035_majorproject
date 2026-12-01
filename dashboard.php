<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="theme-color" content="#0b1020">
	<title>Student Dashboard</title>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/dashboard-neon.css">
</head>
<body>
<?php include("includes/header.php");?>
	<div class="ts-main-content">
		<?php include("includes/sidebar.php");?>
		<div class="content-wrapper content-soft neon-dash">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12">
						<h2 class="page-title">
							My Hostel Hub
							<span class="live-badge"><span class="live-dot"></span> LIVE <span id="serverTime">--</span></span>
						</h2>
						<p style="opacity:.8;margin-top:-8px;" id="welcomeText">Welcome</p>

						<div class="row neon-grid">
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-cyan">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-bed"></i></div>
										<div class="card-label">My Room</div>
										<div class="card-value" data-stat="roomno">--</div>
										<div class="card-sub">Allotted hostel room</div>
									</div>
									<a class="card-link" href="room-details.php">Room Details <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-lime">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-percent"></i></div>
										<div class="card-label">Attendance %</div>
										<div class="card-value"><span data-stat="att_pct">0</span>%</div>
										<div class="card-sub">This month · <span data-stat="att_total">0</span> days</div>
									</div>
									<a class="card-link" href="my-attendance.php">My Attendance <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-orange">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-exclamation-circle"></i></div>
										<div class="card-label">My Complaints</div>
										<div class="card-value" data-stat="complaints_total">0</div>
										<div class="card-sub">Open/In-process: <span data-stat="complaints_open">0</span></div>
									</div>
									<a class="card-link" href="my-complaints.php">View <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-pink">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-sign-out"></i></div>
										<div class="card-label">Pending Outpass</div>
										<div class="card-value" data-stat="out_pending">0</div>
										<div class="card-sub">Approved <span data-stat="out_approved">0</span> / Rejected <span data-stat="out_rejected">0</span></div>
									</div>
									<a class="card-link" href="my-outpasses.php">Outpasses <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-violet">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-calendar-check-o"></i></div>
										<div class="card-label">Today Status</div>
										<div class="card-value" style="font-size:22px;" data-stat="today_status">--</div>
										<div class="card-sub">Today's attendance</div>
									</div>
									<a class="card-link" href="my-attendance.php">Details <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-blue">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-user"></i></div>
										<div class="card-label">Profile</div>
										<div class="card-value" style="font-size:20px;">Account</div>
										<div class="card-sub">Update personal info</div>
									</div>
									<a class="card-link" href="my-profile.php">My Profile <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-cyan">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-pencil-square-o"></i></div>
										<div class="card-label">Quick Action</div>
										<div class="card-value" style="font-size:20px;">Outpass</div>
										<div class="card-sub">Request leave pass</div>
									</div>
									<a class="card-link" href="apply-outpass.php">Apply Now <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-orange">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-commenting"></i></div>
										<div class="card-label">Feedback</div>
										<div class="card-value" style="font-size:20px;">Share</div>
										<div class="card-sub">Send hostel feedback</div>
									</div>
									<a class="card-link" href="feedback.php">Feedback <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
						</div>

						<div class="row" style="margin-top:10px;">
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">My Attendance Mix</div>
									<div class="panel-b"><canvas id="chartAttendance" height="180"></canvas></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">My Outpass Status</div>
									<div class="panel-b"><canvas id="chartOutpass" height="180"></canvas></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">My Calendar</div>
									<div class="panel-b">
										<div id="calTitle" style="margin-bottom:8px;font-weight:600;"></div>
										<div class="cal-grid" id="calGrid"></div>
										<div style="margin-top:10px;font-size:12px;opacity:.7;">Highlighted = attendance / outpass days</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">My Recent Complaints</div>
									<div class="panel-b"><ul class="neon-list" id="recentComplaints"></ul></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">My Recent Outpass</div>
									<div class="panel-b"><ul class="neon-list" id="recentOutpass"></ul></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">My Todo List</div>
									<div class="panel-b todo-wrap">
										<form class="todo-form" id="todoForm">
											<input type="text" id="todoInput" placeholder="Add personal task..." maxlength="200" required>
											<button type="submit">Add</button>
										</form>
										<div id="todoList"></div>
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
	<script src="js/bootstrap.min.js"></script>
	<script src="js/main.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
	<script>
	(function(){
		var chartAttendance, chartOutpass;
		var neonColors = ['#00f6ff', '#ff2bd6', '#b6ff2e', '#8b5cff'];

		function setStats(stats){
			Object.keys(stats).forEach(function(k){
				var els = document.querySelectorAll('[data-stat="'+k+'"]');
				els.forEach(function(el){ el.textContent = stats[k]; });
			});
			if(stats.server_time) document.getElementById('serverTime').textContent = stats.server_time;
		}

		function statusChip(status){
			if(!status || status==='') return '<span class="neon-chip chip-warn">New</span>';
			if(status==='Closed' || status==='Approved' || status==='Present') return '<span class="neon-chip chip-ok">'+status+'</span>';
			if(status==='Rejected' || status==='Absent') return '<span class="neon-chip chip-danger">'+status+'</span>';
			return '<span class="neon-chip chip-info">'+status+'</span>';
		}

		function renderLists(data){
			var cHtml = '';
			(data.recent_complaints || []).forEach(function(item){
				cHtml += '<li><span>#'+item.ComplainNumber+' · '+(item.complaintType||'')+'</span>'+ statusChip(item.complaintStatus) +'</li>';
			});
			document.getElementById('recentComplaints').innerHTML = cHtml || '<li>No complaints yet</li>';

			var oHtml = '';
			(data.recent_outpass || []).forEach(function(item){
				oHtml += '<li><span>#'+item.outpassNumber+' · '+(item.destination||'')+'<br><small>'+(item.leaveFrom||'')+'</small></span>'+ statusChip(item.status) +'</li>';
			});
			document.getElementById('recentOutpass').innerHTML = oHtml || '<li>No outpass requests</li>';
		}

		function renderCalendar(cal){
			var monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
			document.getElementById('calTitle').textContent = monthNames[cal.month-1] + ' ' + cal.year;
			var firstDay = new Date(cal.year, cal.month-1, 1).getDay();
			var daysInMonth = new Date(cal.year, cal.month, 0).getDate();
			var html = '';
			['Su','Mo','Tu','We','Th','Fr','Sa'].forEach(function(d){ html += '<div class="cal-head">'+d+'</div>'; });
			for(var i=0;i<firstDay;i++) html += '<div class="cal-day muted"></div>';
			var events = cal.events || [];
			for(var d=1; d<=daysInMonth; d++){
				var cls = 'cal-day';
				if(d === cal.today) cls += ' today';
				if(events.indexOf(d) !== -1) cls += ' has-event';
				html += '<div class="'+cls+'">'+d+'</div>';
			}
			document.getElementById('calGrid').innerHTML = html;
		}

		function upsertChart(existing, canvas, labels, values, colors){
			if(existing){
				existing.data.labels = labels;
				existing.data.datasets[0].data = values;
				existing.update('none');
				return existing;
			}
			return new Chart(canvas, {
				type: 'doughnut',
				data: { labels: labels, datasets: [{ data: values, backgroundColor: colors, borderWidth: 0 }] },
				options: {
					responsive: true,
					plugins: { legend: { labels: { color: '#dce7ff' } } }
				}
			});
		}

		function refreshDashboard(){
			$.getJSON('ajax-dashboard.php', function(data){
				if(!data || !data.ok) return;
				if(data.profile && data.profile.name){
					document.getElementById('welcomeText').textContent = 'Welcome, ' + data.profile.name + (data.profile.regNo ? ' · ' + data.profile.regNo : '');
				}
				setStats(data.stats);
				renderLists(data);
				renderCalendar(data.calendar);

				var a = data.charts.attendance;
				chartAttendance = upsertChart(chartAttendance, document.getElementById('chartAttendance'),
					['Present','Absent','Leave','Half Day'], [a.present, a.absent, a.leave, a.half], neonColors);

				var o = data.charts.outpass;
				chartOutpass = upsertChart(chartOutpass, document.getElementById('chartOutpass'),
					['Pending','Approved','Rejected'], [o.pending, o.approved, o.rejected], ['#ff9f1c','#b6ff2e','#ff2bd6']);
			});
		}

		function loadTodos(){
			$.getJSON('ajax-dashboard.php', {action:'todos'}, function(data){
				if(!data.ok) return;
				var html = '';
				(data.todos || []).forEach(function(t){
					html += '<div class="todo-item '+(t.isDone==1?'done':'')+'" data-id="'+t.id+'">'+
						'<input type="checkbox" class="todo-check" '+(t.isDone==1?'checked':'')+'>'+
						'<span>'+$('<div>').text(t.task).html()+'</span>'+
						'<button type="button" class="del-btn">Del</button></div>';
				});
				$('#todoList').html(html || '<div style="opacity:.6">No tasks yet</div>');
			});
		}

		$('#todoForm').on('submit', function(e){
			e.preventDefault();
			var task = $.trim($('#todoInput').val());
			if(!task) return;
			$.post('ajax-dashboard.php', {action:'todo_add', task:task}, function(){
				$('#todoInput').val('');
				loadTodos();
			}, 'json');
		});
		$('#todoList').on('change', '.todo-check', function(){
			$.post('ajax-dashboard.php', {action:'todo_toggle', id:$(this).closest('.todo-item').data('id')}, function(){ loadTodos(); }, 'json');
		});
		$('#todoList').on('click', '.del-btn', function(){
			$.post('ajax-dashboard.php', {action:'todo_delete', id:$(this).closest('.todo-item').data('id')}, function(){ loadTodos(); }, 'json');
		});

		refreshDashboard();
		loadTodos();
		setInterval(refreshDashboard, 15000);
	})();
	</script>
</body>
</html>
