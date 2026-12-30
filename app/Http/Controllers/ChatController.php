<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Services\AiTutor\Contracts\AiTutorServiceInterface;
use App\Services\AiTutor\DTO\ChatRequestDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    protected AiTutorServiceInterface $aiTutor;

    public function __construct(AiTutorServiceInterface $aiTutor)
    {
        $this->aiTutor = $aiTutor;
    }

    /**
     * Display current chat thread messages.
     */
    public function index(): View
    {
        $thread = ChatThread::firstOrCreate(
            ['user_id' => auth()->id()],
            ['title' => 'New Chat Session']
        );

        // id breaks the tie: a question and its answer are often saved in the same second.
        $messages = $thread->messages()->orderBy('created_at')->orderBy('id')->get();

        return view('chat.index', compact('thread', 'messages'));
    }

    /**
     * Send user message to AI tutor and receive response.
     */
    public function send(Request $request, ChatThread $thread): JsonResponse|RedirectResponse
    {
        if ($thread->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessageText = $request->input('message');

        // Save User Message
        ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'role' => 'user',
            'message' => $userMessageText,
        ]);

        // Get conversation history for context
        // The LAST ten messages, oldest first: ascending with limit(10) sent the first ten
        // of the thread instead, so a long chat lost its recent context.
        $history = $thread->messages()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->values()
            ->map(fn ($msg) => ['role' => $msg->role, 'content' => $msg->message])
            ->toArray();

        // Query AI Service
        $replyText = $this->aiTutor->chatReply(new ChatRequestDTO($userMessageText, $thread->id, $history));

        // Save Assistant Message
        $aiMsg = ChatMessage::create([
            'chat_thread_id' => $thread->id,
            'role' => 'assistant',
            'message' => $replyText,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'reply' => $aiMsg->message,
            ]);
        }

        return redirect()->route('chat.index');
    }
}
