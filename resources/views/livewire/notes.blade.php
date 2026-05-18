<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Notes') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage your notes') }}</flux:subheading>
        <flux:separator variant="subtle" />

        <flux:modal.trigger name="create-note">
            <flux:button class="mt-4">Create Note</flux:button>
        </flux:modal.trigger>

        @session('success')
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-5 right-5 bg-green-600 text-white text-sm p-4 rounded-lg shadow-lg z-50"
                role="alert"
            >
                <p>{{ $value }} </p>
            </div>
        @endsession

        <livewire:create-note />
        <livewire:edit-note />

        <div class="overflow-x-auto">
            <table class="table-auto w-full bg-slate-800 shadow-md rounded-md mt-5 text-white">
                <thead class="bg-slate-900">
                    <tr>
                        <th class="px-4 py-2 text-left">Title</th>
                        <th class="px-4 py-2 text-left">Content</th>
                        <th class="px-4 py-2 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notes as $note)
                        <tr class="border-t border-slate-700">
                            <td class="px-4 py-2">{{ $note->title }}</td>
                            <td class="px-4 py-2">{{ Str::limit($note->content, 100) }}</td>
                            <td class="px-4 py-2 text-center space-x-2">
                                <flux:button size="sm" wire:click="edit({{ $note->id }})">Edit</flux:button>
                                <flux:button size="sm" variant="danger" wire:click="delete({{ $note->id }})" wire:confirm="Are you sure?">Delete</flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-2 text-center text-gray-300">No notes found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $notes->links() }}
        </div>
    </div>
</div>
