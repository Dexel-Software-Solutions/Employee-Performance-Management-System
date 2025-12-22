<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Supervisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/styles.css" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="#" class="logo">
                    <i class="fas fa-user-tie me-2"></i>
                    <span>Supervisor Panel</span>
                </a>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <ul class="sidebar-nav">
                <li><a href="supervisor-dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="supervisor-employee-tasks.php">
                    <i class="fas fa-tasks"></i>
                    <span>Employee Tasks</span>
                </a></li>
                <li><a href="supervisor-employee-progress.php">
                    <i class="fas fa-chart-line"></i>
                    <span>Employee Progress</span>
                </a></li>
                <li><a href="supervisor-reports.php" class="active">
                    <i class="fas fa-file-alt"></i>
                    <span>Reports</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <nav class="top-nav">

                <div class="nav-left container-fluid" style=" display:flex; align-items: center;">
                
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="supervisor-dashboard.php" class="btn btn-link text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>

                <div class="nav-right">
                    <!-- <span class="nav-time" id="currentTime"></span> -->
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">7</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name">Michael</p>
                            <p class="user-role">Supervisor</p>
                        </div>
                        <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1" 
                             alt="Profile" class="profile-img" id="profileToggle">
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="supervisor-profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="index.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

             <!--  -->
            <!-- Date/Time -->
            <div class="row mb-5" style="border: none; box-shadow: none; background-color: rgba(0, 0, 0, 0); ">
                

                <div class="align-items-center justify-content-center d-flex" 
                    style="width: 250px; box-shadow:  0 4px 6px -2px rgba(0, 0, 0, 0.3); background-color: rgb(255, 255, 255);
                    border-bottom-left-radius: 10px; 
                    top: 85px; right: 0; position: absolute;">

                    <span class="nav-time" id="currentTime"></span>

                </div> 
            </div>
            <!--  -->

            <!-- Content -->
            <div class="content">
                <div class="row">
                    <div class="col-12 mb-4">
                        <h3 class="text-center">
                            <i class="fas fa-file-alt text-primary me-2"></i>
                            Reports
                        </h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-users text-primary me-2"></i>
                                Employee Details
                            </h5>
                            
                            <form class="report-form">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">From Date</label>
                                        <input type="date" class="form-control" id="empFromDate">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">To Date</label>
                                        <input type="date" class="form-control" id="empToDate">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">File Format</label>
                                    <select class="form-select" id="empFileFormat">
                                        <option value="excel">Excel (.xlsx)</option>
                                        <option value="pdf">PDF (.pdf)</option>
                                        <option value="csv">CSV (.csv)</option>
                                    </select>
                                </div>
                                
                                <div class="text-center">
                                    <button type="button" class="btn btn-success" onclick="downloadEmployeeReport()">
                                        <i class="fas fa-download me-2"></i>Download Report
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-line text-success me-2"></i>
                                Employee Progress Report
                            </h5>
                            
                            <form class="report-form">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">From Date</label>
                                        <input type="date" class="form-control" id="progFromDate">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">To Date</label>
                                        <input type="date" class="form-control" id="progToDate">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">File Format</label>
                                    <select class="form-select" id="progFileFormat">
                                        <option value="excel">Excel (.xlsx)</option>
                                        <option value="pdf">PDF (.pdf)</option>
                                        <option value="csv">CSV (.csv)</option>
                                    </select>
                                </div>
                                
                                <div class="text-center">
                                    <button type="button" class="btn btn-success" onclick="downloadProgressReport()">
                                        <i class="fas fa-download me-2"></i>Download Report
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Report Preview -->
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-eye text-info me-2"></i>
                                Report Preview
                            </h5>
                            
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Employee Name</th>
                                            <th>Department</th>
                                            <th>Total Tasks</th>
                                            <th>Completed</th>
                                            <th>Pending</th>
                                            <th>Average Rating</th>
                                            <th>Progress %</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&dpr=1" 
                                                         alt="Sarah" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                                    Sarah Johnson
                                                </div>
                                            </td>
                                            <td>IT Department</td>
                                            <td>15</td>
                                            <td>12</td>
                                            <td>3</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-1">8.5</span>
                                                    <div class="star-rating-small">
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star-half-alt text-warning"></i>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-success" style="width: 85%">85%</div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-success">Excellent</span></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&dpr=1" 
                                                         alt="John" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                                    John Smith
                                                </div>
                                            </td>
                                            <td>IT Department</td>
                                            <td>12</td>
                                            <td>9</td>
                                            <td>3</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-1">7.2</span>
                                                    <div class="star-rating-small">
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="far fa-star text-warning"></i>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-info" style="width: 72%">72%</div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-info">Good</span></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&dpr=1" 
                                                         alt="Emily" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                                    Emily Davis
                                                </div>
                                            </td>
                                            <td>HR Department</td>
                                            <td>10</td>
                                            <td>6</td>
                                            <td>4</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-1">6.5</span>
                                                    <div class="star-rating-small">
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="far fa-star text-warning"></i>
                                                        <i class="far fa-star text-warning"></i>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-warning" style="width: 65%">65%</div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-warning">Needs Improvement</span></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&dpr=1" 
                                                         alt="David" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                                    David Brown
                                                </div>
                                            </td>
                                            <td>Operations</td>
                                            <td>14</td>
                                            <td>11</td>
                                            <td>3</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-1">7.8</span>
                                                    <div class="star-rating-small">
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="fas fa-star text-warning"></i>
                                                        <i class="far fa-star text-warning"></i>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-primary" style="width: 78%">78%</div>
                                                </div>
                                            </td>
                                            <td><span class="badge bg-primary">Good</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Button -->
    <button class="support-btn" title="Contact Support">
        <i class="fas fa-headset"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function downloadEmployeeReport() {
            const fromDate = document.getElementById('empFromDate').value;
            const toDate = document.getElementById('empToDate').value;
            const format = document.getElementById('empFileFormat').value;
            
            if (!fromDate || !toDate) {
                alert('Please fill dates');
                return;
            }
            
            if (fromDate > toDate) {
                alert('From date cannot be later than To date');
                return;
            }
            
            const btn = event.target;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Downloading...';
            
            let url = 'supervisor_export.php?type=employees&format=' + format;
            url += '&from_date=' + fromDate + '&to_date=' + toDate;
            
            window.open(url, '_blank');
            
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-download me-2"></i>Download Report';
            }, 2000);
        }
        
        function downloadProgressReport() {
            const fromDate = document.getElementById('progFromDate').value;
            const toDate = document.getElementById('progToDate').value;
            const format = document.getElementById('progFileFormat').value;
            
            if (!fromDate || !toDate) {
                alert('Please fill dates');
                return;
            }
            
            if (fromDate > toDate) {
                alert('From date cannot be later than To date');
                return;
            }
            
            const btn = event.target;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Downloading...';
            
            let url = 'supervisor_export.php?type=progress&format=' + format;
            url += '&from_date=' + fromDate + '&to_date=' + toDate;
            
            window.open(url, '_blank');
            
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-download me-2"></i>Download Report';
            }, 2000);
        }
        
        function updateReportPreview() {
            const fromDate = document.getElementById('empFromDate').value || document.getElementById('progFromDate').value;
            const toDate = document.getElementById('empToDate').value || document.getElementById('progToDate').value;
            
            if (fromDate && toDate && fromDate > toDate) {
                showError('From date cannot be later than To date');
                return;
            }
            
            const tbody = document.querySelector('.table tbody');
            tbody.innerHTML = '<tr><td colspan="8" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
            
            let url = 'supervisor_report_data.php?type=progress';
            if (fromDate) url += '&from_date=' + fromDate;
            if (toDate) url += '&to_date=' + toDate;
            
            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        updatePreviewTable(data.data);
                    } else {
                        showError(data.message || 'Failed to load report data');
                        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">No data available</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('Failed to load report data. Please try again.');
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error loading data</td></tr>';
                });
        }
        
        function showError(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-dismissible fade show';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            const container = document.querySelector('.content');
            container.insertBefore(alertDiv, container.firstChild);
            
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
        }
        
        function updatePreviewTable(data) {
            const tbody = document.querySelector('.table tbody');
            tbody.innerHTML = '';
            
            data.forEach(row => {
                const progress = row.progress || 0;
                let statusClass = 'bg-secondary';
                if (progress >= 80) statusClass = 'bg-success';
                else if (progress >= 60) statusClass = 'bg-info';
                else if (progress >= 40) statusClass = 'bg-warning';
                else statusClass = 'bg-danger';
                
                tbody.innerHTML += `
                    <tr>
                        <td>${row.name}</td>
                        <td>${row.department}</td>
                        <td>${row.total_tasks}</td>
                        <td>${row.completed_tasks}</td>
                        <td>${row.pending_tasks}</td>
                        <td>${row.avg_rating.toFixed(1)}</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar ${statusClass.replace('bg-', 'bg-')}" style="width: ${progress}%">${progress}%</div>
                            </div>
                        </td>
                        <td><span class="badge ${statusClass}">${row.status}</span></td>
                    </tr>
                `;
            });
        }
        
        // Auto-update preview when dates change
        document.getElementById('empFromDate').addEventListener('change', updateReportPreview);
        document.getElementById('empToDate').addEventListener('change', updateReportPreview);
        document.getElementById('progFromDate').addEventListener('change', updateReportPreview);
        document.getElementById('progToDate').addEventListener('change', updateReportPreview);
        
        // Load initial data
        updateReportPreview();
    </script>
    
    <?php include 'footer.php'; ?>
</body>
</html>