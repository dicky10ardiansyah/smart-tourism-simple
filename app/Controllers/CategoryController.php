<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CategoryController extends BaseController
{
    protected $categoryModel;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search'); // ambil dari URL

        $perPage = 5;
        $query = $this->categoryModel;

        if (!empty($search)) {
            $query = $query->like('name', $search);
        }

        $data = [
            'title' => 'Category List',
            'categories' => $query->paginate($perPage, 'destination'),
            'pager' => $this->categoryModel->pager,
            'search' => $search  // pastikan ini ada
        ];

        return view('categories/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Category',
            'validation' => \Config\Services::validation()
        ];

        return view('categories/create', $data);
    }

    public function store()
    {
        $validationRules = [
            'name' => 'required|min_length[3]|is_unique[categories.name]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->categoryModel->save([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to('/category')->with('success', 'Category added successfully');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Category with ID $id not found.");
        }

        $data = [
            'title' => 'Edit Category',
            'category' => $category,
            'validation' => \Config\Services::validation()
        ];

        return view('categories/edit', $data);
    }

    public function update($id)
    {
        $oldCategory = $this->categoryModel->find($id);
        if (!$oldCategory) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Category with ID $id not found.");
        }

        $nameRule = 'required|min_length[3]';
        if ($oldCategory['name'] != $this->request->getPost('name')) {
            $nameRule .= '|is_unique[categories.name]';
        }

        $validationRules = [
            'name' => $nameRule
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->categoryModel->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to('/category')->with('success', 'Category updated successfully');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/category')->with('success', 'Category deleted successfully');
    }
}
