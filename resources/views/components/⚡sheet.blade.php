<?php

use Livewire\Component;
use Livewire\Attributes\On;


new class extends Component
{
    public bool $open = false;

    public string $component;
    public array $params = [];
    public string $title = '';

    #[On('sheet-open')]
    public function open($component, $params = [], $title = '')
    {
        $this->component = $component;
        $this->params = $params;
        $this->title = $title;
        $this->open = true;

    }

    #[On('sheet-close')]
    public function close()
    {
        $this->reset(['open', 'component', 'params', 'title']);

    }
};
?>

<div>

    @if($open)


            <!-- Sheet -->
            <aside
                x-show="open"
                x-transition
                class="min-w-md max-w-lg h-screen shrink-0 bg-white border-gray-200/75 shadow-xl"
            >
                <div class="flex items-center justify-between border-b p-5">
                    <h2>{{ $title }}</h2>

                    <button wire:click="close">
                        ✕
                    </button>
                </div>

                <div class="p-5">
                    @if($component)
                        <livewire:is :component="$component" :key="$component" />
                    @endif
                </div>
            </aside>

    @endif

</div>
