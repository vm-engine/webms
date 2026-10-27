<?php

declare(strict_types=1);

use Livewire\Component;

new class extends Component
{
    public int $page_id = 0;

    public function render()
    {
        return $this->view()->layout('webms-test::layout');
    }
};
