<?php
require_once 'session_check.php';
require_once 'connection.php';
$user = checkUserSession(2); // Supervisor role only
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Field Officer Progress - Supervisor</title>

    <link href="reso/css/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="reso/css/fontawesome/css/all.min.css" rel="stylesheet">

    <link href="styles.css" rel="stylesheet">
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
                <li><a href="supervisor-employee-progress.php" class="active">
                        <i class="fas fa-chart-line"></i>
                        <span>Field Officer Progress</span>
                    </a></li>
                <li><a href="supervisor-reports.php">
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
                        <i class="fas fa-arrow-left me-2"></i>Back To Dashboard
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
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                            <p class="user-role">Supervisor</p>
                        </div>
                        <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
                            alt="Profile" class="profile-img" id="profileToggle">
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="supervisor-profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="logout.php">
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
                            <i class="fas fa-chart-line text-primary me-2"></i>
                            Field Officer Progress
                        </h3>
                    </div>
                </div>

                <div class="row justify-content-center mb-4">
                    <div class="col-md-6">
                        <div class="btn-group w-100">
                            <button class="btn btn-primary progress-btn active" data-period="monthly">
                                <i class="fas fa-calendar-alt me-2"></i>Monthly Progress
                            </button>
                            <button class="btn btn-outline-success progress-btn" data-period="yearly">
                                <i class="fas fa-calendar me-2"></i>Yearly Progress
                            </button>
                            <button class="btn btn-outline-success progress-btn" data-period="competency">
                                <i class="fas fa-calendar me-2"></i>Competency Evaluation
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Monthly Progress View -->
                <div class="progress-view" id="monthly-view">
                    <div class="row">
                        <div class="col-12">
                            <div class="dashboard-card">
                                <h5 class="mb-4 text-center">
                                    <i class="fas fa-chart-line text-primary me-2"></i>
                                    Monthly Progress
                                </h5>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Month</th>
                                                <th>Percentage</th>
                                                <th>Comment</th>
                                            </tr>
                                        </thead>
                                        <tbody id="monthlyProgressTable">
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        <div class="spinner-border text-primary" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <span class="ms-2">Loading monthly progress...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Yearly Progress View -->
                <div class="progress-view d-none" id="yearly-view">
                    <div class="row">
                        <div class="col-12">
                            <div class="dashboard-card">
                                <h5 class="mb-4 text-center">
                                    <i class="fas fa-chart-bar text-success me-2"></i>
                                    Yearly Progress
                                </h5>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Year</th>
                                                <th>Percentage</th>
                                                <th>Comment</th>
                                            </tr>
                                        </thead>
                                        <tbody id="yearlyProgressTable">
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        <div class="spinner-border text-primary" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <span class="ms-2">Loading yearly progress...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Competency Evaluation View -->
                <div class="progress-view d-none" id="competency-view">
                    <div class="row">
                        <div class="col-lg-8 mb-4">
                            <div class="dashboard-card">
                                <h5 class="mb-4">
                                    <i class="fas fa-star text-warning me-2"></i>
                                    Monthly Competency Evaluation
                                </h5>

                                <form id="competencyForm">
                                    <div class="mb-3">
                                        <label class="form-label">Employee Name</label>
                                        <select class="form-select" id="employeeSelect" required>
                                            <option value="">Select Employee...</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Select Month</label>
                                        <select class="form-select" id="monthSelect" required>
                                            <option value="">Select Month...</option>
                                            <?php
                                            // Generate month options for the last 12 months
                                            for ($i = 0; $i < 12; $i++) {
                                                $month = date('Y-m', strtotime("-$i months"));
                                                $monthName = date('F Y', strtotime("-$i months"));
                                                echo "<option value='$month'>$monthName</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="competency-list">
                                        <div class="competency-item d-flex justify-content-between align-items-center mb-3">
                                            <span>Frugality on resources use</span>
                                            <select class="form-select competency-score" name="frugality" style="width: 100px;">
                                                <option value="">Score</option>
                                                <?php for($i = 0; $i <= 20; $i++) echo "<option value='$i'>$i</option>"; ?>
                                            </select>
                                        </div>

                                        <div class="competency-item d-flex justify-content-between align-items-center mb-3">
                                            <span>Productivity</span>
                                            <select class="form-select competency-score" name="productivity" style="width: 100px;">
                                                <option value="">Score</option>
                                                <?php for($i = 0; $i <= 20; $i++) echo "<option value='$i'>$i</option>"; ?>
                                            </select>
                                        </div>

                                        <div class="competency-item d-flex justify-content-between align-items-center mb-3">
                                            <span>Creativity</span>
                                            <select class="form-select competency-score" name="creativity" style="width: 100px;">
                                                <option value="">Score</option>
                                                <?php for($i = 0; $i <= 20; $i++) echo "<option value='$i'>$i</option>"; ?>
                                            </select>
                                        </div>

                                        <div class="competency-item d-flex justify-content-between align-items-center mb-3">
                                            <span>Responsibility</span>
                                            <select class="form-select competency-score" name="responsibility" style="width: 100px;">
                                                <option value="">Score</option>
                                                <?php for($i = 0; $i <= 20; $i++) echo "<option value='$i'>$i</option>"; ?>
                                            </select>
                                        </div>

                                        <div class="competency-item d-flex justify-content-between align-items-center mb-3">
                                            <span>Team work</span>
                                            <select class="form-select competency-score" name="teamwork" style="width: 100px;">
                                                <option value="">Score</option>
                                                <?php for($i = 0; $i <= 20; $i++) echo "<option value='$i'>$i</option>"; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-primary" id="submitBtn">
                                            <i class="fas fa-save me-2"></i>Submit Evaluation
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-4">
                            <div class="dashboard-card">
                                <h5 class="mb-4">
                                    <i class="fas fa-list text-info me-2"></i>
                                    This Month's Evaluations
                                </h5>
                                <div id="evaluationsList">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-spinner fa-spin"></i>
                                        <p>Loading evaluations...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Support Button -->
    <button class="support-btn support-btn-with-text" title="Contact Support">
        <i class="fas fa-headset"></i>
        <span class="btn-text">SUP</span>
    </button>

    <script src="reso/js/bootstrap/js/bootstrap.min.js"></script>
    <script src="script.js"></script>
    <script>
        // Progress view switching
        document.querySelectorAll('.progress-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const period = this.getAttribute('data-period');

                // Hide all views
                document.querySelectorAll('.progress-view').forEach(view => {
                    view.classList.add('d-none');
                });

                // Show selected view
                let viewId = period + '-view';
                if (period === 'competency') {
                    viewId = 'competency-view';
                }
                document.getElementById(viewId).classList.remove('d-none');

                // Update button states
                document.querySelectorAll('.progress-btn').forEach(b => {
                    b.classList.remove('btn-primary', 'btn-success');
                    b.classList.add('btn-outline-primary', 'btn-outline-success');
                });

                // Highlight active button
                this.classList.remove('btn-outline-primary', 'btn-outline-success');
                if (period === 'monthly') {
                    this.classList.add('btn-primary');
                } else {
                    this.classList.add('btn-success');
                }
                
                // Load competency data if competency view
                if (period === 'competency') {
                    loadEmployees();
                    loadEvaluations();
                }
                
                // Load progress data if monthly/yearly view
                if (period === 'monthly') {
                    loadMonthlyProgress();
                } else if (period === 'yearly') {
                    loadYearlyProgress();
                }
            });
        });
        
        // Load available employees for evaluation
        async function loadEmployees() {
            try {
                const response = await fetch('competency_evaluation.php?action=get_employees');
                const result = await response.json();
                
                const select = document.getElementById('employeeSelect');
                select.innerHTML = '<option value="">Select Employee...</option>';
                
                if (result.success && result.employees.length > 0) {
                    result.employees.forEach(emp => {
                        select.innerHTML += `<option value="${emp.id}">${emp.name}</option>`;
                    });
                } else {
                    select.innerHTML += '<option disabled>All employees evaluated this month</option>';
                }
            } catch (error) {
                console.error('Error loading employees:', error);
            }
        }
        
        // Load current month evaluations
        async function loadEvaluations() {
            try {
                const response = await fetch('competency_evaluation.php?action=get_evaluations');
                const result = await response.json();
                
                const container = document.getElementById('evaluationsList');
                
                if (result.success && result.evaluations.length > 0) {
                    container.innerHTML = result.evaluations.map(eval => `
                        <div class="card mb-2">
                            <div class="card-body p-2">
                                <h6 class="card-title mb-1">${eval.employee_name}</h6>
                                <p class="card-text small mb-1">Total: ${eval.total_marks}/100</p>
                                <div class="small text-muted">
                                    F:${eval.frugality} P:${eval.productivity} C:${eval.creativity} R:${eval.responsibility} T:${eval.teamwork}
                                </div>
                                <small class="text-muted">${new Date(eval.evaluation_date).toLocaleDateString()}</small>
                            </div>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = '<p class="text-muted">No evaluations this month</p>';
                }
            } catch (error) {
                console.error('Error loading evaluations:', error);
                document.getElementById('evaluationsList').innerHTML = '<p class="text-danger">Error loading evaluations</p>';
            }
        }
        
        // Handle competency form submission
        document.getElementById('competencyForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const employeeId = document.getElementById('employeeSelect').value;
            if (!employeeId) {
                alert('Please select an employee');
                return;
            }
            
            // Get individual scores
            const frugality = document.querySelector('select[name="frugality"]').value;
            const productivity = document.querySelector('select[name="productivity"]').value;
            const creativity = document.querySelector('select[name="creativity"]').value;
            const responsibility = document.querySelector('select[name="responsibility"]').value;
            const teamwork = document.querySelector('select[name="teamwork"]').value;
            
            // Get selected month
            const selectedMonth = document.getElementById('monthSelect').value;
            
            // Validate all scores are filled
            if (!frugality || !productivity || !creativity || !responsibility || !teamwork || !selectedMonth) {
                alert('Please select a month and fill all competency scores');
                return;
            }
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            
            try {
                const formData = new FormData();
                formData.append('action', 'submit_evaluation');
                formData.append('employee_id', employeeId);
                formData.append('month', selectedMonth);
                formData.append('frugality', frugality);
                formData.append('productivity', productivity);
                formData.append('creativity', creativity);
                formData.append('responsibility', responsibility);
                formData.append('teamwork', teamwork);
                formData.append('evaluator_id', 1); // Default supervisor ID
                
                const response = await fetch('competency_evaluation.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Evaluation submitted successfully!');
                    document.getElementById('competencyForm').reset();
                    loadEmployees(); // Refresh employee list
                    loadEvaluations(); // Refresh evaluations list
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error submitting evaluation: ' + error.message);
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Submit Evaluation';
            }
        });
        
        // Load monthly progress data
        async function loadMonthlyProgress() {
            try {
                const response = await fetch('api_progress_data.php?action=monthly_progress');
                const result = await response.json();
                
                const tableBody = document.getElementById('monthlyProgressTable');
                
                if (result.success && result.data && result.data.length > 0) {
                    let html = '';
                    result.data.forEach(progress => {
                        // Determine status based on percentage
                        let statusClass = '';
                        let statusText = '';
                        if (progress.percentage >= 80) {
                            statusClass = 'text-success';
                            statusText = 'Excellent';
                        } else if (progress.percentage >= 60) {
                            statusClass = 'text-info';
                            statusText = 'Good';
                        } else if (progress.percentage >= 40) {
                            statusClass = 'text-warning';
                            statusText = 'Average';
                        } else {
                            statusClass = 'text-danger';
                            statusText = 'Poor';
                        }
                        
                        html += `
                            <tr>
                                <td>${progress.name}</td>
                                <td>${progress.month}</td>
                                <td><span class="${statusClass}">${progress.percentage}%</span> (${statusText})</td>
                                <td>${progress.comment || ''}</td>
                            </tr>
                        `;
                    });
                    tableBody.innerHTML = html;
                } else {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center">No monthly progress data found.</td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Error loading monthly progress:', error);
                document.getElementById('monthlyProgressTable').innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-danger">Error loading monthly progress data.</td>
                    </tr>
                `;
            }
        }
        
        // Load yearly progress data
        async function loadYearlyProgress() {
            try {
                const response = await fetch('api_progress_data.php?action=yearly_progress');
                const result = await response.json();
                
                const tableBody = document.getElementById('yearlyProgressTable');
                
                if (result.success && result.data && result.data.length > 0) {
                    let html = '';
                    result.data.forEach(progress => {
                        // Determine status based on percentage
                        let statusClass = '';
                        let statusText = '';
                        if (progress.percentage >= 80) {
                            statusClass = 'text-success';
                            statusText = 'Excellent';
                        } else if (progress.percentage >= 60) {
                            statusClass = 'text-info';
                            statusText = 'Good';
                        } else if (progress.percentage >= 40) {
                            statusClass = 'text-warning';
                            statusText = 'Average';
                        } else {
                            statusClass = 'text-danger';
                            statusText = 'Poor';
                        }
                        
                        html += `
                            <tr>
                                <td>${progress.name}</td>
                                <td>${progress.year}</td>
                                <td><span class="${statusClass}">${progress.percentage}%</span> (${statusText})</td>
                                <td>${progress.comment || ''}</td>
                            </tr>
                        `;
                    });
                    tableBody.innerHTML = html;
                } else {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center">No yearly progress data found.</td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Error loading yearly progress:', error);
                document.getElementById('yearlyProgressTable').innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-danger">Error loading yearly progress data.</td>
                    </tr>
                `;
            }
        }
    </script>
</body>

</html>