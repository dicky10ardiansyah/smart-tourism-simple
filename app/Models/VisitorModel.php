<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorModel extends Model
{
    protected $table = 'visitors';
    protected $allowedFields = ['ip_address', 'visited_at'];

    public function getWeeklyVisitors()
    {
        return $this->select("WEEK(visited_at, 1) AS week, COUNT(*) as total")
            ->where('YEAR(visited_at)', date('Y')) // Tahun ini saja
            ->groupBy('week')
            ->orderBy('week', 'ASC')
            ->findAll();
    }

    public function getMonthlyVisitors()
    {
        return $this->select("DATE_FORMAT(visited_at, '%Y-%m') AS month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->findAll();
    }
}
