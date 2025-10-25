<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<style>
    .post-detail {
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .post-detail h1 {
        color: #35424a;
        margin-bottom: 15px;
        font-size: 2.5em;
    }
    .post-meta {
        color: #666;
        font-size: 14px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #eee;
    }
    .post-content {
        color: #444;
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 30px;
        white-space: pre-line;
    }
    .back-link {
        display: inline-block;
        padding: 10px 20px;
        background: #35424a;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }
    .back-link:hover {
        background: #2c353d;
    }
    .post-actions {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    .btn {
        display: inline-block;
        padding: 10px 20px;
        margin-right: 10px;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }
    .btn-warning {
        background: #ffc107;
        color: #333;
    }
    .btn-warning:hover {
        background: #e0a800;
    }
    .btn-danger {
        background: #e8491d;
        color: white;
    }
    .btn-danger:hover {
        background: #d43f1a;
    }
</style>

<div class="post-detail">
    <h1><?= esc($post['title']) ?></h1>
    
    <div class="post-meta">
        Ditulis oleh <strong><?= esc($post['author']) ?></strong> pada <?= date('d F Y, H:i', strtotime($post['created_at'])) ?>
        <?php if ($post['updated_at'] != $post['created_at']): ?>
            <br>Terakhir diupdate: <?= date('d F Y, H:i', strtotime($post['updated_at'])) ?>
        <?php endif; ?>
    </div>
    
    <div class="post-content">
        <?= esc($post['content']) ?>
    </div>
    
    <div class="post-actions">
        <a href="/blog" class="back-link">← Kembali ke Daftar Post</a>
        <?php if (session()->get('isLoggedIn') && session()->get('role') === 'admin'): ?>
            <a href="/blog/edit/<?= $post['id'] ?>" class="btn btn-warning">Edit Post</a>
            <a href="/blog/delete/<?= $post['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus post ini?')">Hapus Post</a>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
