<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ContractController extends ResourceController
{
    public function index()
    {
        $contractModel = new \App\Models\ContractModel();
        $contracts = $contractModel->findAll();
        if(empty($contracts)) {  
          return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'No contracts found']);
        }
        $contracts['clients'] = model('App\Models\ClientsModel')->whereIn('id', array_column($contracts, 'client_id'))->findAll();  
        return $this->response->setJSON($contracts);
    }

    public function show($id = null)
    {
        $contractModel = new \App\Models\ContractModel();
        $contract = $contractModel->find($id);
        if(!$contract) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
            ->setJSON(['message' => 'Contract not found']);
        }
        $contract['client'] = model('App\Models\ClientsModel')->find($contract['client_id']);
        return $this->response->setJSON($contract);
    }

    public function create()
    {
        $request = \Config\Services::request();
        $data = [
            'contract_number' => $request->getVar('contract_number'),
            'start_date' => $request->getVar('start_date'),
            'status' => $request->getVar('status'),
            'client_id' => $request->getVar('client_id'),
            'mount' => $request->getVar('mount')
        ];
        $rule = [
            'contract_number'  => 'required|is_unique[contracts.contract_number]|max_length[50]',
            'start_date' => 'required|valid_date',
            'status'   => 'required|in_list[active,inactive,pending,terminated]',
            'client_id' => 'required|is_not_unique[clients.id]',
        ];

        if(!$this->validate($rule)) {
           return $this->failValidationErrors($this->validator->getErrors());
        }

        $contractModel = new \App\Models\ContractModel();
        $contractModel->insert($data);
        $contractId = $contractModel->getInsertID();

        $contract = $contractModel->find($contractId);
        return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)
            ->setJSON(['message'=>'Contract created successfully', 'data'=>$contract]);
    }

}
