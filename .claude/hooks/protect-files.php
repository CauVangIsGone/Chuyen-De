<?php
// PreToolUse hook: chặn Claude sửa các file cấu hình thanh toán chứa khóa sandbox (VNPay, MoMo).
// Exit 2 -> tool call bị chặn, stderr được gửi cho Claude.
$input = json_decode(stream_get_contents(STDIN), true);
$file  = $input['tool_input']['file_path'] ?? '';
if ($file === '') {
    exit(0);
}

$norm = strtolower(str_replace('\\', '/', $file));
$protected = [
    '/config/vnpay.php' => 'config/vnpay.php chứa khóa bí mật VNPay – hãy để người dùng tự sửa.',
    '/config/momo.php'  => 'config/momo.php chứa khóa MoMo – hãy để người dùng tự sửa.',
];

foreach ($protected as $needle => $reason) {
    if (str_contains($norm, $needle)) {
        fwrite(STDERR, "BLOCKED: $reason ($file)\n");
        exit(2);
    }
}
exit(0);
