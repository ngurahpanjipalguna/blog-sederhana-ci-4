<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Blog Sederhana</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            background: #35424a;
            color: #ffffff;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        header h1 {
            text-align: center;
        }
        nav {
            text-align: center;
            margin-top: 15px;
        }
        nav a {
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        nav a:hover {
            background: #e8491d;
        }
        .user-info {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            color: #ddd;
        }
        .user-info strong {
            color: #ffffff;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            background: #35424a;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Blog Sederhana</h1>
            <nav>
                <a href="/blog">Home</a>
                <?php if (session()->get('isLoggedIn') && session()->get('role') === 'admin'): ?>
                    <a href="/blog/create">Buat Post Baru</a>
                <?php endif; ?>
                
                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="/auth/logout">Logout</a>
                <?php else: ?>
                    <a href="/auth/login">Login</a>
                <?php endif; ?>
            </nav>
            <?php if (session()->get('isLoggedIn')): ?>
                <div class="user-info">
                    Login sebagai: <strong><?= esc(session()->get('username')) ?></strong> 
                    (<?= esc(session()->get('role')) ?>)
                </div>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <footer>
        <p>&copy; 2025 Blog Sederhana. Built with CodeIgniter 4</p>
    </footer>
</body>
</html>
