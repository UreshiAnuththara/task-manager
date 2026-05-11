<?php

use Livewire\Component;

new class extends Component
{
    public $project; // Project object eka
public $title;   // Aluth task title eka

public function mount($project) {
    $this->project = $project;
}

public function addTask() {
    $this->validate(['title' => 'required']); 
    
    $this->project->tasks()->create([
        'title' => $this->title,
        'is_completed' => false
    ]);

    $this->title = ''; // Input field eka clear karanna
    $this->project->refresh(); 
}

public function toggleTask($taskId) {
    $task = \App\Models\Task::find($taskId);
    $task->update(['is_completed' => !$task->is_completed]); 
}

public function deleteTask($taskId) {
    \App\Models\Task::find($taskId)->delete(); 
    $this->project->refresh();
}
};
?>

<div>
    {{-- Simplicity is the ultimate sophistication. - Leonardo da Vinci --}}
</div>