<?php

namespace App\Controllers;

use App\Models\TdsModel;

class RiwayatData extends BaseController
{
    public function index()
    {
        $model = new TdsModel();
        $rows = $model->orderBy('id', 'DESC')->paginate(50);

        return view('riwayat_data', [
            'rows'       => $rows,
            'pager'      => $model->pager,
        ]);
    }
}
