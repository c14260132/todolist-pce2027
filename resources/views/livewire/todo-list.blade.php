<div class="space-y-6">
    {{-- Ringkasan progres --}}
    <section class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="flex justify-between text-sm font-medium">
            <span>Progres kamu</span>
            <span>{{ $done }} dari {{ $total }} selesai</span>
        </div>
        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200">
            <div class="h-full rounded-full bg-indigo-600 transition-all"
                 style="width: {{ $total ? round($done / $total * 100) : 0 }}%"></div>
        </div>
    </section>

    {{-- Form tambah --}}
    <form wire:submit="add" class="space-y-3 rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-semibold">Tambah todo</h2>
        <div>
            <input wire:model="name" type="text" placeholder="Nama todo"
                   class="w-full rounded-lg border border-slate-300 px-4 py-2 outline-none focus:border-indigo-500">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <textarea wire:model="description" rows="3" placeholder="Deskripsi todo"
                      class="w-full rounded-lg border border-slate-300 px-4 py-2 outline-none focus:border-indigo-500"></textarea>
            @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" wire:loading.attr="disabled"
                class="w-full rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700 sm:w-auto">
            Tambah
        </button>
    </form>

    {{-- Pencarian dan filter --}}
    <div class="flex flex-col gap-3 sm:flex-row">
        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari nama todo..."
               class="flex-1 rounded-lg border border-slate-300 bg-white px-4 py-2 outline-none focus:border-indigo-500">
        <select wire:model.live="filter" class="rounded-lg border border-slate-300 bg-white px-4 py-2">
            <option value="semua">Semua</option>
            <option value="aktif">Belum selesai</option>
            <option value="selesai">Selesai</option>
        </select>
    </div>

    {{-- Daftar todo --}}
    <ul class="space-y-3">
        @forelse ($todos as $todo)
            <li wire:key="todo-{{ $todo->id }}" class="flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm">
                <input type="checkbox" wire:click="toggle({{ $todo->id }})" @checked($todo->is_done)
                       class="mt-1 size-5 shrink-0 accent-indigo-600" aria-label="Tandai selesai">
                <div class="min-w-0 flex-1 break-words">
                    <h3 @class(['font-semibold', 'text-slate-400 line-through' => $todo->is_done])>{{ $todo->name }}</h3>
                    <p class="whitespace-pre-line text-sm text-slate-500">{{ $todo->description }}</p>
                </div>
                <button wire:click="delete({{ $todo->id }})" wire:confirm="Hapus todo ini?"
                        class="shrink-0 rounded-lg px-3 py-1 text-sm text-red-600 hover:bg-red-50">
                    Hapus
                </button>
            </li>
        @empty
            <li class="rounded-2xl border-2 border-dashed border-slate-300 p-8 text-center text-slate-500">
                {{ $total ? 'Tidak ada todo yang cocok.' : 'Belum ada todo. Tambahkan yang pertama!' }}
            </li>
        @endforelse
    </ul>
</div>
