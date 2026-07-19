<?php

use Livewire\Component;
use App\Models\User;

new class extends Component
{
    public $users;

    public function mount()
    {
        $this->users = User::all();
    }
};
?>

<div>

    <livewire:layout.breadcrumb :items="[
        ['label' => 'Home', 'href' => '#'],
        ['label' => 'Users'],
    ]"/>

    <div class="p-6">
        <button  wire:click="$dispatch('sheet-open', {component: 'pages::users.create', title: 'create user'  })">Create User</button>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Name</flux:table.column>
                <flux:table.column>Email</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
                <flux:table.column>Action</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($users as $user)
                    <flux:table.row>
                        <flux:table.cell>{{ $user->name }}</flux:table.cell>
                        <flux:table.cell>{{ $user->email }}</flux:table.cell>
                        <flux:table.cell>
                            <button wire:click="$dispatch('sheet-open', {component: 'pages::users.edit', params: {userId: {{ $user->id }}}, title: 'edit user'  })">Edit</button>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </div>
</div>
