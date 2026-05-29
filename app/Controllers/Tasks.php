<?php

namespace App\Controllers;

use App\Models\TaskModel;

class Tasks extends BaseController
{
    public function index()
    {
        $taskModel = new TaskModel();
        $search = $this->request->getVar('search') ?? '';

        $data['tasks'] = $taskModel->searchTasks($search)->paginate(5, 'default');
        $data['pager'] = $taskModel->pager;
        $data['search'] = $search;

        return view('tasks/index', $data);
    }

    public function create()
    {
        return view('tasks/create');
    }

    public function store()
    {
        $taskModel = new TaskModel();

        $rules = [
            'title'          => 'required|min_length[3]',
            'assignee_email' => 'required|valid_email',
            'attachment'     => 'uploaded[attachment]|max_size[attachment,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('attachment');
        $fileName = '';
        
        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $fileName);
        }

        $taskData = [
            'title'          => $this->request->getPost('title'),
            'description'    => $this->request->getPost('description'),
            'assignee_email' => $this->request->getPost('assignee_email'),
            'attachment'     => $fileName,
            'status'         => 'Pending'
        ];

        $taskModel->save($taskData);

        // Call the system email framework directly with our updated configuration rules
        $email = \Config\Services::email();
        $email->setTo($taskData['assignee_email']);
        $email->setSubject('New Assignment Directive: ' . $taskData['title']);
        $email->setMessage("<h2>System Notification</h2><p>You have been assigned a new task: <strong>{$taskData['title']}</strong></p>");
        $email->setAltMessage("You have been assigned a new task: {$taskData['title']}. Please audit your workspace matrix.");

        if ($email->send()) {
            log_message('info', 'Task assignment alert email dispatched to ' . $taskData['assignee_email']);
        } else {
            log_message('error', 'SMTP engine validation anomaly detected. Email delivery dropped.');
        }

        return redirect()->to('/tasks')->with('success', 'Corporate node allocation completed successfully.');
    }
}