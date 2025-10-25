<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<style>
    .login-container {
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        max-width: 450px;
        margin: 50px auto;
    }
    .login-container h1 {
        color: #35424a;
        margin-bottom: 10px;
        text-align: center;
    }
    .login-subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
        font-size: 14px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 600;
    }
    .form-group input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }
    .form-group input:focus {
        outline: none;
        border-color: #35424a;
    }
    .btn-login {
        width: 100%;
        padding: 12px;
        background: #35424a;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-login:hover {
        background: #2c353d;
    }
    .back-link {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #35424a;
        text-decoration: none;
    }
    .back-link:hover {
        color: #e8491d;
    }
    .default-credentials {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 13px;
        border-left: 4px solid #35424a;
    }
    .default-credentials p {
        margin: 5px 0;
        color: #555;
    }
    .default-credentials strong {
        color: #333;
    }
</style>

<div class="login-container">
    <h1>Login Admin</h1>
    <p class="login-subtitle">Masuk untuk mengelola blog</p>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <div class="default-credentials">
        <p><strong>Default Admin:</strong></p>
        <p>Username: <strong>admin</strong></p>
        <p>Password: <strong>admin123</strong></p>
    </div>
    
    <form action="/auth/attemptLogin" method="post">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn-login">Login</button>
    </form>
    
    <a href="/blog" class="back-link">← Kembali ke Blog</a>
</div>

<?= $this->endSection() ?>
