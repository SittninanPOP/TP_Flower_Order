<?php
// ------------------ CONFIG ------------------ //

// LINE Messaging API Access Token
$access_token = "HFnQl3BuZwBXBThP9Pem6Wt8mOpoXnqbpH0lTOS0Yu2lrnpxANMYfF7M+LaivFsw6KFWnYj2oP6a7saPWTbXAZ17rnXfbge3eg1xCkzMxTkL6UegAbHJ1dmCRfV1KDGmhUZSkpPfFZ8sPIUNygbHfgdB04t89/1O/w1cDnyilFU="; // << ใส่ Token ยาว ๆ ที่ได้จาก LINE Developers

// User ID หรือ Group ID ที่ได้จาก webhook.php
$to = "U54f3f4a25d0f02b0757b5c1f3de57fcd"; // เช่น Uxxxxxxxxxxxxxxxxxxxxxx หรือ Cxxxxxxxxxxxxxxxxxxxxxx

// ข้อความที่จะส่ง
$message = "📌 Test Message\nสวัสดีครับ นี่คือการทดสอบส่งข้อความจาก Benz Thonburi System 🚗🌹";

// ------------------ SEND MESSAGE ------------------ //
$messageData = [
    "to" => $to,
    "messages" => [[
        "type" => "text",
        "text" => $message
    ]]
];

$ch = curl_init("https://api.line.me/v2/bot/message/push");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $access_token
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($messageData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// ------------------ RESULT ------------------ //
if ($httpcode == 200) {
    echo "<h3 style='color:green'>✅ ส่งข้อความ LINE สำเร็จ</h3>";
} else {
    echo "<h3 style='color:red'>❌ ส่งข้อความ LINE ไม่สำเร็จ</h3>";
    echo "<pre>HTTP Code: $httpcode\nResult: $result</pre>";
}
