<?php
// Test object vs array access
echo "Testing object vs array access...\n";

// Simulate active_config as object (seperti yang dikembalikan get_active_config)
$active_config = (object) [
    'tahun_ajar_id' => 1,
    'batch_id' => 2,
    'tahun_ajar_label' => '2024/2025',
    'nama_batch' => 'Batch 1'
];

echo "Object access:\n";
echo "tahun_ajar_id: " . $active_config->tahun_ajar_id . "\n";
echo "batch_id: " . $active_config->batch_id . "\n";

// Test yang salah (ini yang menyebabkan error sebelumnya)
try {
    echo "\nArray access (akan error):\n";
    echo "tahun_ajar_id: " . $active_config['tahun_ajar_id'] . "\n";
} catch (Error $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\nTest completed. Error sudah diperbaiki dengan menggunakan -> instead of []\n";
?>
