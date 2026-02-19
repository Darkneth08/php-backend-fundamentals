<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP BACKEND FUNDAMENTALS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            color: white;
            font-size: 2.8rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            text-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
        }

        .header .subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            font-weight: 300;
        }

        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .activity-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .activity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.15);
            background: white;
        }

        .activity-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .activity-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            letter-spacing: -0.3px;
        }

        .activity-badge {
            background: #e2e8f0;
            color: #4a5568;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-left: auto;
        }

        .output {
            background: #f8fafd;
            border-radius: 16px;
            padding: 20px;
            font-family: 'SF Mono', 'Fira Code', monospace;
            font-size: 0.95rem;
            line-height: 1.8;
            color: #1e293b;
            border: 1px solid #e9eef2;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .output-line {
            display: block;
            padding: 4px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .output-line:last-child {
            border-bottom: none;
        }

        .value-tag {
            display: inline-block;
            background: #e9d8fd;
            color: #6b46c1;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            margin-left: 8px;
            font-weight: 500;
        }

        .status-active {
            color: #22543d;
            background: #c6f6d5;
            padding: 2px 10px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
            font-size: 0.85rem;
        }

        .status-blocked {
            color: #742a2a;
            background: #fed7d7;
            padding: 2px 10px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
            font-size: 0.85rem;
        }

        .access-allowed {
            color: #276749;
            font-weight: 600;
            background: #f0fff4;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
            border-left: 3px solid #48bb78;
        }

        .access-blocked {
            color: #9b2c2c;
            font-weight: 600;
            background: #fff5f5;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
            border-left: 3px solid #f56565;
        }

        .user-chip {
            display: inline-block;
            background: #4299e1;
            color: white;
            padding: 2px 10px;
            border-radius: 15px;
            font-size: 0.75rem;
            margin-left: 8px;
        }

        .admin-chip {
            background: #d53f8c;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .footer a {
            color: white;
            text-decoration: none;
            border-bottom: 1px dotted rgba(255, 255, 255, 0.3);
        }

        .footer a:hover {
            border-bottom-color: white;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .activities-grid {
                grid-template-columns: 1fr;
            }
            
            body {
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚡ PHP BACKEND FUNDAMENTALS</h1>
            <div class="subtitle">Quick Exploration</div>
        </div>

        <div class="activities-grid">
            <div class="activity-card">
                <div class="activity-header">
                    <div class="activity-icon">1</div>
                    <div class="activity-title">Server-Side Scripting</div>
                    <div class="activity-badge">5 mins</div>
                </div>
                <div class="output">
                    <?php
                    $fullName = "Kenneth Borja";
                    echo "<span class='output-line'>📌 Name: <strong>" . $fullName . "</strong></span>";
                    echo "<span class='output-line'>📅 Today is: <strong>" . date("F d, Y") . "</strong> <span class='value-tag'>" . date("l") . "</span></span>";
                    ?>
                </div>
            </div>

            <div class="activity-card">
                <div class="activity-header">
                    <div class="activity-icon">2</div>
                    <div class="activity-title">Variables & Expressions</div>
                    <div class="activity-badge">10 mins</div>
                </div>
                <div class="output">
                    <?php
                    $username = "admin";
                    $role = "admin";
                    $loginAttempts = 2;
                    
                    echo "<span class='output-line'>👤 Username: <strong>" . $username . "</strong> <span class='value-tag'>@" . $username . "</span></span>";
                    echo "<span class='output-line'>⚡ Role: <strong>" . $role . "</strong></span>";
                    echo "<span class='output-line'>🔄 Login Attempts: <strong>" . $loginAttempts . "</strong></span>";
                    
                    if ($loginAttempts < 3) {
                        echo "<span class='output-line'><span class='access-allowed'>✓ Access allowed</span></span>";
                    } else {
                        echo "<span class='output-line'><span class='access-blocked'>✗ Access blocked</span></span>";
                    }
                    ?>
                </div>
            </div>

            <div class="activity-card">
                <div class="activity-header">
                    <div class="activity-icon">3</div>
                    <div class="activity-title">Loop Iterations</div>
                    <div class="activity-badge">10 mins</div>
                </div>
                <div class="output">
                    <?php
                    for ($i = 1; $i <= 3; $i++) {
                        echo "<span class='output-line'>🔄 Login attempt #<strong>" . $i . "</strong></span>";
                    }
                    ?>
                </div>
            </div>

            <div class="activity-card">
                <div class="activity-header">
                    <div class="activity-icon">4</div>
                    <div class="activity-title">Associative Arrays</div>
                    <div class="activity-badge">10 mins</div>
                </div>
                <div class="output">
                    <?php
                    $user = [
                        "username" => "admin",
                        "role" => "admin",
                        "status" => "active"
                    ];
                    
                    echo "<span class='output-line'>👤 Username: <strong>" . $user["username"] . "</strong></span>";
                    echo "<span class='output-line'>⚡ Role: <strong>" . $user["role"] . "</strong> <span class='user-chip admin-chip'>admin</span></span>";
                    echo "<span class='output-line'>📊 Status: <span class='status-active'>● " . $user["status"] . "</span></span>";
                    ?>
                </div>
            </div>

            <div class="activity-card">
                <div class="activity-header">
                    <div class="activity-icon">5</div>
                    <div class="activity-title">Conditional Logic</div>
                    <div class="activity-badge">10 mins</div>
                </div>
                <div class="output">
                    <?php
                    if ($user["status"] == "active") {
                        echo "<span class='output-line'><span class='access-allowed'>✓ User can login</span> <span class='value-tag'>status: active</span></span>";
                    } else {
                        echo "<span class='output-line'><span class='access-blocked'>✗ User is blocked</span> <span class='value-tag'>status: " . $user["status"] . "</span></span>";
                    }
                    ?>
                </div>
            </div>

            <div class="activity-card">
                <div class="activity-header">
                    <div class="activity-icon">6</div>
                    <div class="activity-title">User Directory</div>
                    <div class="activity-badge">10 mins</div>
                </div>
                <div class="output">
                    <?php
                    $users = [
                        ["username" => "Kristine", "role" => "admin"],
                        ["username" => "Aliza", "role" => "user"],
                        ["username" => "Megan", "role" => "user"]
                    ];
                    
                    foreach ($users as $user) {
                        $roleClass = $user["role"] == "admin" ? "admin-chip" : "";
                        echo "<span class='output-line'>👥 User: <strong>" . $user["username"] . "</strong> <span class='user-chip " . $roleClass . "'>" . $user["role"] . "</span></span>";
                    }
                    ?>
                </div>
            </div>

            <div class="activity-card" style="grid-column: span 2; max-width: 600px; margin: 0 auto;">
                <div class="activity-header">
                    <div class="activity-icon">✨</div>
                    <div class="activity-title">Bonus: Role-Based Display</div>
                    <div class="activity-badge">5 mins</div>
                </div>
                <div class="output">
                    <?php
                    foreach ($users as $user) {
                        if ($user["role"] == "admin") {
                            echo "<span class='output-line'>👑 User: <strong>" . $user["username"] . "</strong> <span class='status-active'>ADMIN ACCESS</span></span>";
                        } else {
                            echo "<span class='output-line'>👤 User: <strong>" . $user["username"] . "</strong> <span class='value-tag'>USER</span></span>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>PHP Quick Exploration <?php echo date("F d, Y"); ?></p>
            <p style="font-size: 0.8rem; margin-top: 5px;">Interactive Learning Experience</p>
        </div>
    </div>
</body>
</html>