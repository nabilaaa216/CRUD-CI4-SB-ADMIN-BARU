<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;


class Dashboard extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $detailModel = new DetailTransaksiModel();
        $transaksiModel = new TransaksiModel();


        $data = [
            'title' => 'Dashboard',
            'totalBarang' => $barangModel->countAll(),
            'totalTransaksi'      => $transaksiModel->countAll(),
            'totalDetailTransaksi'=> $detailModel->countAll(),
        ];

        return view('dashboard/index', $data);
    }
}
