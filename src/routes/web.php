<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\User;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\EmployeeController;

Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.born');
Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [RecursoController::class, 'createForUser'])->name('recursos.createForUser');
Route::get('/usersWithResources', [UserController::class, 'usersWithResources'])->name('users.withResources');
Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');
Route::get('/createUser', [UserController::class, 'create'])->name('user.index');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/contact', 'landing.contact')-> name('contact');
Route::view('/services', 'landing.services')-> name('services');
Route::view('/', 'landing.index')-> name('index');

use App\Models\Note;
Route::get('/crear-nota', function () {
    
$note = new Note();
    
$note->title = 'Mi primer nota';
    
$note->description = 'Descripción de la nota';
    
$note->done = false;
    
$note->save();
    
return 'Nota creada';
});

Route::get('/eliminar-nota', function () {
    
$note = Note::first(); // Suponiendo que es la primera nota creada
    
/** $note = Note::find(3); Si queremos acceder a un ID concreto */
    
if ($note) {
        
$note->delete();
        
return 'Nota eliminada con éxito';
    
}
    
return 'No hay notas para eliminar';
});
use App\Models\Employee;
Route::get('/crear-empleado', function () {

    Employee::create([
        'emp_id' => 1,
        'emp_firstname' => 'Andreu',
        'emp_lastname' => 'Salvador GRanell',
        'emp_birth_date' => '29-09-2006',
        'emp_hire_date' => '02-09-2026',
        'salary' => 2000.50
    ]);

    return 'Empleado creado correctamente';

});