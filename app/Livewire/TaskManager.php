<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;

class TaskManager extends Component
{
    public $project;
    public $title;
    public $editingTaskId = null;
    public $editingTitle = '';

    // Modal එක සඳහා අලුත් variables
    public $confirmingTaskId = null;
    public $isModalOpen = false;

    public function mount($project)
    {
        $this->project = $project;
    }

    public function addTask()
    {
        $this->validate(['title' => 'required']);
        $this->project->tasks()->create([
            'title' => $this->title,
            'is_completed' => false
        ]);
        $this->title = '';
        $this->project->refresh();
    }

    public function toggleTask($taskId)
    {
        $task = Task::find($taskId);
        if ($task) {
            $task->update(['is_completed' => !$task->is_completed]);
            $this->project->refresh();
        }
    }

    public function startEdit($taskId, $currentTitle)
    {
        $this->editingTaskId = $taskId;
        $this->editingTitle = $currentTitle;
    }

    public function updateTask()
    {
        $this->validate(['editingTitle' => 'required']);
        $task = Task::find($this->editingTaskId);
        if ($task) {
            $task->update(['title' => $this->editingTitle]);
        }
        $this->editingTaskId = null;
        $this->project->refresh();
    }

    // Modal එක පෙන්වන්න පාවිච්චි කරන function එක
    public function triggerConfirm($taskId)
    {
        $this->confirmingTaskId = $taskId;
        $this->isModalOpen = true;
    }

    public function deleteTask($taskId)
    {
        $task = Task::find($taskId);
        if ($task) {
            $task->delete();
            $this->project->refresh();
        }
        $this->isModalOpen = false; // Delete වුණාම Modal එක වහන්න
    }

    public function render()
    {
        return view('livewire.task-manager');
    }
}