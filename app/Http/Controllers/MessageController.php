<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\MessageLog;
use Illuminate\Http\Request;
use App\Services\NodeWhatsAppService;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    protected $nodeService;

    public function __construct(NodeWhatsAppService $nodeService)
    {
        $this->nodeService = $nodeService;
    }

    /*===========================================
    =            SEND TEXT MESSAGE              =
    ===========================================*/
    public function sendText(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string',
            'to' => 'required|string',
            'message' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return $this->sendMessage($request, 'text', [
            'to' => $request->to,
            'message' => $request->message
        ]);
    }

    /*===========================================
    =            SEND IMAGE                     =
    ===========================================*/
    public function sendImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string',
            'to' => 'required|string',
            'image' => 'required|string',
            'caption' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return $this->sendMessage($request, 'image', [
            'to' => $request->to,
            'image' => $request->image,
            'caption' => $request->caption
        ]);
    }

    /*===========================================
    =            SEND VIDEO                     =
    ===========================================*/
    public function sendVideo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string',
            'to' => 'required|string',
            'video' => 'required|string',
            'caption' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return $this->sendMessage($request, 'video', [
            'to' => $request->to,
            'video' => $request->video,
            'caption' => $request->caption
        ]);
    }

    /*===========================================
    =            SEND AUDIO                     =
    ===========================================*/
    public function sendAudio(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string',
            'to' => 'required|string',
            'audio' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return $this->sendMessage($request, 'audio', [
            'to' => $request->to,
            'audio' => $request->audio
        ]);
    }

    /*===========================================
    =            SEND DOCUMENT                  =
    ===========================================*/
    public function sendDocument(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string',
            'to' => 'required|string',
            'document' => 'required|string',
            'filename' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return $this->sendMessage($request, 'document', [
            'to' => $request->to,
            'document' => $request->document,
            'filename' => $request->filename
        ]);
    }

    /*===========================================
    =            SEND CONTACT                   =
    ===========================================*/
    public function sendContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|string',
            'to' => 'required|string',
            'contact' => 'required|array'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        return $this->sendMessage($request, 'contact', [
            'to' => $request->to,
            'contact' => $request->contact
        ]);
    }

    /*===========================================
    =          SEND MESSAGE CORE LOGIC          =
    ===========================================*/
    protected function sendMessage(Request $request, $type, $data)
    {
        // User authenticated by API key
        $user = $request->get('auth_user');

        if (!$user) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        // session_id required
        if (!$request->session_id) {
            return response()->json(['error' => 'session_id manquant'], 422);
        }

        // Find user session
        $session = Session::where('user_id', $user->id)
            ->where('session_id', $request->session_id)
            ->first();

        if (!$session) {
            return response()->json(['error' => 'Session non trouvée'], 404);
        }

        //if ($session->status !== 'connected') {
        //  return response()->json(['error' => 'Session non connectée'], 400);
        //}

        // Rate limit check
        $today = now()->startOfDay();
        $messagesCount = MessageLog::whereHas('session', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->whereDate('created_at', $today)->count();

        if ($messagesCount >= $user->subscription->messages_per_day) {
            return response()->json([
                'error' => 'Limite quotidienne de messages atteinte'
            ], 429);
        }

        // Send message through Node and include session_id in payload
        $payload = array_merge($data, [
            'session_id' => $session->session_id
        ]);

        $result = $this->nodeService->sendMessage(
            $session->session_id,
            $type,
            $payload
        );

        $status = isset($result['error']) ? 'failed' : 'sent';

        // Log message
        MessageLog::create([
            'session_id' => $session->id,
            'to' => $data['to'],
            'type' => $type,
            'content' => json_encode($data),
            'status' => $status
        ]);

        return response()->json($result);
    }

    /*===========================================
    =                  STATS                    =
    ===========================================*/
    public function getStats(Request $request)
    {
        $user = $request->get('auth_user');
        $today = now()->startOfDay();

        $todayCount = MessageLog::whereHas('session', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->whereDate('created_at', $today)->count();

        return response()->json([
            'messages_sent_today' => $todayCount,
            'daily_limit' => $user->subscription->messages_per_day,
            'remaining_today' => max(0, $user->subscription->messages_per_day - $todayCount)
        ]);
    }
}
