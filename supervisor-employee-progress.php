<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Progress - Supervisor</title>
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
                <li><a href="supervisor-employee-progress.php" class="active">
                        <i class="fas fa-chart-line"></i>
                        <span>Employee Progress</span>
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
                            <i class="fas fa-chart-line text-primary me-2"></i>
                            Employee Progress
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
                            <button class="btn btn-outline-success progress-btn" data-period="">
                                <i class="fas fa-calendar me-2"></i>Competency Evaluation
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Monthly Progress View -->
                <div class="progress-view" id="monthly-view">
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="dashboard-card text-center">
                                <h5 class="mb-4">
                                    <i class="fas fa-chart-pie text-primary me-2"></i>
                                    Sarah Johnson - Monthly Progress
                                </h5>

                                <div class="progress-circle-container mb-4">
                                    <div class="progress-circle">
                                        <div class="progress-circle-inner">
                                            <i class="fas fa-user text-primary fa-2x mb-2"></i>
                                            <div class="progress-percentage">85%</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-success">
                                    <strong>Excellent Performance</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="dashboard-card text-center">
                                <h5 class="mb-4">
                                    <i class="fas fa-chart-pie text-success me-2"></i>
                                    John Smith - Monthly Progress
                                </h5>

                                <div class="progress-circle-container mb-4">
                                    <div class="progress-circle">
                                        <div class="progress-circle-inner">
                                            <i class="fas fa-user text-success fa-2x mb-2"></i>
                                            <div class="progress-percentage">72%</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <strong>Good Progress</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="dashboard-card text-center">
                                <h5 class="mb-4">
                                    <i class="fas fa-chart-pie text-warning me-2"></i>
                                    Emily Davis - Monthly Progress
                                </h5>

                                <div class="progress-circle-container mb-4">
                                    <div class="progress-circle">
                                        <div class="progress-circle-inner">
                                            <i class="fas fa-user text-warning fa-2x mb-2"></i>
                                            <div class="progress-percentage">65%</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-warning">
                                    <strong>Needs Improvement</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="dashboard-card text-center">
                                <h5 class="mb-4">
                                    <i class="fas fa-chart-pie text-info me-2"></i>
                                    David Brown - Monthly Progress
                                </h5>

                                <div class="progress-circle-container mb-4">
                                    <div class="progress-circle">
                                        <div class="progress-circle-inner">
                                            <i class="fas fa-user text-info fa-2x mb-2"></i>
                                            <div class="progress-percentage">78%</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <strong>Good Performance</strong>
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
                                    Team Yearly Progress Overview
                                </h5>

                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <div class="card text-center">
                                            <div class="card-body">
                                                <img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&dpr=1"
                                                    alt="Sarah" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;">
                                                <h6>Sarah Johnson</h6>
                                                <div class="progress mb-2" style="height: 120px; writing-mode: bt-lr;">
                                                    <div class="progress-bar bg-success" style="width: 88%"></div>
                                                </div>
                                                <strong class="text-success">88%</strong>
                                                <p class="small text-muted">Annual Average</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-4">
                                        <div class="card text-center">
                                            <div class="card-body">
                                                <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&dpr=1"
                                                    alt="John" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;">
                                                <h6>John Smith</h6>
                                                <div class="progress mb-2" style="height: 120px;">
                                                    <div class="progress-bar bg-info" style="width: 75%"></div>
                                                </div>
                                                <strong class="text-info">75%</strong>
                                                <p class="small text-muted">Annual Average</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-4">
                                        <div class="card text-center">
                                            <div class="card-body">
                                                <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&dpr=1"
                                                    alt="Emily" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;">
                                                <h6>Emily Davis</h6>
                                                <div class="progress mb-2" style="height: 120px;">
                                                    <div class="progress-bar bg-warning" style="width: 68%"></div>
                                                </div>
                                                <strong class="text-warning">68%</strong>
                                                <p class="small text-muted">Annual Average</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3 mb-4">
                                        <div class="card text-center">
                                            <div class="card-body">
                                                <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=80&h=80&dpr=1"
                                                    alt="David" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;">
                                                <h6>David Brown</h6>
                                                <div class="progress mb-2" style="height: 120px;">
                                                    <div class="progress-bar bg-primary" style="width: 82%"></div>
                                                </div>
                                                <strong class="text-primary">82%</strong>
                                                <p class="small text-muted">Annual Average</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h6 class="text-center mb-3">Monthly Breakdown</h6>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Employee</th>
                                                        <th>Jan</th>
                                                        <th>Feb</th>
                                                        <th>Mar</th>
                                                        <th>Apr</th>
                                                        <th>May</th>
                                                        <th>Jun</th>
                                                        <th>Jul</th>
                                                        <th>Aug</th>
                                                        <th>Sep</th>
                                                        <th>Oct</th>
                                                        <th>Nov</th>
                                                        <th>Dec</th>
                                                        <th>Average</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Sarah Johnson</strong></td>
                                                        <td><span class="badge bg-success">90%</span></td>
                                                        <td><span class="badge bg-success">85%</span></td>
                                                        <td><span class="badge bg-success">92%</span></td>
                                                        <td><span class="badge bg-success">88%</span></td>
                                                        <td><span class="badge bg-success">87%</span></td>
                                                        <td><span class="badge bg-success">89%</span></td>
                                                        <td><span class="badge bg-success">86%</span></td>
                                                        <td><span class="badge bg-success">91%</span></td>
                                                        <td><span class="badge bg-success">85%</span></td>
                                                        <td><span class="badge bg-success">88%</span></td>
                                                        <td><span class="badge bg-success">90%</span></td>
                                                        <td><span class="badge bg-success">85%</span></td>
                                                        <td><strong class="text-success">88%</strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>John Smith</strong></td>
                                                        <td><span class="badge bg-info">78%</span></td>
                                                        <td><span class="badge bg-info">72%</span></td>
                                                        <td><span class="badge bg-info">75%</span></td>
                                                        <td><span class="badge bg-info">77%</span></td>
                                                        <td><span class="badge bg-info">74%</span></td>
                                                        <td><span class="badge bg-info">76%</span></td>
                                                        <td><span class="badge bg-info">73%</span></td>
                                                        <td><span class="badge bg-info">78%</span></td>
                                                        <td><span class="badge bg-info">75%</span></td>
                                                        <td><span class="badge bg-info">74%</span></td>
                                                        <td><span class="badge bg-info">76%</span></td>
                                                        <td><span class="badge bg-info">72%</span></td>
                                                        <td><strong class="text-info">75%</strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Emily Davis</strong></td>
                                                        <td><span class="badge bg-warning">70%</span></td>
                                                        <td><span class="badge bg-warning">65%</span></td>
                                                        <td><span class="badge bg-warning">68%</span></td>
                                                        <td><span class="badge bg-warning">72%</span></td>
                                                        <td><span class="badge bg-warning">66%</span></td>
                                                        <td><span class="badge bg-warning">69%</span></td>
                                                        <td><span class="badge bg-warning">67%</span></td>
                                                        <td><span class="badge bg-warning">71%</span></td>
                                                        <td><span class="badge bg-warning">65%</span></td>
                                                        <td><span class="badge bg-warning">68%</span></td>
                                                        <td><span class="badge bg-warning">70%</span></td>
                                                        <td><span class="badge bg-warning">65%</span></td>
                                                        <td><strong class="text-warning">68%</strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>David Brown</strong></td>
                                                        <td><span class="badge bg-primary">85%</span></td>
                                                        <td><span class="badge bg-primary">80%</span></td>
                                                        <td><span class="badge bg-primary">82%</span></td>
                                                        <td><span class="badge bg-primary">84%</span></td>
                                                        <td><span class="badge bg-primary">81%</span></td>
                                                        <td><span class="badge bg-primary">83%</span></td>
                                                        <td><span class="badge bg-primary">80%</span></td>
                                                        <td><span class="badge bg-primary">85%</span></td>
                                                        <td><span class="badge bg-primary">78%</span></td>
                                                        <td><span class="badge bg-primary">82%</span></td>
                                                        <td><span class="badge bg-primary">84%</span></td>
                                                        <td><span class="badge bg-primary">80%</span></td>
                                                        <td><strong class="text-primary">82%</strong></td>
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
                <!-- Competency Evaluation View -->
                <div class="progress-view d-none" id="-view">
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
    <button class="support-btn" title="Contact Support">
        <i class="fas fa-headset"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
                document.getElementById(period + '-view').classList.remove('d-none');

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
                if (period === '') {
                    loadEmployees();
                    loadEvaluations();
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
            
            // Validate all scores are filled
            if (!frugality || !productivity || !creativity || !responsibility || !teamwork) {
                alert('Please fill all competency scores');
                return;
            }
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            
            try {
                const formData = new FormData();
                formData.append('action', 'submit_evaluation');
                formData.append('employee_id', employeeId);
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
    </script>
</body>

</html>