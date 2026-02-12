<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\Status;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use App\Models\Priority;

class TaskController extends Controller
{
    /**
     * Display a paginated listing of tasks.
     */
    public function index(): JsonResponse
    {
        $tasks = Task::with(['status', 'priority'])
            ->orderBy('due_date', 'asc')
            ->orderBy('priority_id', 'desc')
            ->paginate(10);

        $formattedTasks = $tasks->getCollection()->map(function ($task) {
            return $this->formatTask($task);
        });

        return response()->json([
            'current_page' => $tasks->currentPage(),
            'last_page' => $tasks->lastPage(),
            'per_page' => $tasks->perPage(),
            'total' => $tasks->total(),
            'data' => $formattedTasks
        ]);
    }

    /**
     * Store a newly created task.
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $task = Task::create($validated);

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $this->formatTask($task)
        ], 200);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): JsonResponse
    {
        $task->load(['status', 'priority']);

        return response()->json($task);
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $validated = $request->validated();
       
        $task->update($validated);
        $task->load(['status', 'priority']);

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => $this->formatTask($task)
        ]);
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }

    public function formatTask($task): array
    {
        return [
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status?->name,
            'status_label' => $task->status?->label,
            'priority' => $task->priority?->name,
            'priority_label' => $task->priority?->label,
            'due_date' => $task->due_date?->format('Y-m-d'),
            'created_at' => $task->created_at?->format('Y-m-d'),
            'updated_at' => $task->updated_at?->format('Y-m-d'),
        ];
    }

    public function priorities()
    {
        return response()->json(
            Priority::select('id', 'name', 'label')->get()
        );
    }

    public function statuses()
    {
        return response()->json(
            Status::select('id', 'name', 'label')->get()
        );
    }
}
