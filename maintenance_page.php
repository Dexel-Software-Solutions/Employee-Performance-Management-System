<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Maintenance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            font-family: 'Arial', sans-serif;
        }
        .maintenance-card { 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            max-width: 500px;
        }
        .maintenance-icon {
            font-size: 4rem;
            color: #ffc107;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="maintenance-card p-5 text-center">
                    <div class="maintenance-icon mb-4">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h1 class="mb-4">System Under Maintenance</h1>
                    <p class="lead mb-4"><?php echo htmlspecialchars($message ?? 'System is under maintenance. Please try again later.'); ?></p>
                    <div class="mb-4">
                        <i class="fas fa-clock text-muted me-2"></i>
                        <span class="text-muted">We'll be back shortly</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>