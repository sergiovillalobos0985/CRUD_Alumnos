<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlumnoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Asume que cualquiera puede crear por ahora
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'codigo' => 'required|string|max:255|unique:alumnos,codigo',
        'nombre' => 'required|string|max:255',
        'correo' => 'required|email|unique:alumnos,correo',
        'fecha_nacimiento' => 'required|date',
        'sexo' => 'required|in:M,F,Otro',
        'carrera' => 'required|string|max:255',
         ];
    }
}
