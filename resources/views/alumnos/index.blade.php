<h1>Listado de Alumnos</h1>
<a href="{{ route('alumnos.create') }}">Crear Nuevo Alumno</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($alumnos as $alumno)
            <tr>
                <td>{{ $alumno->id }}</td>
                <td>{{ $alumno->codigo }}</td>
                <td>{{ $alumno->nombre }}</td>
                <td>
                    <a href="{{ route('alumnos.show', $alumno) }}">Ver</a> |
                    <a href="{{ route('alumnos.edit', $alumno) }}">Editar</a>
                    </td>
            </tr>
        @endforeach
    </tbody>
</table>
7. Implementación Inicial del Controlador Resource
Implementa la lógica básica CRUD en app/Http/Controllers/AlumnoController.php para que las vistas funcionen:

PHP

// app/Http/Controllers/AlumnoController.php

// ... (métodos del controlador, por ejemplo)

public function index()
{
    $alumnos = Alumno::all();
    return view('alumnos.index', compact('alumnos'));
}

public function create()
{
    return view('alumnos.create');
}

public function store(Request $request)
{
    // Lógica de validación y almacenamiento (se completará en la sección II)
    $alumno = Alumno::create($request->all());
    return redirect()->route('alumnos.index')->with('success', 'Alumno creado con éxito.');
}
// ... show, edit, update, destroy