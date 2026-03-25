<?php

namespace App\Controllers;
use App\Models\AnimeModel;
use CodeIgniter\RESTful\ResourceController;

class AnimeController extends ResourceController
{
    protected $modelName = 'App\Models\AnimeModel';
    protected $format    = 'json';

public function index()
{
    return $this->respond($this->model->findAll());
}
    // GET /anime/1
    public function show($id = null)
{
    $anime = $this->model->find($id);

    if (!$anime) {
        return $this->response->setJSON(['message' => 'Anime not found']);
    }

    return $this->response->setJSON($anime);
}
    // POST /anime
    public function create()
    {
        $data = $this->request->getJSON(true);

        $this->model->insert($data);

        return $this->respondCreated([
            'message' => 'Anime created successfully'
        ]);
    }

    // PUT /anime/1
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->find($id)) {
            return $this->failNotFound("Anime not found");
        }

        $this->model->update($id, $data);

        return $this->respond([
            'message' => 'Anime updated successfully'
        ]);
    }

    // DELETE /anime/1
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound("Anime not found");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'message' => 'Anime deleted successfully'
        ]);
    }
}