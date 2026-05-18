<?php

namespace App\Livewire;

use App\Models\Note;
use Livewire\Component;
use Livewire\WithPagination;

class Notes extends Component
{
    use WithPagination;

    public function render()
    {
        $notes = Note::orderByDesc('created_at')->paginate(5);

        return view('livewire.notes', [
            'notes' => $notes,
        ]);
    }

    public function edit($id) 
    {
       $this->dispatch('edit-note', id: $id);
    }

    public function delete($id)
    {
        Note::findOrFail($id)->delete();
        session()->flash('success', 'Note deleted successfully');
        return $this->redirectRoute('notes', navigate: true);
    }
}
