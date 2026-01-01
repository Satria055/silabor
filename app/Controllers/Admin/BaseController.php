<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController as MainBaseController;
use App\Models\BookingModel;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all controllers in the admin area.
 *
 * @package CodeIgniter
 */
class BaseController extends MainBaseController
{
    protected $bookingModel;
    protected $viewData = [];

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        // Panggil parent constructor
        parent::initController($request, $response, $logger);

        // Inisialisasi model
        $this->bookingModel = new BookingModel();

        // Ambil data notifikasi dan bagikan ke semua view
        $this->viewData['pending_bookings_count'] = $this->bookingModel->getPendingBookingsCount();
        $this->viewData['recent_pending_bookings'] = $this->bookingModel->getRecentPendingBookings(5);
        
        // Bagikan data ke semua view yang dirender oleh controller yang mewarisi BaseController ini
        \Config\Services::renderer()->setData($this->viewData);
    }
}