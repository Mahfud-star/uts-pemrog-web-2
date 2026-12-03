<?php

namespace App\Controllers;

use App\Models\RollModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    protected TransaksiModel $transaksiModel;
    protected RollModel $rollModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->rollModel      = new RollModel();
    }

    public function index()
    {
        $stat = $this->transaksiModel->getDashboardStat();
        $rollPerhatian = $this->rollModel->getRollPerhatian();

        return view('dashboard/index', [
            'title'         => 'Dashboard',
            'stat'          => $stat,
            'rollPerhatian' => $rollPerhatian,
        ]);
    }
}

