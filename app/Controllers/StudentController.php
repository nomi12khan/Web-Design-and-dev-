<?php
namespace App\Controllers;
use App\Models\StudentModel;

class StudentController extends BaseController {

    public function index() {
        $model = new StudentModel();
        $data['students'] = $model->findAll();
        echo view('layouts/header');
        echo view('students/index', $data);
        echo view('layouts/footer');
    }

    public function create() {
        echo view('layouts/header');
        echo view('students/create');
        echo view('layouts/footer');
    }

    public function store() {
        $rules = [
            'name' => 'required',
            'email' => 'required|valid_email|is_unique[students.email]',
            'age' => 'permit_empty|integer',
            'department' => 'permit_empty',
            'enrollment_date' => 'permit_empty|valid_date[Y-m-d]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new StudentModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'age' => $this->request->getPost('age'),
            'department' => $this->request->getPost('department'),
            'enrollment_date' => $this->request->getPost('enrollment_date')
        ];

        $model->insert($data);
        session()->setFlashdata('success', 'Student created successfully.');
        return redirect()->to('/students');
    }

    public function edit($id) {
        $model = new StudentModel();
        $data['student'] = $model->find($id);
        echo view('layouts/header');
        echo view('students/edit', $data);
        echo view('layouts/footer');
    }

    public function update($id) {
        $model = new StudentModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'age' => $this->request->getPost('age'),
            'department' => $this->request->getPost('department'),
            'enrollment_date' => $this->request->getPost('enrollment_date')
        ];
        $model->update($id, $data);
        return redirect()->to('/students');
    }

    public function view($id) {
        $model = new StudentModel();
        $data['student'] = $model->find($id);
        echo view('layouts/header');
        echo view('students/view', $data);
        echo view('layouts/footer');
    }

    public function delete($id) {
        $model = new StudentModel();
        $model->delete($id);
        return redirect()->to('/students');
    }
}
?>
