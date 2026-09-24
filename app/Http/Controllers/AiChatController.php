<?php

namespace App\Http\Controllers;

use App\Exceptions\AiRateLimitExceededException;
use App\Http\Requests\StoreChatMessageRequest;
use App\Models\AiChatSession;
use App\Services\AiChatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiChatController extends Controller
{
    public function __construct(
        private readonly AiChatService $aiChatService,
    ) {}

    public function index(Request $request): View
    {
        $sessions = $request->user()->aiChatSessions()
            ->withCount('messages')
            ->orderByDesc('updated_at')
            ->get();

        return view('ai-chat.index', ['sessions' => $sessions]);
    }

    public function store(StoreChatMessageRequest $request): RedirectResponse
    {
        try {
            $session = $this->aiChatService->exchange($request->user(), null, $request->input('content'));
        } catch (AiRateLimitExceededException $exception) {
            return redirect()->route('ai-chat.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('ai-chat.show', $session);
    }

    public function show(AiChatSession $session): View
    {
        abort_unless($session->user_id === auth()->id(), 403);

        $sessions = auth()->user()->aiChatSessions()->orderByDesc('updated_at')->get();
        $session->load(['messages' => fn ($query) => $query->orderBy('id')]);

        return view('ai-chat.show', ['sessions' => $sessions, 'activeSession' => $session]);
    }

    public function message(AiChatSession $session, StoreChatMessageRequest $request): RedirectResponse
    {
        abort_unless($session->user_id === auth()->id(), 403);

        try {
            $session = $this->aiChatService->exchange($request->user(), $session, $request->input('content'));
        } catch (AiRateLimitExceededException $exception) {
            return redirect()->route('ai-chat.show', $session)->with('error', $exception->getMessage());
        }

        return redirect()->route('ai-chat.show', $session);
    }
}
