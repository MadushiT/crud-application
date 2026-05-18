<?php

namespace App\Livewire;

use App\Models\Note;
use Livewire\Component;
use Livewire\Attributes\On;
use Flux\Flux;

class EditNote extends Component
{
    public $title, $content, $noteId;

    #[On('edit-note')]
    public function edit($id)
    {
        $note = Note::findOrFail($id);
        $this->noteId = $note->id;
        $this->title = $note->title;
        $this->content = $note->content;

        Flux::modal('edit-note')->show();
    }

    public function update()
    {
        $this->validate([
            'title' => 'required|string|max:255|unique:notes,title,' . $this->noteId,
            'content' => 'required|string'
        ]);

        $note = Note::findOrFail($this->noteId);
        $note->update([
            'title' => $this->title,
            'content' => $this->content,
        ]);

        Flux::modal('edit-note')->close();

        session()->flash('success', 'Note updated successfully');

        return $this->redirectRoute('notes', navigate: true);
    }

    public function render()
    {
        return view('livewire.edit-note');
    }
}
