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
	<title>Admin Dashboard</title>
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
							Admin Command Center
							<span class="live-badge"><span class="live-dot"></span> LIVE <span id="serverTime">--</span></span>
						</h2>

						<div class="row neon-grid">
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-cyan">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-users"></i></div>
										<div class="card-label">Students</div>
										<div class="card-value" data-stat="students">0</div>
										<div class="card-sub"><span data-stat="bookings">0</span> hostel bookings</div>
									</div>
									<a class="card-link" href="manage-students.php">Manage <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-violet">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-bed"></i></div>
										<div class="card-label">Rooms</div>
										<div class="card-value" data-stat="rooms">0</div>
										<div class="card-sub">Active hostel rooms</div>
									</div>
									<a class="card-link" href="manage-rooms.php">Rooms <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-lime">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-graduation-cap"></i></div>
										<div class="card-label">Courses</div>
										<div class="card-value" data-stat="courses">0</div>
										<div class="card-sub">Available programs</div>
									</div>
									<a class="card-link" href="manage-courses.php">Courses <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-pink">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-comments"></i></div>
										<div class="card-label">Feedback</div>
										<div class="card-value" data-stat="feedback">0</div>
										<div class="card-sub">Student feedbacks</div>
									</div>
									<a class="card-link" href="feedbacks.php">View <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>

							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-orange">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-exclamation-triangle"></i></div>
										<div class="card-label">Complaints</div>
										<div class="card-value" data-stat="complaints_total">0</div>
										<div class="card-sub">New: <span data-stat="complaints_new">0</span> | Process: <span data-stat="complaints_process">0</span></div>
									</div>
									<a class="card-link" href="all-complaints.php">Complaints <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-blue">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-sign-out"></i></div>
										<div class="card-label">Pending Outpass</div>
										<div class="card-value" data-stat="outpass_pending">0</div>
										<div class="card-sub">Approved <span data-stat="outpass_approved">0</span> / Rejected <span data-stat="outpass_rejected">0</span></div>
									</div>
									<a class="card-link" href="pending-outpasses.php">Outpass <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-cyan">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-check-circle"></i></div>
										<div class="card-label">Present Today</div>
										<div class="card-value" data-stat="att_present">0</div>
										<div class="card-sub">Marked: <span data-stat="att_marked">0</span></div>
									</div>
									<a class="card-link" href="mark-attendance.php">Attendance <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
							<div class="col-md-3 col-sm-6">
								<div class="neon-card neon-pink">
									<div class="card-body">
										<div class="card-icon"><i class="fa fa-user-times"></i></div>
										<div class="card-label">Absent / Leave</div>
										<div class="card-value"><span data-stat="att_absent">0</span>/<span data-stat="att_leave">0</span></div>
										<div class="card-sub">Half Day: <span data-stat="att_half">0</span></div>
									</div>
									<a class="card-link" href="attendance-report.php">Reports <i class="fa fa-arrow-right"></i></a>
								</div>
							</div>
						</div>

						<div class="row" style="margin-top:10px;">
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">Complaints Status</div>
									<div class="panel-b"><canvas id="chartComplaints" height="180"></canvas></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">Today Attendance Mix</div>
									<div class="panel-b"><canvas id="chartAttendance" height="180"></canvas></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">Outpass Overview</div>
									<div class="panel-b"><canvas id="chartOutpass" height="180"></canvas></div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-8">
								<div class="neon-panel">
									<div class="panel-h">Attendance Trend (Last 7 Days)</div>
									<div class="panel-b"><canvas id="chartTrend" height="110"></canvas></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">Hostel Calendar</div>
									<div class="panel-b">
										<div id="calTitle" style="margin-bottom:8px;font-weight:600;"></div>
										<div class="cal-grid" id="calGrid"></div>
										<div style="margin-top:10px;font-size:12px;opacity:.7;">Pink days = absent/leave/outpass events</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">Recent Complaints</div>
									<div class="panel-b"><ul class="neon-list" id="recentComplaints"></ul></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">Recent Outpass</div>
									<div class="panel-b"><ul class="neon-list" id="recentOutpass"></ul></div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="neon-panel">
									<div class="panel-h">Admin Todo List</div>
									<div class="panel-b todo-wrap">
										<form class="todo-form" id="todoForm">
											<input type="text" id="todoInput" placeholder="Add task..." maxlength="200" required>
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
		var chartComplaints, chartAttendance, chartOutpass, chartTrend;
		var neonColors = ['#00f6ff', '#ff2bd6', '#b6ff2e', '#8b5cff', '#ff9f1c', '#3d7bff'];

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
				cHtml += '<li><span>#'+item.ComplainNumber+' · '+ (item.complaintType||'') +'</span>'+ statusChip(item.complaintStatus) +'</li>';
			});
			document.getElementById('recentComplaints').innerHTML = cHtml || '<li>No complaints yet</li>';

			var oHtml = '';
			(data.recent_outpass || []).forEach(function(item){
				var name = ((item.firstName||'')+' '+(item.lastName||'')).trim();
				oHtml += '<li><span>#'+item.outpassNumber+' · '+name+'<br><small>'+(item.destination||'')+'</small></span>'+ statusChip(item.status) +'</li>';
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

		function upsertChart(existing, ctx, type, labels, values, colors){
			if(existing){
				existing.data.labels = labels;
				existing.data.datasets[0].data = values;
				existing.update('none');
				return existing;
			}
			return new Chart(ctx, {
				type: type,
				data: {
					labels: labels,
					datasets: [{
						data: values,
						backgroundColor: colors,
						borderColor: colors,
						borderWidth: type === 'line' ? 2 : 0,
						tension: 0.35,
						fill: type === 'line' ? false : true
					}]
				},
				options: {
					responsive: true,
					plugins: { legend: { labels: { color: '#dce7ff' } } },
					scales: type === 'doughnut' || type === 'pie' ? {} : {
						x: { ticks: { color: '#9fb3d9' }, grid: { color: 'rgba(255,255,255,0.05)' } },
						y: { ticks: { color: '#9fb3d9' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
					}
				}
			});
		}

		function upsertTrend(existing, labels, present, absent){
			var ctx = document.getElementById('chartTrend');
			if(existing){
				existing.data.labels = labels;
				existing.data.datasets[0].data = present;
				existing.data.datasets[1].data = absent;
				existing.update('none');
				return existing;
			}
			return new Chart(ctx, {
				type: 'line',
				data: {
					labels: labels,
					datasets: [
						{ label: 'Present', data: present, borderColor: '#00f6ff', backgroundColor: 'rgba(0,246,255,0.15)', tension: 0.35, fill: true },
						{ label: 'Absent', data: absent, borderColor: '#ff2bd6', backgroundColor: 'rgba(255,43,214,0.12)', tension: 0.35, fill: true }
					]
				},
				options: {
					responsive: true,
					plugins: { legend: { labels: { color: '#dce7ff' } } },
					scales: {
						x: { ticks: { color: '#9fb3d9' }, grid: { color: 'rgba(255,255,255,0.05)' } },
						y: { ticks: { color: '#9fb3d9' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
					}
				}
			});
		}

		function refreshDashboard(){
			$.getJSON('ajax-dashboard.php', function(data){
				if(!data || !data.ok) return;
				setStats(data.stats);
				renderLists(data);
				renderCalendar(data.calendar);

				var c = data.charts.complaints;
				chartComplaints = upsertChart(chartComplaints, document.getElementById('chartComplaints'), 'doughnut',
					['New','In Process','Closed'], [c.new, c.process, c.closed], ['#ff9f1c','#00f6ff','#b6ff2e']);

				var a = data.charts.attendance_today;
				chartAttendance = upsertChart(chartAttendance, document.getElementById('chartAttendance'), 'doughnut',
					['Present','Absent','Leave','Half Day'], [a.present, a.absent, a.leave, a.half], neonColors);

				var o = data.charts.outpass;
				chartOutpass = upsertChart(chartOutpass, document.getElementById('chartOutpass'), 'bar',
					['Pending','Approved','Rejected'], [o.pending, o.approved, o.rejected], ['#ff9f1c','#b6ff2e','#ff2bd6']);

				chartTrend = upsertTrend(chartTrend, data.charts.att_trend.labels, data.charts.att_trend.present, data.charts.att_trend.absent);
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
			var id = $(this).closest('.todo-item').data('id');
			$.post('ajax-dashboard.php', {action:'todo_toggle', id:id}, function(){ loadTodos(); }, 'json');
		});
		$('#todoList').on('click', '.del-btn', function(){
			var id = $(this).closest('.todo-item').data('id');
			$.post('ajax-dashboard.php', {action:'todo_delete', id:id}, function(){ loadTodos(); }, 'json');
		});

		refreshDashboard();
		loadTodos();
		setInterval(refreshDashboard, 15000);
	})();
	</script>
</body>
</html>
