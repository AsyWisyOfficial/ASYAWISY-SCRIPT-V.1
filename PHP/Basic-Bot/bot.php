
<?php
/*
╔══════════════════════════════╗
║      ASYAWISY BASIC BOT      ║
║          VERSION 1.0         ║
║                              ║
║ Developer : AsyaWisya        ║
║ Username  : @asywisy08       ║
║ Language  : PHP              ║
║ Status    : FREE             ║
╚══════════════════════════════╝
*/

error_reporting(0);
date_default_timezone_set('Asia/Makassar');

// =================================
// KONFIGURASI BOT
// =================================

$BOT_TOKEN = "ISI_TOKEN_BOT_KAMU";
$API = "https://api.telegram.org/bot".$BOT_TOKEN."/";

// =================================
// FUNGSI TELEGRAM API
// =================================

function request($method, $data = []) {
    global $API;

    $ch = curl_init($API.$method);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 60
    ]);

    $result = curl_exec($ch);
    curl_close($ch);

    return json_decode($result, true);
}

// =================================
// KIRIM PESAN
// =================================

function sendMessage($chat_id, $text, $keyboard = null) {
    $data = [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => 'HTML'
    ];

    if ($keyboard !== null) {
        $data['reply_markup'] = json_encode($keyboard);
    }

    return request('sendMessage', $data);
}

// =================================
// MENU UTAMA
// =================================

function mainMenu() {
    return [
        'inline_keyboard' => [
            [
                ['text' => '📚 MENU BOT', 'callback_data' => 'menu']
            ],
            [
                ['text' => '🤖 ABOUT BOT', 'callback_data' => 'about'],
                ['text' => '⚙️ STATUS', 'callback_data' => 'status']
            ],
            [
                ['text' => '👨‍💻 DEVELOPER', 'url' => 'https://t.me/asywisy08']
            ]
        ]
    ];
}

// =================================
// PROSES UPDATE TELEGRAM
// =================================

echo "================================\n";
echo "      ASYAWISY BASIC BOT\n";
echo "================================\n";
echo "Bot sedang dijalankan...\n";

$offset = 0;

while (true) {

    $updates = request('getUpdates', [
        'offset' => $offset,
        'timeout' => 30
    ]);

    if (!isset($updates['result'])) {
        sleep(2);
        continue;
    }

    foreach ($updates['result'] as $update) {

        $offset = $update['update_id'] + 1;

        // =========================
        // PESAN BIASA
        // =========================

        if (isset($update['message'])) {

            $message = $update['message'];

            $chat_id = $message['chat']['id'];
            $text = trim($message['text'] ?? '');
            $name = htmlspecialchars(
                $message['from']['first_name'] ?? 'User',
                ENT_QUOTES,
                'UTF-8'
            );

            // START
            if ($text == '/start') {

                $caption =
                    "👋 <b>HALLO $name!</b>\n\n".
                    "Selamat datang di <b>ASYAWISY BASIC BOT</b>!\n\n".
                    "Bot Telegram sederhana berbasis PHP.\n\n".
                    "Gunakan tombol di bawah untuk melihat menu.";

                sendMessage($chat_id, $caption, mainMenu());

            }

            // HELP
            elseif ($text == '/help') {

                sendMessage(
                    $chat_id,
                    "📚 <b>DAFTAR PERINTAH</b>\n\n".
                    "/start - Memulai bot\n".
                    "/help - Bantuan bot\n".
                    "/id - Melihat ID Telegram\n".
                    "/ping - Mengecek respons bot"
                );

            }

            // ID
            elseif ($text == '/id') {

                $user_id = $message['from']['id'];

                sendMessage(
                    $chat_id,
                    "🆔 <b>INFORMASI ID</b>\n\n".
                    "User ID: <code>$user_id</code>\n".
                    "Chat ID: <code>$chat_id</code>"
                );

            }

            // PING
            elseif ($text == '/ping') {

                sendMessage(
                    $chat_id,
                    "🏓 <b>PONG!</b>\n\n".
                    "ASYAWISY BOT sedang aktif."
                );

            }

            // DEFAULT
            elseif ($text != '') {

                sendMessage(
                    $chat_id,
                    "Pesan diterima!\n\n".
                    "Ketik /help untuk melihat bantuan."
                );

            }
        }

        // =========================
        // CALLBACK BUTTON
        // =========================

        if (isset($update['callback_query'])) {

            $callback = $update['callback_query'];

            $chat_id = $callback['message']['chat']['id'];
            $data = $callback['data'];
            $callback_id = $callback['id'];

            request('answerCallbackQuery', [
                'callback_query_id' => $callback_id
            ]);

            if ($data == 'menu') {

                sendMessage(
                    $chat_id,
                    "📚 <b>MENU ASYAWISY BOT</b>\n\n".
                    "/start - Start Bot\n".
                    "/help - Bantuan\n".
                    "/id - Telegram ID\n".
                    "/ping - Cek Bot"
                );

            }

            elseif ($data == 'about') {

                sendMessage(
                    $chat_id,
                    "🤖 <b>ABOUT ASYAWISY BOT</b>\n\n".
                    "Nama: ASYAWISY BASIC BOT\n".
                    "Versi: 1.0\n".
                    "Bahasa: PHP\n".
                    "Developer: AsyaWisya\n".
                    "Lisensi: FREE"
                );

            }

            elseif ($data == 'status') {

                sendMessage(
                    $chat_id,
                    "⚙️ <b>BOT STATUS</b>\n\n".
                    "Status: 🟢 ONLINE\n".
                    "Mode: Long Polling\n".
                    "Platform: Telegram"
                );

            }
        }
    }
}
</>

