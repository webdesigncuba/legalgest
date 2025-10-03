<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class PaymentController extends ResourceController
{
    public function index()
    {
        $paymentModel = model('App\Models\PaymentModel');
        $contractModel = model('App\Models\ContractModel');
        $clientModel = model('App\Models\ClientsModel');
        $payments = $paymentModel->findAll();
        if(empty($payments)) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'No payments found']);
        }
        $payments['contracts'] = $contractModel->whereIn('id', array_column($payments, 'contract_id'))->findAll();
        $payments['clients'] = $clientModel->whereIn('id', array_column($payments, 'client_id'))->findAll();
        return $this->response->setJSON($payments);
    }

    public function show($id = null)
    {
        $paymentModel = model('App\Models\PaymentModel');
        $contractModel = model('App\Models\ContractModel');
        $clientModel = model('App\Models\ClientsModel');
        $payment = $paymentModel->find($id);
        if(!$payment) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'Payment not found']);
        }
        $payment['contract'] = $contractModel->find($payment['contract_id']);
        $payment['client'] = $clientModel->find($payment['client_id']);
        return $this->response->setJSON($payment);
    }

    public function create()
    {
        $request = \Config\Services::request();
        $data = [
            'client_id' => $request->getVar('client_id'),
            'contract_id' => $request->getVar('contract_id'),
            'amount' => $request->getVar('amount'),
            'method' => $request->getVar('method'),
            'status' => $request->getVar('status'),
            'paid_at' => $request->getVar('paid_at'),
        ];
        $rule = [
            'client_id'  => 'required|is_not_unique[clients.id]',
            'contract_id' => 'required|is_not_unique[contracts.id]',
            'amount'   => 'required|decimal',
            'method' => 'required|in_list[credit_card,debit_card,boleto,cash,transfer,pix]',
            'status' => 'required|in_list[pending,completed,failed]',
            'paid_at' => 'permit_empty|valid_date',
        ];

        if(!$this->validate($rule)) {
           return $this->failValidationErrors($this->validator->getErrors());
        }

        if($data['status'] === 'completed' && empty($data['paid_at'])) {
            $data['paid_at'] = date('Y-m-d H:i:s');
        }

        if($data['status'] !== 'completed') {
            $data['paid_at'] = null;
        }

        $contractModel = model('App\Models\ContractModel');
        $contract = $contractModel->find($data['contract_id']);

        if($data['amount'] > $contract['mount']) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                ->setJSON(['message' => 'Payment amount exceeds contract amount or contract amount is zero']);
        }

        if($data['amount'] < $contract['mount']) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                ->setJSON(['message' => 'Payment amount is less than contract amount']);
        }
        if($data['client_id'] != $contract['client_id']) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST)
                ->setJSON(['message' => 'Client does not match the contract']);
        }

        if($data['status'] == 'completed'){
            $contractModel->update($contract['id'], ['status' => 'terminated']);
        }

        $paymentModel = model('App\Models\PaymentModel');
        $paymentModel->insert($data);
        $paymentId = $paymentModel->getInsertID();

        $payment = $paymentModel->find($paymentId);
        $payment['contract'] = model('App\Models\ContractModel')->find($payment['contract_id']);
        $payment['client'] = model('App\Models\ClientsModel')->find($payment['client_id']);

        return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)
            ->setJSON(['message' => 'Payment created successfully', 'data' => $payment]);
    }

}
