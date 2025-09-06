<?php

namespace App\Controllers;

use App\Models\SubscribeModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SubscribeController extends BaseController
{
    public function index()
    {
        $model = new SubscribeModel();

        $keyword = $this->request->getGet('q');
        $perPage = 10;

        $query = $model;

        if ($keyword) {
            $query = $query->like('email', $keyword);
        }

        $data['title'] = 'Data Subscriber';
        $data['subscribes'] = $query->paginate($perPage);
        $data['pager'] = $query->pager;

        return view('subscribe/index', $data);
    }

    public function delete($id)
    {
        $model = new SubscribeModel();
        $model->delete($id);

        return redirect()->to('/subscribe')->with('success', 'Data berhasil dihapus');
    }
}
