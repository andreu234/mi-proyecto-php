<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    private const BIRTH_YEAR = 1980; // cambiar a 1990 si el profesor lo confirma

    public function byId()
    {
        $employees = Employee::orderBy('emp_id')->get();

        return $this->render('Empleados ordenados por ID', $employees);
    }

    public function byLastName()
    {
        $employees = Employee::orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return $this->render('Empleados ordenados por apellidos y nombre', $employees);
    }

    public function lastNameStartsWith()
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return $this->render('Empleados con apellido que empieza por A', $employees);
    }

    public function bornIn()
    {
        $employees = Employee::whereYear('emp_birth_date', self::BIRTH_YEAR)
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return $this->render('Empleados nacidos en ' . self::BIRTH_YEAR, $employees);
    }

    // Evita repetir el return view(...) en cada método
    private function render(string $title, $employees)
    {
        return view('employees.index', compact('title', 'employees'));
    }
}