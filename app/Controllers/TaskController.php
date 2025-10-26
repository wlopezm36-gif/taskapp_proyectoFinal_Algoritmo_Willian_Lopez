<?php
namespace App\Controllers;

use App\Models\TaskModel;

class TaskController extends BaseController
{
    public function index()
    {
        $model = new TaskModel();
        $data['tasks'] = $model->where('user_id', auth()->id())->findAll();
        return view('tasks/index', $data);
    }
   
    public function new()
    {
        return view('tasks/new');
    }
   
    public function create()
    {
        $model = new TaskModel();
        $model->save([
            'user_id' => auth()->id(),
            'description' => $this->request->getPost('description')
        ]);
        return redirect()->to('/tasks');
    }
   
    public function show($id)
    {
        $model = new TaskModel();
        $data['task'] = $model->find($id);
        return view('tasks/show', $data);
    }
}