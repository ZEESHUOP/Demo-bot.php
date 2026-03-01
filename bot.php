<?php

// ================= CONFIG =================
$TOKEN = "8022981507:AAGOoKHJQOfeRja3bMxhVDm3kxIpkD5eRUQ";
$SECRET_KEY = "8881";
$MAX_ATTEMPTS = 3;
$OWNER_URL = "https://t.me/SKYxDARK007";
$WEBAPP_URL = "https://chat.wrmgpt.com/chat/c6dd2f3d-5ac9-4346-9585-788d65b58ab0";
// ==========================================

$API_URL = "https://api.telegram.org/bot$TOKEN/";

$STATE_FILE = "state.json";
$ATTEMPTS_FILE = "attempts.json";

// Load storage
$waitingForKey = file_exists($STATE_FILE) ? json_decode(file_get_contents($STATE_FILE), true) : [];
$attempts = file_exists($ATTEMPTS_FILE) ? json_decode(file_get_contents($ATTEMPTS_FILE), true) : [];

function saveData($file, $data) {
    file_put_contents($file, json_encode($data));
}

function bot($method, $data = []) {
    global $API_URL;
    $ch = curl_init($API_URL . $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_exec($ch);
    curl_close($ch);
}

function sleep_ms($milliseconds) {
    usleep($milliseconds * 1000);
}

// Get incoming update
$update = json_decode(file_get_contents("php://input"), true);

if (!$update) exit;

if (!isset($update["message"])) exit;

$chatId = $update["message"]["chat"]["id"];
$text = $update["message"]["text"] ?? "";

// /start command
if ($text === "/start") {

    $attempts[$chatId] = 0;
    $waitingForKey[$chatId] = true;

    bot("sendMessage", [
        "chat_id" => $chatId,
        "text" => "𝐄𝐧𝐭𝐞𝐫 𝐀𝐜𝐜𝐞𝐬𝐬 𝐊𝐞𝐲",
        "parse_mode" => "Markdown"
    ]);

    saveData($STATE_FILE, $waitingForKey);
    saveData($ATTEMPTS_FILE, $attempts);
    exit;
}

// Ignore if not waiting
if (!isset($waitingForKey[$chatId])) exit;
if (strpos($text, "/") === 0) exit;

if (!isset($attempts[$chatId])) $attempts[$chatId] = 0;
if ($attempts[$chatId] >= $MAX_ATTEMPTS) exit;

// Correct key
if ($text === $SECRET_KEY) {

    unset($waitingForKey[$chatId]);
    loadingAnimation($chatId, true);

} else {

    $attempts[$chatId]++;
    loadingAnimation($chatId, false);

    if ($attempts[$chatId] >= $MAX_ATTEMPTS) {

        unset($waitingForKey[$chatId]);

        bot("sendMessage", [
            "chat_id" => $chatId,
            "text" => "🚫 *Access Locked*\n\nContact For Bot Access:\n👉 [Owner]($OWNER_URL)",
            "parse_mode" => "Markdown",
            "disable_web_page_preview" => true
        ]);
    }
}

saveData($STATE_FILE, $waitingForKey);
saveData($ATTEMPTS_FILE, $attempts);


// ================= LOADING FUNCTION =================
function loadingAnimation($chatId, $success) {

    global $TOKEN, $WEBAPP_URL;

    $api = "https://api.telegram.org/bot$TOKEN/";

    $msg = json_decode(file_get_contents($api . "sendMessage?chat_id=$chatId&text=" . urlencode("🟩 Loading...\n[          ] 0%")), true);

    $messageId = $msg["result"]["message_id"];

    for ($i = 1; $i <= 100; $i += 5) {

        $blocks = floor($i / 10);
        $bar = str_repeat("█", $blocks) . str_repeat(" ", 10 - $blocks);

        bot("editMessageText", [
            "chat_id" => $chatId,
            "message_id" => $messageId,
            "text" => "🟩 Loading...\n[$bar] $i%"
        ]);

        sleep_ms(120);
    }

    if (!$success) {

        bot("editMessageText", [
            "chat_id" => $chatId,
            "message_id" => $messageId,
            "text" => "🚨 𝐖𝐑𝐎𝐍𝐆 𝐊𝐄𝐘 🚨",
            "parse_mode" => "Markdown"
        ]);

        return;
    }

    bot("editMessageText", [
        "chat_id" => $chatId,
        "message_id" => $messageId,
        "text" => "✅ 𝐀𝐂𝐂𝐄𝐒𝐒 𝐆𝐑𝐀𝐍𝐓𝐄𝐃 ✅",
        "parse_mode" => "Markdown"
    ]);

    bot("sendPhoto", [
        "chat_id" => $chatId,
        "photo" => "https://i.ibb.co/0y4tgKnb/IMG-20260301-212405-285.jpg"
    ]);

    bot("sendMessage", [
        "chat_id" => $chatId,
        "text" => "𝐆𝐞𝐭 𝐅𝐫𝐞𝐞 𝐎𝐟 𝐂𝐨𝐬𝐭 𝐖𝐨𝐫𝐦 𝐆𝐩𝐭 𝐀𝐜𝐜𝐞𝐬𝐬 𝐃𝐞𝐯𝐞𝐥𝐨𝐩𝐞𝐝 𝐁𝐲 𝐙𝐄𝐄𝐒𝐇𝐀𝐍 𝐇𝐀𝐂𝐊𝐄𝐑 @𝐒𝐊𝐘𝐱𝐃𝐀𝐑𝐊𝟎𝟎𝟕",
        "reply_markup" => json_encode([
            "inline_keyboard" => [
                [
                    [
                        "text" => "☠️ 𝐀𝐂𝐂𝐄𝐒𝐒 𝐔𝐍𝐋𝐎𝐂𝐊𝐄𝐃 ☠️",
                        "web_app" => [
                            "url" => $WEBAPP_URL
                        ]
                    ]
                ]
            ]
        ])
    ]);
}
?>