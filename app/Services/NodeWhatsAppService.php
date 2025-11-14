<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class NodeWhatsAppService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('NODE_WHATSAPP_URL', 'http://localhost:3000');
    }

    /*===========================================
    =            CREATE SESSION                 =
    ===========================================*/
    public function createSession($sessionId)
    {
        try {
            $response = Http::timeout(10)->post("{$this->baseUrl}/session/create", [
                'session_id' => $sessionId
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return ['error' => 'Impossible de créer la session: ' . $e->getMessage()];
        }
    }

    /*===========================================
    =            GET QR CODE                     =
    ===========================================*/
    public function getQR($sessionId)
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/session/qr/{$sessionId}");
            return $response->json();
        } catch (\Exception $e) {
            return ['error' => 'Impossible de récupérer le QR code'];
        }
    }

    /*===========================================
    =            GET SESSION STATUS             =
    ===========================================*/
    public function getStatus($sessionId)
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/session/status/{$sessionId}");
            return $response->json();
        } catch (\Exception $e) {
            return ['status' => 'disconnected'];
        }
    }

    /*===========================================
    =            DELETE SESSION                  =
    ===========================================*/
    public function deleteSession($sessionId)
    {
        try {
            Http::timeout(10)->delete("{$this->baseUrl}/session/delete/{$sessionId}");
        } catch (\Exception $e) {
            // Ignore errors
        }
    }

    /*===========================================
    =            SEND MESSAGE                    =
    ===========================================*/
    public function sendMessage($sessionId, $type, $data)
    {
        try {
            // Fusionner session_id, type et data au même niveau
            $payload = array_merge($data, [
                'session_id' => $sessionId,
                'type' => $type
            ]);

            $response = Http::timeout(30)->post("{$this->baseUrl}/message/send", $payload);

            return $response->json();
        } catch (\Exception $e) {
            return ['error' => 'Impossible d\'envoyer le message: ' . $e->getMessage()];
        }
    }
}
