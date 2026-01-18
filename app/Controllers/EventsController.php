<?php
namespace App\Controllers;

use App\Models\EventModel;
use App\Models\EventRegistrationModel;

class EventsController extends BaseController
{
    public function index()
    {
        $model = new EventModel();
        $data['events'] = $model->orderBy('event_date', 'ASC')->findAll();
        echo view('layouts/header');
        echo view('events/index', $data);
        echo view('layouts/footer');
    }

    public function show($id)
    {
        $model = new EventModel();
        $data['event'] = $model->find($id);
        if (! $data['event']) {
            return redirect()->to('/events');
        }
        echo view('layouts/header');
        echo view('events/view', $data);
        echo view('layouts/footer');
    }

    public function register($id)
    {
        $modelEvent = new EventModel();
        $event = $modelEvent->find($id);
        if (! $event) {
            return redirect()->to('/events');
        }

        $rules = [
            'name' => 'required',
            'email' => 'required|valid_email',
            'phone' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $regModel = new EventRegistrationModel();

        // prevent duplicate registration for same event + email
        $exists = $regModel->where('event_id', $id)->where('email', $this->request->getPost('email'))->first();
        if ($exists) {
            return redirect()->back()->withInput()->with('errors', ['email' => 'You are already registered for this event with that email.']);
        }

        $data = [
            'event_id' => $id,
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ];

        $regModel->insert($data);
        session()->setFlashdata('success', 'Registration successful.');
        return redirect()->to('/events/' . $id);
    }
}
