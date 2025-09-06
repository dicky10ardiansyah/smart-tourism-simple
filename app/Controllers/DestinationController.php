<?php

namespace App\Controllers;

use App\Models\DestinationModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DestinationController extends BaseController
{
    protected $destinationModel;
    protected $helpers = ['form', 'text'];

    public function __construct()
    {
        $this->destinationModel = new DestinationModel();
    }

    // Admin index with search & pagination
    public function index()
    {
        $title = 'Destination';
        $keyword = $this->request->getVar('keyword');
        $perPage = 5;
        $userId = session()->get('user_id');
        $role = session()->get('user_role');

        $builder = $this->destinationModel;

        if ($keyword) {
            $builder = $builder->groupStart()
                ->like('name', $keyword)
                ->orLike('location', $keyword)
                ->groupEnd();
        }

        if ($role !== 'admin') {
            $builder = $builder->where('owner_id', $userId);
        }

        $destinations = $builder->paginate($perPage, 'destination');
        $pager = $this->destinationModel->pager;

        return view('destination/index', compact('title', 'destinations', 'pager'));
    }

    // Public landing page
    public function landing()
    {
        $title = 'Explore Destinations';
        $keyword = $this->request->getVar('keyword');
        $perPage = 6;

        $builder = $this->destinationModel;

        if ($keyword) {
            $builder = $builder->groupStart()
                ->like('name', $keyword)
                ->orLike('location', $keyword)
                ->groupEnd();
        }

        $destinations = $builder->paginate($perPage, 'landing');
        $pager = $this->destinationModel->pager;

        $imageModel = new \App\Models\ImageModel();

        // Ambil gambar pertama tiap destinasi
        foreach ($destinations as &$destination) {
            $firstImage = $imageModel->where('destination_id', $destination['id'])->orderBy('id', 'ASC')->first();
            $destination['first_image'] = $firstImage ? $firstImage['image'] : null;
        }

        return view('destination/landing', [
            'title' => $title,
            'destinations' => $destinations,
            'pager' => $pager,
            'keyword' => $keyword
        ]);
    }

    // Show (Detail view)
    public function show($id)
    {
        $destination = $this->destinationModel->find($id);

        if (!$destination) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Destination with ID $id not found.");
        }

        $categoryModel = new \App\Models\CategoryModel();
        $category = $categoryModel->find($destination['category_id']);

        $reviewModel = new \App\Models\ReviewModel();
        $reviews = $reviewModel
            ->select('reviews.*, users.name as user_name')
            ->join('users', 'users.id = reviews.user_id')
            ->where('reviews.destination_id', $id)
            ->orderBy('reviews.id', 'DESC')
            ->findAll();

        // ✅ Tambahkan ini
        $imageModel = new \App\Models\ImageModel();
        $images = $imageModel->where('destination_id', $id)->findAll();

        return view('destination/show', [
            'title' => 'Detail Destinasi',
            'destination' => $destination,
            'category' => $category,
            'reviews' => $reviews,
            'images' => $images // ← Kirim ke view
        ]);
    }

    // Form create
    public function create()
    {
        $title = 'Add Destination';

        // Ambil semua kategori
        $categoryModel = new \App\Models\CategoryModel();
        $categories = $categoryModel->findAll();

        return view('destination/create', [
            'title' => $title,
            'categories' => $categories,
            'validation' => \Config\Services::validation()
        ]);
    }

    public function store()
    {
        $validationRule = [
            'name'        => 'required|min_length[3]',
            'description' => 'required',
            'location'    => 'required',
            'latitude'    => 'required|decimal',
            'longitude'   => 'required|decimal',
            'category_id' => 'required|integer',
            'images'      => [
                'rules' => 'permit_empty',
                'errors' => []
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        $data['owner_id'] = session()->get('user_id');

        // Simpan data destinasi dulu
        $this->destinationModel->save($data);
        $destinationId = $this->destinationModel->getInsertID();

        // Simpan gambar multiple
        $imageFiles = $this->request->getFileMultiple('images');
        $imageModel = new \App\Models\ImageModel();

        foreach ($imageFiles as $img) {
            if ($img->isValid() && !$img->hasMoved()) {
                if (in_array($img->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg'])) {
                    $newName = $img->getRandomName();
                    $img->move('uploads/images', $newName);

                    $imageModel->save([
                        'destination_id' => $destinationId,
                        'image' => $newName
                    ]);
                }
            }
        }

        return redirect()->to('/destination')->with('success', 'Destination added.');
    }

    public function edit($id)
    {
        $destination = $this->destinationModel->find($id);
        if (!$destination) {
            return redirect()->to('/destination')->with('error', 'Data tidak ditemukan.');
        }

        $userId = session()->get('user_id');
        $role = session()->get('user_role');

        if ($role !== 'admin' && $destination['owner_id'] != $userId) {
            return redirect()->to('/destination')->with('error', 'Anda tidak memiliki akses ke data ini.');
        }

        $categoryModel = new \App\Models\CategoryModel();
        $imageModel = new \App\Models\ImageModel();
        $images = $imageModel->where('destination_id', $id)->findAll();

        return view('destination/edit', [
            'title' => 'Edit Destinasi',
            'destination' => $destination,
            'categories' => $categoryModel->findAll(),
            'images' => $images,
            'validation' => \Config\Services::validation()
        ]);
    }

    public function update($id)
    {
        $destination = $this->destinationModel->find($id);
        if (!$destination) {
            return redirect()->to('/destination')->with('error', 'Data tidak ditemukan.');
        }

        $userId = session()->get('user_id');
        $role = session()->get('user_role');

        if ($role !== 'admin' && $destination['owner_id'] != $userId) {
            return redirect()->to('/destination')->with('error', 'Anda tidak diizinkan memperbarui data ini.');
        }
        $validationRule = [
            'name'        => 'required|min_length[3]',
            'description' => 'required',
            'location'    => 'required',
            'latitude'    => 'required|decimal',
            'longitude'   => 'required|decimal',
            'category_id' => 'required|integer',
            'images'      => [
                'rules' => 'permit_empty',
                'errors' => []
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        $data['owner_id'] = session()->get('user_id');

        // Update data destinasi
        $this->destinationModel->update($id, $data);

        // Upload gambar tambahan multiple
        $imageFiles = $this->request->getFileMultiple('images');
        $imageModel = new \App\Models\ImageModel();

        foreach ($imageFiles as $img) {
            if ($img->isValid() && !$img->hasMoved()) {
                if (in_array($img->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg'])) {
                    $newName = $img->getRandomName();
                    $img->move('uploads/images', $newName);

                    $imageModel->save([
                        'destination_id' => $id,
                        'image' => $newName
                    ]);
                }
            }
        }

        return redirect()->to('/destination')->with('success', 'Destinasi berhasil diperbarui.');
    }

    // Delete
    public function delete($id)
    {
        $destination = $this->destinationModel->find($id);

        if (!$destination) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Destination not found.');
        }

        $userId = session()->get('user_id');
        $role = session()->get('user_role');

        if ($role !== 'admin' && $destination['owner_id'] != $userId) {
            return redirect()->to('/destination')->with('error', 'Anda tidak memiliki izin untuk menghapus data ini.');
        }

        $imageModel = new \App\Models\ImageModel();
        $images = $imageModel->where('destination_id', $id)->findAll();

        foreach ($images as $img) {
            $imagePath = FCPATH . 'uploads/images/' . $img['image']; // gunakan FCPATH
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $imageModel->where('destination_id', $id)->delete();
        $this->destinationModel->delete($id);

        return redirect()->to('/destination')->with('success', 'Destinasi dan gambar terkait berhasil dihapus.');
    }
}
