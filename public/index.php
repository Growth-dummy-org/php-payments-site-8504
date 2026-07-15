<?php
// build variant 3

require __DIR__ . '/../src/PaymentsRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Payments</h1>";
echo "<p>You searched for: " . $q . "</p>";
