<?php

namespace App\Livewire\Admin;

use App\Models\ProjectProposal;
use Livewire\Component;
use Livewire\WithPagination;

class ProposalManagement extends Component
{
    use WithPagination;

    public $showRejectModal = false;
    public $showDetailModal = false;
    public $selectedProposalId;
    public $selectedProposal = null;
    public $rejectFeedback = '';

    public function accept($proposalId)
    {
        $proposal = ProjectProposal::findOrFail($proposalId);
        $proposal->accept();

        session()->flash('success', 'Proposal berhasil diterima.');
    }

    public function openRejectModal($proposalId)
    {
        $this->selectedProposalId = $proposalId;
        $this->showRejectModal = true;
        $this->rejectFeedback = '';
    }

    public function closeRejectModal()
    {
        $this->showRejectModal = false;
        $this->selectedProposalId = null;
        $this->rejectFeedback = '';
    }

    public function openDetailModal($proposalId)
    {
        $this->selectedProposal = ProjectProposal::with('user')->find($proposalId);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedProposal = null;
    }

    public function confirmReject()
    {
        $this->validate([
            'rejectFeedback' => 'required|string|min:10',
        ], [
            'rejectFeedback.required' => 'Alasan penolakan wajib diisi.',
            'rejectFeedback.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        $proposal = ProjectProposal::findOrFail($this->selectedProposalId);
        $proposal->reject($this->rejectFeedback);

        session()->flash('success', 'Proposal berhasil ditolak dengan feedback.');

        $this->closeRejectModal();
    }

    public function render()
    {
        $proposals = ProjectProposal::with('user')
            ->orderByRaw("FIELD(status, 'pending', 'accepted', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.proposal-management', [
            'proposals' => $proposals,
        ]);
    }
}

