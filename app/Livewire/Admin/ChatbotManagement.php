<?php

namespace App\Livewire\Admin;

use App\Models\ChatbotNode;
use Livewire\Component;
use Livewire\WithPagination;

class ChatbotManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editingId = null;

    public $label = '';
    public $response_text = '';
    public $type = 'answer';
    public $parent_id = null;
    public $is_active = true;
    public $order = 0;

    protected function rules()
    {
        return [
            'label' => 'required|string|max:255',
            'response_text' => 'nullable|string',
            'type' => 'required|in:menu,answer',
            'parent_id' => 'nullable|exists:chatbot_nodes,id',
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ];
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $node = ChatbotNode::findOrFail($id);
        $this->editingId = $node->id;
        $this->label = $node->label;
        $this->response_text = $node->response_text ?? '';
        $this->type = $node->type;
        $this->parent_id = $node->parent_id;
        $this->is_active = $node->is_active;
        $this->order = $node->order;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'label' => $this->label,
            'response_text' => $this->response_text ?: null,
            'type' => $this->type,
            'parent_id' => $this->parent_id ?: null,
            'is_active' => $this->is_active,
            'order' => $this->order,
        ];

        if ($this->editingId) {
            $node = ChatbotNode::findOrFail($this->editingId);
            $node->update($data);
            session()->flash('success', 'Node chatbot berhasil diperbarui.');
        } else {
            ChatbotNode::create($data);
            session()->flash('success', 'Node chatbot berhasil ditambahkan.');
        }

        $this->resetForm();
        $this->showModal = false;
    }

    public function delete($id)
    {
        ChatbotNode::findOrFail($id)->delete();
        session()->flash('success', 'Node chatbot berhasil dihapus.');
    }

    public function closeModal()
    {
        $this->resetForm();
        $this->showModal = false;
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->label = '';
        $this->response_text = '';
        $this->type = 'answer';
        $this->parent_id = null;
        $this->is_active = true;
        $this->order = 0;
        $this->resetValidation();
    }

    public function render()
    {
        $nodes = ChatbotNode::when($this->search, function ($query) {
                $query->where('label', 'like', '%' . $this->search . '%')
                      ->orWhere('response_text', 'like', '%' . $this->search . '%');
            })
            ->with('parent')
            ->orderBy('parent_id')
            ->orderBy('order')
            ->paginate(15);

        $parentOptions = ChatbotNode::where('type', 'menu')
            ->where('is_active', true)
            ->orderBy('label')
            ->get();

        return view('livewire.admin.chatbot-management', compact('nodes', 'parentOptions'));
    }
}

