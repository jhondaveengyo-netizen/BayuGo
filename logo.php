<?php
$logo = 'C:/Users/Admin/AppData/Roaming/Code/agentSessionData/25321f9a-c536-4271-9149-a3e4b0cb489b/attachments/398abda0-4588-422e-a22c-56bcdaed6fd5/Pasted Image.png';

if (!is_readable($logo)) {
    http_response_code(404);
    exit;
}

header('Content-Type: image/png');
header('Cache-Control: public, max-age=86400');
readfile($logo);
