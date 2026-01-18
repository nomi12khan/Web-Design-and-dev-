<?php
namespace App\Controllers\Api;
use CodeIgniter\RESTful\ResourceController;

class StudentApi extends ResourceController {
    protected $modelName = 'App\\Models\\StudentModel';
    protected $format = 'json';

    public function index() { // GET /api/students
        return $this->respond($this->model->findAll());
    }

    public function create() { // POST /api/students
        $data = $this->request->getPost();
        $this->model->insert($data);
        return $this->respondCreated($data);
    }

    public function show($id = null) { // GET /api/students/{id}
        $student = $this->model->find($id);
        return $this->respond($student);
    }

    public function update($id = null) { // PUT /api/students/{id}
        $data = $this->request->getRawInput();
        $this->model->update($id, $data);
        return $this->respond($data);
    }

    public function delete($id = null) { // DELETE /api/students/{id}
        $this->model->delete($id);
        return $this->respondDeleted(['id' => $id]);
    }
}
?>
