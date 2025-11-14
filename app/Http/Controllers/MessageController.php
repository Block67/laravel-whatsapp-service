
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

    public function sendText(Request $request)
    {
        $validator = Validator::make($request->all(), [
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

    public function sendImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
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

    public function sendVideo(Request $request)
    {
        $validator = Validator::make($request->all(), [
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

    public function sendAudio(Request $request)
    {
        $validator = Validator::make($request->all(), [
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

    public function sendDocument(Request $request)
    {
        $validator = Validator::make($request->all(), [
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

    public function sendContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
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

    protected function sendMessage(Request $request, $type, $data)
    {
        $accessToken = $request->header('X-Access-Token');

        if (!$accessToken) {
            return response()->json(['error' => 'Access Token manquant'], 401);
        }

        $session = Session::where('access_token', $accessToken)->first();

        if (!$session) {
            return response()->json(['error' => 'Session non trouvée'], 404);
        }

        if ($session->status !== 'connected') {
            return response()->json(['error' => 'Session non connectée'], 400);
        }

        $user = $session->user;
        $today = now()->startOfDay();
        $messagesCount = MessageLog::whereHas('session', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->whereDate('created_at', $today)->count();

        if ($messagesCount >= $user->subscription->messages_per_day) {
            return response()->json([
                'error' => 'Limite quotidienne de messages atteinte'
            ], 429);
        }

        $result = $this->nodeService->sendMessage($session->session_id, $type, $data);

        $status = isset($result['error']) ? 'failed' : 'sent';

        MessageLog::create([
            'session_id' => $session->id,
            'to' => $data['to'],
            'type' => $type,
            'content' => json_encode($data),
            'status' => $status
        ]);

        return response()->json($result);
    }

    public function getStats(Request $request)
    {
        $user = $request->get('auth_user');
        $today = now()->startOfDay();

        $todayCount = MessageLog::whereHas('session', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->whereDate('created_at', $today)->count();

        return response()->json([
            'messages_sent_today' => $todayCount,
            'daily_limit' => $user->subscription->messages_per_day,
            'remaining_today' => max(0, $user->subscription->messages_per_day - $todayCount)
        ]);
    }
}
