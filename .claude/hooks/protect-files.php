<?php
// PreToolUse hook: chặn Claude sửa file .env (chứa khóa VNPay, MoMo và thông tin DB).
// Exit 2 -> tool call bị chặn, stderr được gửi cho Claude.
$input = json_decode(stream_get_contents(STDIN), true);
$file  = $input['tool_input']['file_path'] ?? '';
if ($file === '') {
    exit(0);
}

$norm = strtolower(str_replace('\\', '/', $file));
$protected = [
    '/.env' => '.env chứa khóa thanh toán và thông tin DB – hãy để người dùng tự sửa.',
];

foreach ($protected as $needle => $reason) {
    // Match the file itself (…/.env), not .env.example.
    if (str_ends_with($norm, $needle)) {
        fwrite(STDERR, "BLOCKED: $reason ($file)\n");
        exit(2);
    }
}
exit(0);
