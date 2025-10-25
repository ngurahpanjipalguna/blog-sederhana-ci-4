<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<style>
    .form-container {
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        max-width: 800px;
        margin: 0 auto;
    }
    .form-container h1 {
        color: #35424a;
        margin-bottom: 30px;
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
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        font-family: inherit;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #35424a;
    }
    .form-group textarea {
        min-height: 300px;
        resize: vertical;
    }
    .btn {
        display: inline-block;
        padding: 12px 30px;
        margin-right: 10px;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-primary {
        background: #35424a;
        color: white;
    }
    .btn-primary:hover {
        background: #2c353d;
    }
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
    .btn-secondary:hover {
        background: #5a6268;
    }
</style>

<div class="form-container">
    <h1>Edit Post</h1>
    
    <form action="/blog/update/<?= $post['id'] ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label for="title">Judul Post</label>
            <input type="text" id="title" name="title" value="<?= old('title', $post['title']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="author">Penulis</label>
            <input type="text" id="author" name="author" value="<?= old('author', $post['author']) ?>" required>
        </div>
        
        <div class="form-group">
            <label for="content">Konten</label>
            <textarea id="content" name="content" required><?= old('content', $post['content']) ?></textarea>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="/blog" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
