<?php
// PreToolUse hook: chặn Claude sửa thư viện bên thứ ba (carbon/) và file cấu hình thanh toán VNPay.
// Exit 2 -> tool call bị chặn, stderr được gửi cho Claude.
$input = json_decode(stream_get_contents(STDIN), true);
$file  = $input['tool_input']['file_path'] ?? '';
if ($file === '') {
    exit(0);
}

$norm = strtolower(str_replace('\\', '/', $file));
$protected = [
    '/carbon/'            => 'carbon/ là thư viện bên thứ ba (vendor) – không sửa trực tiếp.',
    '/api/config_vnp.php' => 'api/config_vnp.php chứa khóa bí mật VNPay – hãy để người dùng tự sửa.',
];

foreach ($protected as $needle => $reason) {
    if (str_contains($norm, $needle)) {
        fwrite(STDERR, "BLOCKED: $reason ($file)\n");
        exit(2);
    }
}
exit(0);
