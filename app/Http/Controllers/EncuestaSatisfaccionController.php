<?php

namespace App\Http\Controllers; // Carpeta donde viven los controladores

// Importamos el modelo y la clase Request (petición HTTP)
use App\Models\EncuestaSatisfaccion;
use Illuminate\Http\Request;

// El Controlador recibe las peticiones del usuario, valida, coordina al Modelo y devuelve una Vista
class EncuestaSatisfaccionController extends Controller
{
    /**
     * Método create(): Muestra la pantalla del formulario.
     * Lo llamamos cuando el usuario entra a /encuestas por GET.
     */
    public function create()
    {
        // Retorna la vista ubicada en resources/views/encuestas/create.blade.php
        return view('encuestas.create');
    }

    /**
     * Método store(): Recibe los datos del formulario (POST /encuestas),
     * los valida en el backend y los guarda en la base de datos.
     */
    public function store(Request $request)
    {
        /**
         * VALIDACIÓN BACKEND (obligatoria según la prueba).
         * $request->validate() revisa las reglas; si alguna falla,
         * Laravel redirige automáticamente hacia atrás con los errores
         * y conserva los datos anteriores (old).
         */
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'string', 'email', 'max:255'],
            'calificacion' => ['required', 'integer', 'min:1', 'max:5'],
            'comentarios' => ['nullable', 'string', 'max:500'],
        ], [
            // Mensajes personalizados de error en español
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'correo.max' => 'El correo no puede superar los 255 caracteres.',
            'calificacion.required' => 'La calificación es obligatoria.',
            'calificacion.integer' => 'La calificación debe ser un número entero.',
            'calificacion.min' => 'La calificación mínima es 1 estrella.',
            'calificacion.max' => 'La calificación máxima es 5 estrellas.',
            'comentarios.max' => 'Los comentarios no pueden superar los 500 caracteres.',
        ]);

        // Si por alguna razón no llega la calificación, aseguramos el valor por defecto 5
        if (!isset($validated['calificacion'])) {
            $validated['calificacion'] = 5;
        }

        // Usamos el MODELO para insertar el registro en la tabla encuestas_satisfaccion
        EncuestaSatisfaccion::create($validated);

        /**
         * Redirigimos de nuevo al formulario con un mensaje flash en sesión
         * llamado 'registrado'. La vista lo usará para mostrar el modal de confirmación.
         */
        return redirect()
            ->route('encuestas.create')
            ->with('registrado', true);
    }

    /**
     * Método index(): Muestra el listado de reseñas guardadas.
     * Lo llamamos cuando el usuario entra a /encuestas/lista por GET.
     */
    public function index()
    {
        /**
         * Consultamos el MODELO pidiendo todos los registros,
         * ordenados por fecha de creación de más reciente a más antiguo.
         */
        $encuestas = EncuestaSatisfaccion::orderBy('created_at', 'desc')->get();

        // Retornamos la vista resources/views/encuestas/index.blade.php
        // pasándole la variable $encuestas
        return view('encuestas.index', compact('encuestas'));
    }
}
