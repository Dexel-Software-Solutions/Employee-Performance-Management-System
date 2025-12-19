<?php
// Session Demo Page
require_once 'session_init.php';

// Initialize session data if not set
if (!isset($_SESSION['demo_started'])) {
    $_SESSION['demo_started'] = date('Y-m-d H:i:s');
    $_SESSION['visit_count'] = 1;
} else {
    $_SESSION['visit_count']++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3><i class="fas fa-cookie-bite me-2"></i>Session Demo</h3>
                    </div>
                    <div class="card-body">
                        <h4>Session Status</h4>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Sessions are working properly!
                        </div>
                        
                        <h5>Session Information</h5>
                        <table class="table table-striped">
                            <tr>
                                <td><strong>Session ID:</strong></td>
                                <td><?php echo session_id(); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Session Started:</strong></td>
                                <td><?php echo $_SESSION['demo_started']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Visit Count:</strong></td>
                                <td><?php echo $_SESSION['visit_count']; ?></td>
                            </tr>
                        </table>
                        
                        <h5>Current Session Data</h5>
                        <div class="bg-light p-3 rounded">
                            <pre><?php print_r($_SESSION); ?></pre>
                        </div>
                        
                        <div class="mt-4">
                            <a href="session_demo.php" class="btn btn-primary">
                                <i class="fas fa-sync me-2"></i>Refresh Session Data
                            </a>
                            <a href="logout.php" class="btn btn-danger">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout & Clear Session
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>