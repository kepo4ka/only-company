<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\On;
use Livewire\Component;

class AlertComponent extends Component
{
    public $message = null;
    public $type = 'success';

    public function mount()
    {
        if (session('success')) {
            $this->show('success', session('success'));
        } elseif (session('error')) {
            $this->show('error', session('error'));
        }
    }

    #[On('show-success')]
    public function showSuccess($data = null)
    {
        $this->show('success', $data);
    }

    #[On('show-error')]
    public function showError($data = null)
    {
        $this->show('error', $data);
    }

    private function show(string $type, $data)
    {
        $this->type = $type;
        $this->message = $this->extractMessage($data);
    }

    private function extractMessage($data): string
    {
        if (is_string($data)) {
            return $data;
        }

        if (is_array($data)) {
            return $data['message']
                ?? $data[0]['message']
                ?? $data[0]
                ?? '';
        }

        return '';
    }

    public function clear()
    {
        $this->message = null;
    }

    public function render()
    {
        return view('livewire.admin.alert-component');
    }
}
