<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
    /**
     * Muestra solo las tareas del usuario autenticado.
     */
    public function index(Request $request)
{
    // En lugar de devolver el modelo crudo, lo pasamos por el Resource
    return TaskResource::collection($request->user()->tasks);
}

    /**
     * Guarda una nueva tarea vinculada al usuario.
     */
    public function store(Request $request)
    {
        // 1. Validamos los datos de entrada
        $validado = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        // 2. Creamos la tarea a través del usuario (asigna automáticamente el user_id)
        $task = $request->user()->tasks()->create($validado);

        return response()->json($task, 201);
    }

    /**
     * Muestra una tarea específica.
     */
    public function show(Request $request, Task $task)
    {
        // Seguridad: Verificar que la tarea pertenezca al usuario
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return response()->json($task);
    }

    /**
     * Actualiza una tarea (marcar como completada, por ejemplo).
     */
    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'completed' => 'sometimes|boolean'
        ]);

        $task->update($request->all());

        return response()->json($task);
    }

    /**
     * Elimina la tarea.
     */
    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Tarea eliminada'], 200);
    }
}