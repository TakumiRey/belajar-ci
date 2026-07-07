<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class TestController extends BaseController
{
    public function index()
        {
            helper('transaksi');

            echo hitung_ppn(1000000)."<br>";
            echo hitung_biaya_admin(15000000)."<br>";
            echo hitung_diskon_voucher(1000000,'FLASH10')."<br>";
        }
}

