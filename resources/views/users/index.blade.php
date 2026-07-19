<!-- @extends('layouts.app')
@section('content')
    <h1>Users</h1>
    <buton wire:click="$dispatch('sheet-open', { view: 'users.create', params: [source: 'user_index'], title: 'Create User' })">
        Create User
    </buton>
@endsection -->

<x-layouts.app>
    <x-slot:title>Users</x-slot:title>

    <h1>Users</h1>

    <button wire:click="$dispatch('sheet-open', { view: 'users.create', params: {source: 'user_index'}, title: 'Create User' })">
        Create User
    </button>
</x-layouts.app>
