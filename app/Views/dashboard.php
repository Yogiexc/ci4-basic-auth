<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CI4 Basic Auth</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .navbar {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .navbar h1 {
            color: #667eea;
            font-size: 24px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 800px;
            margin: 0 auto;
        }
        h2 { 
            color: #667eea; 
            margin-bottom: 20px; 
        }
        .user-info {
            background: #f7fafc;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            margin: 20px 0;
        }
        .user-info p {
            margin: 10px 0;
            color: #4a5568;
        }
        .user-info strong {
            color: #2d3748;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #e53e3e;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #c53030;
            transform: translateY(-2px);
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #68d391;
        }
        .welcome {
            font-size: 18px;
            color: #4a5568;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🔐 CI4 Basic Auth</h1>
        <a href="/logout" class="btn">Logout</a>
    </div>

    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <h2>Dashboard</h2>
        <p class="welcome">Selamat datang di halaman dashboard! 🎉</p>

        <div class="user-info">
            <h3 style="color: #667eea; margin-bottom: 15px;">👤 Informasi User</h3>
            <p><strong>Username:</strong> <?= esc($username) ?></p>
            <p><strong>Email:</strong> <?= esc($email) ?></p>
            <p><strong>Status:</strong> <span style="color: #48bb78;">✓ Authenticated</span></p>
        </div>

        <p style="color: #718096; margin-top: 30px;">
            Ini adalah halaman yang hanya bisa diakses oleh user yang sudah login. 
            Data user diambil dari session CI4.
        </p>
    </div>
</body>
</html>