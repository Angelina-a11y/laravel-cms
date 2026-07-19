<?php

use Livewire\Component;
use App\Models\User;


new class extends Component
{
    #[Validate('required')]
    public $name;

    #[Validate('required')]
    public $email;

    #[Validate('required')]
    public $password;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'nullable',
    ];

    public function store()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password ? bcrypt($this->password) : null,

        ]);

        $this->reset();

        // $this->dispatch('$refresh')->to('pages.users.index');

        // $this->emit('sheet-close');
    }
};
?>

<div>
    <livewire:layout.breadcrumb :items="[
        ['label' => 'Home', 'href' => '#'],
        ['label' => 'Users', 'href' => '#'],
        ['label' => 'New User']
    ]"/>

    <div class="p-6">
        <button  wire:click="$dispatch('sheet-open', {component: 'pages::users.index', title: 'Data user'  })">Data User</button>
        <flux:card class="space-y-6">
        <form wire:submit.prevent="store">
            <div class="mb-4">
                <flux:input type="text" label="name" wire:model='name' />
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <flux:input type="email" label="email" wire:model='email' />
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <flux:input type="password" label="password" wire:model='password' />
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Create User</button>
        </form>
    </div>
    </flux:card>
</div>
