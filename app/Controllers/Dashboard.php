<?php

namespace App\Controllers;

use App\Models\VisitorModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    public function index()
    {
        $visitorModel = new VisitorModel();

        // Ambil data mingguan dan bulanan
        $weeklyData = $visitorModel->getWeeklyVisitors();
        $monthlyData = $visitorModel->getMonthlyVisitors();

        // Format chart
        $weeklyLabels = [];
        $weeklyCounts = [];
        foreach ($weeklyData as $row) {
            $weeklyLabels[] = 'Minggu ke-' . $row['week'];
            $weeklyCounts[] = $row['total'];
        }

        $monthlyLabels = [];
        $monthlyCounts = [];
        foreach ($monthlyData as $row) {
            $monthlyLabels[] = $row['month'];
            $monthlyCounts[] = $row['total'];
        }

        return view('dashboard/index', [
            'title' => 'Dashboard Statistik Pengunjung',
            'weeklyLabels' => json_encode($weeklyLabels),
            'weeklyCounts' => json_encode($weeklyCounts),
            'monthlyLabels' => json_encode($monthlyLabels),
            'monthlyCounts' => json_encode($monthlyCounts),
            'totalVisitors' => $visitorModel->countAllResults()
        ]);
    }
}
