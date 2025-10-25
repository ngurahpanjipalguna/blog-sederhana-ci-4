<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<style>
    .post-card {
        background: white;
        padding: 25px;
        margin-bottom: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    .post-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .post-card h2 {
        color: #35424a;
        margin-bottom: 10px;
    }
    .post-card h2 a {
        color: #35424a;
        text-decoration: none;
    }
    .post-card h2 a:hover {
        color: #e8491d;
    }
    .post-meta {
        color: #666;
        font-size: 14px;
        margin-bottom: 15px;
    }
    .post-content {
        color: #555;
        line-height: 1.8;
    }
    .post-actions {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }
    .btn {
        display: inline-block;
        padding: 8px 15px;
        margin-right: 10px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        transition: background 0.3s;
    }
    .btn-primary {
        background: #35424a;
        color: white;
    }
    .btn-primary:hover {
        background: #2c353d;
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
    .no-posts {
        text-align: center;
        padding: 50px;
        background: white;
        border-radius: 8px;
    }
</style>

<h1 style="margin-bottom: 30px; color: #35424a;">Semua Post</h1>

<?php if (empty($posts)): ?>
    <div class="no-posts">
        <h2>Belum ada post</h2>
        <?php if (session()->get('isLoggedIn') && session()->get('role') === 'admin'): ?>
            <p>Mulai dengan <a href="/blog/create">membuat post pertama</a></p>
        <?php else: ?>
            <p>Belum ada konten yang tersedia.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="post-card">
            <h2><a href="/blog/<?= esc($post['slug']) ?>"><?= esc($post['title']) ?></a></h2>
            <div class="post-meta">
                Oleh <?= esc($post['author']) ?> | <?= date('d M Y H:i', strtotime($post['created_at'])) ?>
            </div>
            <div class="post-content">
                <?= esc(substr($post['content'], 0, 200)) ?><?= strlen($post['content']) > 200 ? '...' : '' ?>
            </div>
            <div class="post-actions">
                <a href="/blog/<?= esc($post['slug']) ?>" class="btn btn-primary">Baca Selengkapnya</a>
                <?php if (session()->get('isLoggedIn') && session()->get('role') === 'admin'): ?>
                    <a href="/blog/edit/<?= $post['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="/blog/delete/<?= $post['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus post ini?')">Hapus</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>
