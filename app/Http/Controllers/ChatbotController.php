<?php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    private const COOKIE_NAME = 'ecotrace_chat_token';
    private const COOKIE_MINUTES = 43200; // 30 days

    public function __construct(protected ChatbotService $chatbotService)
    {
    }

    /**
     * Return persisted chat history for the current visitor or authenticated user.
     */
    public function history(Request $request): JsonResponse
    {
        $token = $this->resolveVisitorToken($request);
        $messages = $this->chatbotService->getHistory($token, $request->user()?->id);

        return response()
            ->json(['messages' => $messages])
            ->withCookie(Cookie::make(self::COOKIE_NAME, $token, self::COOKIE_MINUTES, '/', null, null, true, false, 'Lax'));
    }

    /**
     * Handle a visitor's support question or lead inquiry.
     */
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $token = $this->resolveVisitorToken($request);
        $result = $this->chatbotService->ask(
            trim($validated['message']),
            $token,
            $request->user()?->id
        );

        return response()
            ->json($result)
            ->withCookie(Cookie::make(self::COOKIE_NAME, $token, self::COOKIE_MINUTES, '/', null, null, true, false, 'Lax'));
    }

    /**
     * Clear the visitor's chat history on explicit reset.
     */
    public function clear(Request $request): JsonResponse
    {
        $token = $this->resolveVisitorToken($request);
        $this->chatbotService->clearHistory($token, $request->user()?->id);

        return response()->json(['cleared' => true]);
    }

    protected function resolveVisitorToken(Request $request): string
    {
        foreach ([$request->cookie(self::COOKIE_NAME), $request->header('X-Chat-Token')] as $candidate) {
            $token = (string) $candidate;
            if (preg_match('/^[a-f0-9\-]{20,64}$/i', $token)) {
                return $token;
            }
        }

        return (string) Str::uuid();
    }
}
