<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    private $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    /**
     * Send message and get response
     */
    public function sendMessage(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'message' => 'required|string|max:1000',
                'session_id' => 'required|string|max:255',
                'language' => 'sometimes|string|in:en,fr,es',
            ]);

            $language = $validated['language'] ?? 'en';
            $sessionId = $validated['session_id'];
            $userMessage = $validated['message'];

            Log::info('Chat message received', [
                'session_id' => $sessionId,
                'language' => $language,
                'message_length' => strlen($userMessage),
            ]);

            // Save user message
            ChatMessage::create([
                'session_id' => $sessionId,
                'role' => 'user',
                'message' => $userMessage,
                'language' => $language,
            ]);

            // Get chatbot response
            $response = $this->chatbotService->getResponse($userMessage, $sessionId, $language);

            Log::info('Chat response generated', [
                'session_id' => $sessionId,
                'response_length' => strlen($response),
            ]);

            return response()->json([
                'success' => true,
                'message' => $response,
                'sessionId' => $sessionId,
            ]);
        } catch (\Exception $e) {
            Log::error('Chat API Error: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get quick reply options
     */
    public function getQuickReplies(Request $request): JsonResponse
    {
        $language = $request->query('language', 'en');
        $quickReplies = $this->chatbotService->getQuickReplies($language);

        return response()->json([
            'success' => true,
            'quickReplies' => $quickReplies,
        ]);
    }

    /**
     * Get conversation history
     */
    public function getHistory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'session_id' => 'required|string|max:255',
        ]);

        $history = $this->chatbotService->getConversationHistory($validated['session_id']);

        return response()->json([
            'success' => true,
            'history' => $history,
        ]);
    }

    /**
     * Escalate conversation to human support
     */
    public function escalate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'session_id' => 'required|string|max:255',
            'reason' => 'sometimes|string|max:500',
        ]);

        $this->chatbotService->escalate(
            $validated['session_id'],
            $validated['reason'] ?? 'Customer requested human support'
        );

        return response()->json([
            'success' => true,
            'message' => 'Your request has been escalated. A human agent will contact you shortly.',
        ]);
    }

    /**
     * Save quick reply as message
     */
    public function saveQuickReply(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'required|string|max:255',
            'language' => 'sometimes|string|in:en,fr,es',
        ]);

        $language = $validated['language'] ?? 'en';

        ChatMessage::create([
            'session_id' => $validated['session_id'],
            'role' => 'user',
            'message' => $validated['message'],
            'language' => $language,
            'is_quick_reply' => true,
        ]);

        // Get response
        $response = $this->chatbotService->getResponse($validated['message'], $validated['session_id'], $language);

        return response()->json([
            'success' => true,
            'message' => $response,
        ]);
    }
}
