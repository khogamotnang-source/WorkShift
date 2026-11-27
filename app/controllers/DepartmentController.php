
<?php

class DepartmentController extends Controller
{
    public function index()
    {
        $departmentModel = $this->model('Department');

        $departments = $departmentModel->getAll();

        $this->view('departments/index', [
            'departments' => $departments
        ]);
    }
}
