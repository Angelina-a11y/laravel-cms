<?php

use Livewire\Component;

new class extends Component
{
    public $items = [];

    public function mount($items = [])
    {
        $this->items = collect($items)
        ->map(fn ($item) => [
            'label' => $item['label'] ?? '',
            'href'  => $item['href'] ?? null,
        ])
        ->toArray();
    }
};
?>

<div class="shadow-sm p-6 ">

    <flux:breadcrumbs>
        @foreach($items as $item)
            @if($item['href'])
                <flux:breadcrumbs.item href="{{ $item['href'] }}">
                    {{ $item['label'] }}
                </flux:breadcrumbs.item>
            @else
                <flux:breadcrumbs.item>
                    {{ $item['label'] }}
                </flux:breadcrumbs.item>
            @endif
        @endforeach
    </flux:breadcrumbs>
</div>
