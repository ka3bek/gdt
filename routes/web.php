<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Правильные маршруты:
Route::get('/', [PageController::class, 'welcome'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/prices', [PageController::class, 'prices'])->name('prices');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::get('/remont-gidrotransformatorov', [PageController::class, 'howWeRepair'])->name('howWeRepair');

// Форма обратной связи
Route::post('/callback', [PageController::class, 'callback'])->name('callback.submit');

// routes/web.php на site2.com
Route::post('/api/telegram-relay', function (Request $request) {
    // Проверка секретного ключа
    if ($request->header('X-Relay-Key') !== env('TELEGRAM_RELAY_KEY')) {
        return response()->json(['error' => 'Forbidden'], 403);
    }

    // Получаем данные заявки
    $data = $request->all();

    // Отправляем в Telegram (используя ваш существующий код)
    $botToken = config('services.telegram.bot_token');
    $chatId = config('services.telegram.chat_id');

    $message = "Заявка с Selectel:\n" . json_encode($data, JSON_UNESCAPED_UNICODE);

    $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
    $response = Http::post($url, [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML',
    ]);

    return response()->json(['success' => $response->successful()]);
});
