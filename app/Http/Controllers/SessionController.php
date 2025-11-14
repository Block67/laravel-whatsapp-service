<?php

namespace App\Http\Controllers;
use App\Models\Session;
use Illuminate\Http\Request;
use App\Services\NodeWhatsAppService;

class SessionController extends Controller
{
    protected $nodeService;

    public function __construct(NodeWhatsAppService $nodeService)
    {
        $this->nodeService = $nodeService;
    }

    public function create(Request $request)
    {
        $user = $request->get('auth_user');
        
        if ($user->sessions()->count() >= $user->subscription->max_sessions) {
            return response()->json([
                'error' => 'Limite de sessions atteinte pour votre plan'
            ], 403);
        }

        $session = Session::create(['user_id' => $user->id]);

        $result = $this->nodeService->createSession($session->session_id);

        if (isset($result['error'])) {
            $session->delete();
            return response()->json(['error' => $result['error']], 500);
        }

        return response()->json([
            'message' => 'Session créée avec succès',
            'session_id' => $session->session_id,
            'access_token' => $session->access_token,
            'status' => $session->status
        ], 201);
    }

    public function getQR(Request $request, $sessionId)
    {
        $user = $request->get('auth_user');
        
        $session = Session::where('session_id', $sessionId)
                          ->where('user_id', $user->id)
                          ->first();

        if (!$session) {
            return response()->json(['error' => 'Session non trouvée'], 404);
        }

        $result = $this->nodeService->getQR($sessionId);

        if (isset($result['qr'])) {
            $session->update([
                'status' => 'qr',
                'qr_code' => $result['qr']
            ]);
        }

        return response()->json($result);
    }

    public function getStatus(Request $request, $sessionId)
    {
        $user = $request->get('auth_user');
        
        $session = Session::where('session_id', $sessionId)
                          ->where('user_id', $user->id)
                          ->first();

        if (!$session) {
            return response()->json(['error' => 'Session non trouvée'], 404);
        }

        $result = $this->nodeService->getStatus($sessionId);

        if ($result['status'] === 'connected' && isset($result['phone'])) {
            $session->update([
                'status' => 'connected',
                'phone_number' => $result['phone']
            ]);
        }

        return response()->json([
            'session_id' => $sessionId,
            'status' => $result['status'],
            'phone_number' => $session->phone_number
        ]);
    }

    public function list(Request $request)
    {
        $user = $request->get('auth_user');
        
        $sessions = $user->sessions()->get();

        return response()->json([
            'sessions' => $sessions,
            'total' => $sessions->count(),
            'max_sessions' => $user->subscription->max_sessions
        ]);
    }

    public function delete(Request $request, $sessionId)
    {
        $user = $request->get('auth_user');
        
        $session = Session::where('session_id', $sessionId)
                          ->where('user_id', $user->id)
                          ->first();

        if (!$session) {
            return response()->json(['error' => 'Session non trouvée'], 404);
        }

        $this->nodeService->deleteSession($sessionId);
        
        $session->delete();

        return response()->json(['message' => 'Session supprimée avec succès']);
    }
}