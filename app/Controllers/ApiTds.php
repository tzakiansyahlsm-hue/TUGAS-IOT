<?php

namespace App\Controllers;

use App\Models\TdsModel;
use CodeIgniter\API\ResponseTrait;

class ApiTds extends BaseController
{
    use ResponseTrait;

    public function create()
    {
        $requestData = $this->request->getJSON(true);

        if (empty($requestData) || ! array_key_exists('nilai_tds', $requestData)) {
            return $this->failValidationErrors('Field nilai_tds is required.');
        }

        if (! is_numeric($requestData['nilai_tds'])) {
            return $this->failValidationErrors('Field nilai_tds must be a numeric value.');
        }

        $nilaiTds = (float) $requestData['nilai_tds'];

        if ($nilaiTds <= 300) {
            $status = 'Baik';
        } elseif ($nilaiTds <= 600) {
            $status = 'Sedang';
        } else {
            $status = 'Buruk';
        }

        $model = new TdsModel();
        $model->insert([
            'nilai_tds'  => $nilaiTds,
            'status'     => $status,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->respondCreated([
            'success' => true,
            'message' => 'Data TDS berhasil disimpan.',
        ]);
    }
}
