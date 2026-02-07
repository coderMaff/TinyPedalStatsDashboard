<?php
header("Content-Type: text/plain");

/**
 * TinyPedal Config Builder
 * Usage: domain.com/gethash.php?u=maff&p=YourPassword
 */

$user = $_GET['u'] ?? null;
$pass = $_GET['p'] ?? null;

if ($user && $pass) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    
    echo "Copy the text below and save it as 'config.php' on your server:\n\n";
    echo "--- CONFIG.PHP GENERATED ---\n";    
    echo "<?php\n";
    echo "return [\n";
    echo "    'api_user' => '$user',\n";
    echo "    'api_pass_hash' => '$hash'\n";
    echo "];\n\n";
    echo "--- END OF FILE ---\n";
    echo "\nIMPORTANT: Delete this gethash.php file after you are done!";
} else {
    echo "Usage Error: Missing parameters.\n";
    echo "Correct format: gethash.php?u=YOUR_USERNAME&p=YOUR_PASSWORD";
}