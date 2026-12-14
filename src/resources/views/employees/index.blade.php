<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        caption { text-align: left; font-weight: bold; margin-bottom: .5rem; }
        th, td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
        th { background: #f0f0f0; }
        tr:nth-child(even) { background: #fafafa; }
    </style>
</head>
<body>
    <h1>{{ $title }} --- Andreu Salvador</h1>

    @if ($employees->isEmpty())
        <p>No hay empleados que cumplan el criterio.</p>
    @else
        <table>
            <caption>Total de registros: {{ $employees->count() }}</caption>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_lastname }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{ $employee->emp_birth_date->age }}</td>
                        <td>{{ $employee->emp_hire_date->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>