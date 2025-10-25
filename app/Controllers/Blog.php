<?php

namespace App\Controllers;

use App\Models\PostModel;

class Blog extends BaseController
{
    protected $postModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
    }

    // Display all posts
    public function index()
    {
        $data['posts'] = $this->postModel->orderBy('created_at', 'DESC')->findAll();
        return view('blog/index', $data);
    }

    // Display single post
    public function show($slug)
    {
        $data['post'] = $this->postModel->where('slug', $slug)->first();
        
        if (!$data['post']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Post tidak ditemukan');
        }
        
        return view('blog/show', $data);
    }

    // Show create form
    public function create()
    {
        return view('blog/create');
    }

    // Store new post
    public function store()
    {
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'title' => 'required|min_length[3]',
            'content' => 'required|min_length[10]',
            'author' => 'required|min_length[3]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug = $this->postModel->generateSlug($title);

        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'author' => $this->request->getPost('author'),
        ];

        $this->postModel->insert($data);
        
        return redirect()->to('/blog')->with('success', 'Post berhasil dibuat!');
    }

    // Show edit form
    public function edit($id)
    {
        $data['post'] = $this->postModel->find($id);
        
        if (!$data['post']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Post tidak ditemukan');
        }
        
        return view('blog/edit', $data);
    }

    // Update post
    public function update($id)
    {
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'title' => 'required|min_length[3]',
            'content' => 'required|min_length[10]',
            'author' => 'required|min_length[3]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'author' => $this->request->getPost('author'),
        ];

        $this->postModel->update($id, $data);
        
        return redirect()->to('/blog')->with('success', 'Post berhasil diupdate!');
    }

    // Delete post
    public function delete($id)
    {
        $this->postModel->delete($id);
        return redirect()->to('/blog')->with('success', 'Post berhasil dihapus!');
    }
}
