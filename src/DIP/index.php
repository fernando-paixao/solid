<?php

echo "Dependency Inversion Principle (DIP) Example\n";
echo "============================================\n\n";

// Include the good example
require_once __DIR__ . '/GoodExample.php';

echo "\n\n";

// Include the bad example
require_once __DIR__ . '/BadExample.php';