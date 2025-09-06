<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Auto track visitor
        $uri = current_url();
        if (!str_contains($uri, '/admin') && !str_contains($uri, '/assets')) { // Hindari track dashboard/admin/assets
            $visitorModel = new \App\Models\VisitorModel();

            // Cegah duplikasi dalam satu sesi/ip per hari (opsional)
            $ip = $_SERVER['REMOTE_ADDR'];
            $today = date('Y-m-d');

            $existing = $visitorModel->where('ip_address', $ip)
                ->where('DATE(visited_at)', $today)
                ->first();

            if (!$existing) {
                $visitorModel->save([
                    'ip_address' => $ip,
                    'visited_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
    }
}
