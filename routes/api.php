
<?php

use Illuminate\Support\Facades\DB;
use App\Http\Middleware\CheckApiKey;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckSubscription;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SessionController;

// Routes publiques
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'getApiKey']);

// Routes protégées par API Key
Route::middleware([CheckApiKey::class, CheckSubscription::class])->group(function () {

     // Sessions
     Route::prefix('sessions')->group(function () {
          Route::post('/', [SessionController::class, 'create']);
          Route::get('/', [SessionController::class, 'list']);
          Route::get('/{sessionId}/qr', [SessionController::class, 'getQR']);
          Route::get('/{sessionId}/status', [SessionController::class, 'getStatus']);
          Route::delete('/{sessionId}', [SessionController::class, 'delete']);
     });

     // Messages
     Route::prefix('messages')->group(function () {
          Route::post('/text', [MessageController::class, 'sendText']);
          Route::post('/image', [MessageController::class, 'sendImage']);
          Route::post('/video', [MessageController::class, 'sendVideo']);
          Route::post('/audio', [MessageController::class, 'sendAudio']);
          Route::post('/document', [MessageController::class, 'sendDocument']);
          Route::post('/contact', [MessageController::class, 'sendContact']);
          Route::get('/stats', [MessageController::class, 'getStats']);
     });
});

// Health check
Route::get('/health', function () {
     return response()->json([
          'success' => true,
          'status' => 'ok ok ok',
          'service' => 'WhatsApp API',
          'version' => '2.0.0',
          'timestamp' => now(),
          'database' => DB::connection()->getDatabaseName()
     ]);
});
