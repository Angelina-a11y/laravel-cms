<?php

use Livewire\Component;

new class extends Component
{
    public $paginate;

    public function mount($paginate)
    {
        $this->paginate = $paginate;
    }
};
?>

<div>
     {{-- <flux:table :paginate="$paginate"> --}}
    {{-- <flux:table.columns>
        <flux:table.column>Customer</flux:table.column>
        <flux:table.column sortable :sorted="$sortBy === 'date'" :direction="$sortDirection" wire:click="sort('date')">Date</flux:table.column>
        <flux:table.column sortable :sorted="$sortBy === 'status'" :direction="$sortDirection" wire:click="sort('status')">Status</flux:table.column>
        <flux:table.column sortable :sorted="$sortBy === 'amount'" :direction="$sortDirection" wire:click="sort('amount')">Amount</flux:table.column>
    </flux:table.columns> --}}

    {{-- <flux:table.rows>
        @foreach ($paginate as $row)
            <flux:table.row>

                <flux:table.cell>
                    {{ $row->id }}
                </flux:table.cell>

                <flux:table.cell>
                    {{ $row->name }}
                </flux:table.cell>

            </flux:table.row>
        @endforeach
    </flux:table.rows>
</flux:table> --}}


<!-- Livewire component example code...
    use \Livewire\WithPagination;

    public $sortBy = 'date';
    public $sortDirection = 'desc';

    public function sort($column) {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    #[\Livewire\Attributes\Computed]
    public function orders()
    {
        return \App\Models\Order::query()
            ->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
            ->paginate(5);
    }
-->
</div>
