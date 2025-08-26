<?php
$file = 'application/controllers/Mahasiswa.php';
$content = file_get_contents($file);
$lines = explode("\n", $content);

$brace_count = 0;
$paren_count = 0;
$bracket_count = 0;

for ($i = 0; $i < count($lines); $i++) {
    $line = $lines[$i];
    $line_num = $i + 1;
    
    // Count braces
    $brace_count += substr_count($line, '{');
    $brace_count -= substr_count($line, '}');
    
    // Check for function definitions and see if they have proper braces
    if (preg_match('/function\s+\w+\([^)]*\)\s*{?/', $line)) {
        echo "Line $line_num: " . trim($line) . " (Brace balance: $brace_count)\n";
    }
    
    // Show lines where brace count goes negative (more closing than opening)
    if ($brace_count < 0) {
        echo "ERROR Line $line_num: Negative brace count ($brace_count): " . trim($line) . "\n";
        break;
    }
}

echo "\nFinal brace count: $brace_count\n";
echo "Total lines: " . count($lines) . "\n";
?>
