<?php
use App\Models\Alumno;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlumnoControllerTest extends TestCase
{
    use RefreshDatabase; // Resetea la BD entre pruebas
public function test_se_listan_alumnos(): void
{
    // Crear al menos dos registros
    $alumnos = Alumno::factory()->count(3)->create();

    $response = $this->get('/alumnos');

    $response->assertStatus(200);
    $response->assertViewHas('alumnos');
    // Asegura que al menos un nombre se muestra
    $response->assertSee($alumnos->first()->nombre);
    $response->assertSee($alumnos->last()->nombre);
}
public function test_se_muestra_formulario_de_creacion(): void
{
    $response = $this->get('/alumnos/create');

    $response->assertStatus(200);
    $response->assertViewIs('alumnos.create');
    // Verifica que se encuentre el texto clave del formulario
    $response->assertSee('Crear Nuevo Alumno'); 
}
public function test_se_muestra_formulario_de_edicion(): void
{
    // 1. Crear un alumno para editar
    $alumno = Alumno::factory()->create();

    // 2. Simular petición GET a la ruta edit
    $response = $this->get("/alumnos/{$alumno->id}/edit");

    // 3. Afirmaciones
    $response->assertStatus(200);
    $response->assertViewIs('alumnos.edit');
    // Verifica que el nombre del alumno que se va a editar esté presente en el formulario
    $response->assertSee("value=\"{$alumno->nombre}\"", false); 
}
public function test_se_puede_editar_un_alumno(): void
{
    // 1. Crear un alumno inicial
    $alumno = Alumno::factory()->create(['nombre' => 'Nombre Antiguo']);

    // 2. Definir los nuevos datos
    $datos_actualizados = [
        'nombre' => 'Nombre Nuevo',
        // Se debe incluir el resto de campos requeridos, incluso si no cambian
        'codigo' => $alumno->codigo, 
        'correo' => $alumno->correo,
        'fecha_nacimiento' => $alumno->fecha_nacimiento,
        'sexo' => $alumno->sexo,
        'carrera' => $alumno->carrera,
    ];

    // 3. Simular una petición PUT/PATCH a la ruta update
    $response = $this->put("/alumnos/{$alumno->id}", $datos_actualizados);

    // 4. Afirmaciones
    $response->assertStatus(302);
    $response->assertRedirect('/alumnos');

    // Verifica que el registro en la BD fue modificado
    $this->assertDatabaseHas('alumnos', [
        'id' => $alumno->id,
        'nombre' => 'Nombre Nuevo',
    ]);
    // Asegura que el nombre antiguo ya no está
    $this->assertDatabaseMissing('alumnos', [
        'nombre' => 'Nombre Antiguo',
    ]);
}
public function test_se_puede_eliminar_un_alumno(): void
{
    // 1. Crear un alumno para eliminar
    $alumno = Alumno::factory()->create();

    // 2. Simular una petición DELETE a la ruta destroy
    $response = $this->delete("/alumnos/{$alumno->id}");

    // 3. Afirmaciones
    $response->assertStatus(302);
    $response->assertRedirect('/alumnos');

    // Verifica que el registro YA NO existe en la base de datos
    $this->assertDatabaseMissing('alumnos', [
        'id' => $alumno->id,
    ]);
}
public function test_se_puede_crear_un_alumno(): void
{
    $datos_alumno = Alumno::factory()->make()->toArray();
    // Los arrays de las fábricas no tienen created_at/updated_at, son limpios.

    $response = $this->post('/alumnos', $datos_alumno);

    $response->assertStatus(302); // Redirección (éxito)
    $this->assertDatabaseHas('alumnos', ['codigo' => $datos_alumno['codigo']]);
    $response->assertRedirect('/alumnos');
}
    // ... (implementa las pruebas requeridas)
}

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

