<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\MatchGame;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class LiveComments extends Component
{
    public ?int $sportId = null;

    public ?int $matchId = null;

    #[Validate('required|string|max:100')]
    public string $author_name = '';

    #[Validate('required|string|max:500')]
    public string $message = '';

    public function mount(?int $sportId = null, ?int $matchId = null): void
    {
        $this->sportId = $sportId;
        $this->matchId = $matchId ?? MatchGame::query()
            ->when($sportId, fn ($query) => $query->where('sport_id', $sportId))
            ->orderByDesc('scheduled_at')
            ->value('id');
    }

    public function send(): void
    {
        $this->validate();

        if (! $this->matchId) {
            $this->addError('message', 'Belum ada pertandingan untuk dikomentari.');

            return;
        }

        Comment::create([
            'match_id' => $this->matchId,
            'author_name' => trim($this->author_name),
            'message' => trim($this->message),
            'is_approved' => true,
        ]);

        $this->reset('message');
    }

    public function render(): View
    {
        $comments = Comment::query()
            ->where('is_approved', true)
            ->when($this->matchId, fn ($query) => $query->where('match_id', $this->matchId))
            ->latest()
            ->limit(20)
            ->get();

        return view('livewire.live-comments', compact('comments'));
    }
}
