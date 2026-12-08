<?php
// PostToolUse hook: chạy `php -l` trên file .php vừa được Edit/Write.
// Lỗi cú pháp -> exit 2, stderr được gửi lại cho Claude để tự sửa.
$input = json_decode(stream_get_contents(STDIN), true);
$file  = $input['tool_input']['file_path'] ?? ($input['tool_response']['filePath'] ?? '');

if ($file === '' || strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'php' || !is_file($file)) {
    exit(0);
}

$cmd = escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file) . ' 2>&1';
exec($cmd, $out, $code);

if ($code !== 0) {
    fwrite(STDERR, "php -l FAILED for $file:\n" . implode("\n", $out) . "\n");
    exit(2);
}
exit(0);
