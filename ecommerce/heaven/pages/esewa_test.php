<?php
// Quick test to verify signature generation matches eSewa's expected output
// Expected from docs: message = "total_amount=100,transaction_uuid=11-201-13,product_code=EPAYTEST"
// Expected result:    4Ov7pCI1zIOdwtV2BRMUNjz1upIlT/COTxfLhWvVurE=

$SECRET_KEY = '8gBm/:&EnhH.1/q';
$message    = 'total_amount=100,transaction_uuid=11-201-13,product_code=EPAYTEST';
$signature  = base64_encode(hash_hmac('sha256', $message, $SECRET_KEY, true));

echo '<pre>';
echo "Message:   $message\n";
echo "Signature: $signature\n\n";
echo "Expected:  4Ov7pCI1zIOdwtV2BRMUNjz1upIlT/COTxfLhWvVurE=\n";
echo "Match:     " . ($signature === '4Ov7pCI1zIOdwtV2BRMUNjz1upIlT/COTxfLhWvVurE=' ? '✅ YES' : '❌ NO') . "\n";
echo '</pre>';
