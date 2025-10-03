<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ClientController extends ResourceController
{
    public function index()
    {
        $clientsModel = model('App\Models\ClientsModel');
        $addressesModel = model('App\Models\AddressesModel');
        $contractModel = model('App\Models\ContractModel');
        $clients = $clientsModel->findAll();
        if(empty($clients)){
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'No clients found']);
        }
        $clients['addresses'] = $addressesModel->whereIn('client_id', array_column($clients, 'id'))->findAll();
        $clients['contracts'] = $contractModel->whereIn('client_id', array_column($clients, 'id'))->findAll();
        return $this->response->setJSON($clients);
    }
    public function show($id = null)
    {
        $clientsModel = model('App\Models\ClientsModel');
        $addressesModel = model('App\Models\AddressesModel');
        $client = $clientsModel->find($id);
        if(!$client){
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'Client not found']);
        }
        $client['addresses'] = $addressesModel->where('client_id', $client['id'])->findAll();
        return $this->response->setJSON($client);
    }
    public function create()
    {
        $request = \Config\Services::request();
        $data = [
            'name' => $request->getVar('name'),
            'email' => $request->getVar('email'),
            'cpf_cnpj' => $request->getVar('cpf_cnpj'),
            'phone' => $request->getVar('phone'),
            'doc_type' => (strlen($request->getVar('cpf_cnpj')) === 11) ? '1' : '2',
        ];
        $rule = [
            'name'  => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email|is_unique[clients.email]',
            'cpf_cnpj'   => 'required|max_length[18]|is_unique[clients.cpf_cnpj]',
            'phone' => 'required|min_length[10]|max_length[15]',
        ];

        if(!$this->validate($rule)) {
           return $this->failValidationErrors($this->validator->getErrors());
        }

        $clientModel = model('App\Models\ClientsModel');
        $clientModel->insert($data);
        $clientId = $clientModel->getInsertID();

        $addressData = [
            'client_id'  => $clientId,
            'address'    => $request->getVar('address'),
            'number'     => $request->getVar('number'),
            'complement' => $request->getVar('complement'),
            'city'       => $request->getVar('city'),
            'state'      => $request->getVar('state'),
            'zip_code'   => $request->getVar('zip_code'),
        ];
        $addressRule = [
            'address'  => 'required|min_length[3]|max_length[255]',
            'number'   => 'required|max_length[10]',
            'city'     => 'required|min_length[2]|max_length[100]',
            'complement' => 'max_length[255]',
            'state'    => 'required|exact_length[2]',
            'zip_code' => 'required|exact_length[8]',
        ];

        if(!$this->validate($addressRule)) {
           return $this->failValidationErrors($this->validator->getErrors());
        }

        $addressModel = model('App\Models\AddressesModel');
        $addressModel->insert($addressData);

        return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)
            ->setJSON(['message' => 'Client created successfully', 'client_id' => $clientId]);
    }
    public function update($id = null)
{
    $clientsModel = model('App\Models\ClientsModel');
    $client = $clientsModel->find($id);

    if (! $client) {
        return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
            ->setJSON(['message' => 'Client not found']);
    }

    $request = \Config\Services::request();
    $data = [];

    // Solo actualiza si el campo fue enviado
    if ($request->getVar('name')) {
        $data['name'] = $request->getVar('name');
    }

    if ($request->getVar('email')) {
        $existingEmail = $clientsModel
            ->where('email', $request->getVar('email'))
            ->where('id !=', $id)
            ->first();

        if ($existingEmail) {
            return $this->failValidationErrors(['email' => 'Este e-mail já está em uso por outro cliente.']);
        }

        $data['email'] = $request->getVar('email');
    }

    if ($request->getVar('cpf_cnpj')) {
        $existingCpf = $clientsModel
            ->where('cpf_cnpj', $request->getVar('cpf_cnpj'))
            ->where('id !=', $id)
            ->first();

        if ($existingCpf) {
            return $this->failValidationErrors(['cpf_cnpj' => 'Este CPF/CNPJ já está em uso por outro cliente.']);
        }

        $data['cpf_cnpj'] = $request->getVar('cpf_cnpj');
        $data['document_type'] = (strlen($request->getVar('cpf_cnpj')) === 11) ? 'física' : 'jurídica';
    }

    if ($request->getVar('phone')) {
        $data['phone'] = $request->getVar('phone');
    }

    // Si no hay datos para actualizar
    if (empty($data)) {
        return $this->failValidationErrors(['message' => 'Nenhum dado fornecido para atualização.']);
    }

    $clientsModel->update($id, $data);

    return $this->response->setStatusCode(ResponseInterface::HTTP_OK)
        ->setJSON(['message' => 'Client updated successfully']);
}
    public function delete($id = null)
    {
        $clientsModel = model('App\Models\ClientsModel');
        $client = $clientsModel->find($id);
        if(!$client){
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['message' => 'Client not found']);
        }

        $clientsModel->delete($id);
        return $this->response->setStatusCode(ResponseInterface::HTTP_OK)
            ->setJSON(['message' => 'Client deleted successfully']);
    }
}
