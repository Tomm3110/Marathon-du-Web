<?php

namespace App\View\Components;

use App\Models\Article;
use Illuminate\View\Component;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class CardButtonLike extends Component {
    public $article;
    public $voteValue;
    public $likesCount;
    public $dislikesCount;

    /**
     * Create a new component instance.
     */
    public function __construct(Article $article)     {
        $this->article = $article;
        $user = Auth::user();
        $currentUserVote = $user ? $article->likes->where('id', $user->id)->first() : null;

        $this->voteValue = $currentUserVote ? $currentUserVote->pivot->nature : null;

        $this->likesCount = $article->likes->where('pivot.nature', 1)->count();
        $this->dislikesCount = $article->likes->where('pivot.nature', 0)->count();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View  {
        return view('components.card-button-like');
    }
}