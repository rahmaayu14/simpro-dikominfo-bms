<?php

namespace App\Livewire\Components;

use App\Models\Chatbot as ChatbotModel;
use App\Models\ChatbotNode;
use Livewire\Component;

class Chatbot extends Component
{
    public $isOpen = false;
    public $message = '';
    public $messages = [];
    public $currentNode = null;
    public $breadcrumbs = [];
    public $menuNodes = [];

    public function mount()
    {
        $this->loadRootMenu();
        $this->messages = [
            ['type' => 'bot', 'text' => 'Halo! Pilih menu di bawah atau ketik pertanyaan Anda.']
        ];
    }

    public function loadRootMenu()
    {
        $this->menuNodes = ChatbotNode::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
        $this->currentNode = null;
        $this->breadcrumbs = [];
    }

    public function selectNode($nodeId)
    {
        $node = ChatbotNode::with('children')->find($nodeId);

        if (!$node) {
            return;
        }

        $this->breadcrumbs[] = [
            'id' => $node->id,
            'label' => $node->label
        ];

        $this->messages[] = [
            'type' => 'user',
            'text' => $node->label
        ];

        if ($node->type === 'answer') {
            $this->messages[] = [
                'type' => 'bot',
                'text' => $node->response_text ?? 'Tidak ada informasi tersedia.'
            ];
            $this->menuNodes = [];
            $this->currentNode = $node;
        } else {
            if ($node->children->count() > 0) {
                $this->menuNodes = $node->children;
                $this->currentNode = $node;
                $this->messages[] = [
                    'type' => 'bot',
                    'text' => 'Silakan pilih:'
                ];
            } else {
                $this->messages[] = [
                    'type' => 'bot',
                    'text' => 'Menu tidak tersedia.'
                ];
                $this->loadRootMenu();
            }
        }
    }

    public function goBack()
    {
        if (count($this->breadcrumbs) > 0) {
            array_pop($this->breadcrumbs);

            if (count($this->breadcrumbs) === 0) {
                $this->loadRootMenu();
            } else {
                $lastBreadcrumb = end($this->breadcrumbs);
                $this->selectNode($lastBreadcrumb['id']);
                array_pop($this->breadcrumbs);
            }
        }
    }

    public function resetChat()
    {
        $this->loadRootMenu();
        $this->messages = [
            ['type' => 'bot', 'text' => 'Halo! Pilih menu di bawah atau ketik pertanyaan Anda.']
        ];
    }

    public function toggleChat()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function sendMessage()
    {
        if (empty(trim($this->message))) {
            return;
        }

        $this->messages[] = [
            'type' => 'user',
            'text' => $this->message
        ];

        $tokens = array_filter(
            explode(' ', strtolower($this->message)),
            fn($word) => strlen(trim($word)) >= 3
        );

        $response = null;

        if (!empty($tokens)) {
            $query = ChatbotModel::query();

            foreach ($tokens as $token) {
                $query->orWhere('keyword', 'LIKE', '%' . $token . '%')
                      ->orWhere('question', 'LIKE', '%' . $token . '%');
            }

            $response = $query->first();
        }

        if ($response) {
            $this->messages[] = [
                'type' => 'bot',
                'text' => $response->answer
            ];
        } else {
            $this->messages[] = [
                'type' => 'bot',
                'text' => 'Maaf, saya belum mengerti. Silakan pilih menu atau hubungi admin untuk informasi lebih lanjut.'
            ];
        }

        $this->message = '';
    }

    public function render()
    {
        return view('livewire.components.chatbot');
    }
}
