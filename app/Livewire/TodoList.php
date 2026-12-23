<?php

namespace App\Livewire;

use App\Models\Todo;
use Livewire\Component;

class TodoList extends Component
{
    public string $name = '';
    public string $description = '';
    public string $search = '';
    public string $filter = 'semua';

    // Menambah todo baru
    public function add(): void
    {
        $data = $this->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|max:500',
        ], [
            'name.required' => 'Nama todo wajib diisi.',
            'name.max' => 'Nama todo maksimal 100 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
        ]);

        Todo::create($data);
        $this->reset('name', 'description');
    }

    // Menandai selesai atau belum (fitur tambahan)
    public function toggle(int $id): void
    {
        $todo = Todo::findOrFail($id);
        $todo->update(['is_done' => ! $todo->is_done]);
    }

    // Menghapus todo
    public function delete(int $id): void
    {
        Todo::findOrFail($id)->delete();
    }

    public function render()
    {
        $todos = Todo::query()
            // Pencarian berdasarkan nama
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            // Filter status
            ->when($this->filter === 'aktif', fn ($q) => $q->where('is_done', false))
            ->when($this->filter === 'selesai', fn ($q) => $q->where('is_done', true))
            ->latest('id')
            ->get();

        return view('livewire.todo-list', [
            'todos' => $todos,
            'total' => Todo::count(),
            'done' => Todo::where('is_done', true)->count(),
        ]);
    }
}
