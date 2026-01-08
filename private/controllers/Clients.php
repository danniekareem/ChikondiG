<?php

class Clients extends Controller
{
    /**
     * List all clients
     */
    public function index()
    {
        require_auth();

        $clientModel = new Client();
        $clients = $clientModel->allActive();

        $this->view('clients/index', [
            'clients' => $clients
        ]);
    }


    /**
     * Show create client form
     */
    public function create()
    {
        require_auth();
        $this->view('clients/create');
    }

    /**
     * Save client to database
     */
    public function store()
    {
        require_auth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('clients');
        }

        $client = new Client();

        $data = [
            'fullname'    => trim($_POST['fullname'] ?? ''),
            'phone'       => trim($_POST['phone'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
            'national_id' => trim($_POST['national_id'] ?? '')
        ];

        // Basic validation
        if (empty($data['fullname']) || empty($data['phone']) || empty($data['national_id'])) {
            $this->view('clients/create', [
                'error' => 'Please fill all required fields'
            ]);
            return;
        }

        $client->insert($data);

        redirect('clients');
    }


    public function edit($id)
    {
        $client = (new Client)->where('id', 5);
        var_dump($client);
        $clientModel = new Client();
        $client = $clientModel->findById($id);

        if (!$client) {
            die('Client not found');
        }

        $this->view('clients/edit', [
            'client' => $client
        ]);
    }


    public function update($id)
    {
        require_auth();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'fullname'    => $_POST['fullname'],
                'phone'       => $_POST['phone'],
                'email'       => $_POST['email'],
                'national_id' => $_POST['national_id'],
            ];

            (new Client)->update($id, $data);
        }

        redirect('clients');
    }


    public function delete($id)
    {
        require_auth();

        $client = new Client();

        // Soft delete + mark inactive
        $updated = $client->update($id, [
            'deleted_at' => date('Y-m-d H:i:s'),
            'status'     => 'inactive'
        ]);

        if ($updated) {
            redirect('clients'); // or header("Location: " . ROOT . "/clients");
        } else {
            die('Delete failed. Check model whitelist and column names.');
        }
    }
}
