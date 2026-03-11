<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Sidebar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(165deg, #2c3e50 0%, #3498db 100%);
            color: white;
            height: 100vh;
            position: fixed;
            overflow-y: auto;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            padding: 20px 0;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-header h2 i {
            color: #3498db;
        }

        .sidebar-content {
            padding: 0 15px;
        }

        .sidebar-content a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            margin-bottom: 5px;
            border-radius: 5px;
        }

        .sidebar-content a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 3px solid #3498db;
            transform: translateX(5px);
        }

        .sidebar-content a i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card p {
            color: #7f8c8d;
            line-height: 1.6;
        }

        .card i {
            color: #3498db;
        }

        .stats {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ecf0f1;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #7f8c8d;
        }

        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class='sidebar'>
        <div class="sidebar-header">
            <h2><i class="fas fa-layer-group"></i> Categories</h2>
        </div>
        <div class="sidebar-content">
            <?php
                // Your exact PHP code - unchanged
                include('database.php');
                
                $sidebar_sql = "SELECT * FROM categories";
                
                $sidebar_query = mysqli_query($conn, $sidebar_sql);
                
                $sidebar = '';
                
                while($sidebar_items = mysqli_fetch_assoc($sidebar_query)){
                    $sidebar .= "<a href='category.php?category_id=$sidebar_items[id]'><i class='fas fa-folder'></i> $sidebar_items[name]</a>";
                }
                
                echo $sidebar;
            ?>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Dashboard Overview</h1>
            <div class="user-info">
                <div class="user-avatar">JD</div>
                <div>
                    <div style="font-weight: bold;">John Doe</div>
                    <div style="font-size: 0.8rem; color: #7f8c8d;">Administrator</div>
                </div>
            </div>
        </div>

        <div class="card-container">
            <div class="card">
                <h3><i class="fas fa-shopping-bag"></i> Total Products</h3>
                <p>Manage your product inventory and add new items to your catalog.</p>
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-value">216</div>
                        <div class="stat-label">Active</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">42</div>
                        <div class="stat-label">Categories</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-chart-line"></i> Sales Analytics</h3>
                <p>View your sales performance and track revenue growth over time.</p>
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-value">$12.4K</div>
                        <div class="stat-label">This Month</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">+18%</div>
                        <div class="stat-label">Growth</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-users"></i> Customer Insights</h3>
                <p>Understand your customer base and improve engagement strategies.</p>
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-value">1,248</div>
                        <div class="stat-label">Customers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">92%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>