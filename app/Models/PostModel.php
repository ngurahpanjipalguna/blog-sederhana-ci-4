<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'slug', 'content', 'author'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Generate slug from title
    public function generateSlug($title)
    {
        $slug = url_title($title, '-', true);
        
        // Check if slug exists
        $count = $this->where('slug', $slug)->countAllResults();
        
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }
        
        return $slug;
    }
}
