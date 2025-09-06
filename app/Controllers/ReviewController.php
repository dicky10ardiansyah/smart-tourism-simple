<?php

namespace App\Controllers;

use App\Models\ReviewModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ReviewController extends BaseController
{
    protected $reviewModel;
    protected $userModel;
    protected $destinationModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->userModel = new \App\Models\UserModel();
        $this->destinationModel = new \App\Models\DestinationModel();
        helper(['form']);
    }

    // -------------------------
    // Admin Index
    // -------------------------
    public function indexAdmin()
    {
        $title = 'Manajemen Review';
        $search = $this->request->getGet('search');
        $perPage = 10;

        $currentUserId = session()->get('user_id');
        $currentUserRole = session()->get('user_role');

        $builder = $this->reviewModel
            ->select('reviews.*, users.name as user_name, destinations.name as destination_name')
            ->join('users', 'users.id = reviews.user_id')
            ->join('destinations', 'destinations.id = reviews.destination_id');

        if ($currentUserRole !== 'admin') {
            $builder->where('reviews.user_id', $currentUserId);
        }

        if ($search) {
            $builder->groupStart()
                ->like('users.name', $search)
                ->orLike('destinations.name', $search)
                ->orLike('comment', $search)
                ->groupEnd();
        }

        $data = [
            'title' => $title,
            'search' => $search,
            'reviews' => $builder->paginate($perPage, 'destination'), // gunakan nama grup 'destination'
            'pager' => $this->reviewModel->pager,
        ];

        return view('reviews/index', $data);
    }

    // -------------------------
    // Landing Page Index
    // -------------------------
    public function indexLanding()
    {
        $title = 'Review Pengguna';
        $data = [
            'title' => $title,
            'reviews' => $this->reviewModel
                ->select('reviews.*, users.name as user_name, destinations.name as destination_name')
                ->join('users', 'users.id = reviews.user_id')
                ->join('destinations', 'destinations.id = reviews.destination_id')
                ->paginate(5),
            'pager' => $this->reviewModel->pager
        ];

        return view('reviews/index_landing', $data);
    }

    // -------------------------
    // Create Form
    // -------------------------
    public function create()
    {
        $title = 'Tambah Review';
        $data = [
            'title' => $title,
            'destinations' => $this->destinationModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('reviews/create', $data);
    }

    // -------------------------
    // Store Review
    // -------------------------
    public function store()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'destination_id' => 'required|integer',
            'rating'         => 'required|integer|greater_than[0]|less_than_equal_to[5]',
            'comment'        => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $validation);
        }

        $this->reviewModel->insert([
            'user_id' => session()->get('id') ?? session()->get('user_id'),
            'destination_id' => $this->request->getPost('destination_id'),
            'rating'         => $this->request->getPost('rating'),
            'comment'        => $this->request->getPost('comment'),
        ]);

        return redirect()->to('/reviews')->with('success', 'Review berhasil ditambahkan');
    }

    // -------------------------
    // Edit Form
    // -------------------------
    public function edit($id)
    {
        $title = 'Edit Review';
        $review = $this->reviewModel->find($id);

        if (!$review) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Review tidak ditemukan");
        }

        $currentUserId = session()->get('user_id'); // GUNAKAN session yang benar
        $currentUserRole = session()->get('user_role');

        // 🔒 Cek hak akses
        if ($review['user_id'] != $currentUserId && $currentUserRole !== 'admin') {
            return redirect()->to('/reviews')->with('error', 'Anda tidak memiliki akses untuk mengedit review ini.');
        }

        $data = [
            'title' => $title,
            'review' => $review,
            'destinations' => $this->destinationModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('reviews/edit', $data);
    }

    // -------------------------
    // Update Review
    // -------------------------
    public function update($id)
    {
        $review = $this->reviewModel->find($id);

        if (!$review) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Review tidak ditemukan");
        }

        $currentUserId = session()->get('user_id');
        $currentUserRole = session()->get('user_role');

        // Cek apakah user adalah pemilik review atau admin
        if ($review['user_id'] != $currentUserId && $currentUserRole !== 'admin') {
            return redirect()->to('/reviews')
                ->with('error', 'Anda tidak memiliki akses untuk memperbarui review ini.');
        }

        $rules = [
            'destination_id' => 'required|integer',
            'rating'         => 'required|integer|greater_than[0]|less_than_equal_to[5]',
            'comment'        => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/reviews/edit/' . $id)
                ->withInput()
                ->with('validation', \Config\Services::validation());
        }

        $this->reviewModel->update($id, [
            'destination_id' => $this->request->getPost('destination_id'),
            'rating'         => $this->request->getPost('rating'),
            'comment'        => $this->request->getPost('comment'),
        ]);

        return redirect()->to('/reviews')
            ->with('success', 'Review berhasil diperbarui');
    }

    // -------------------------
    // Delete Review
    // -------------------------
    public function delete($id)
    {
        $review = $this->reviewModel->find($id);

        if (!$review) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Review tidak ditemukan");
        }

        $currentUserId = session()->get('user_id');
        $currentUserRole = session()->get('user_role');

        if ($review['user_id'] != $currentUserId && $currentUserRole !== 'admin') {
            return redirect()->to('/reviews')->with('error', 'Anda tidak memiliki akses untuk menghapus review ini.');
        }

        $this->reviewModel->delete($id);

        return redirect()->to('/reviews')->with('success', 'Review berhasil dihapus');
    }
}
