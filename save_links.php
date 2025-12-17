<?php
// save_links.php
$data = json_decode(file_get_contents('php://input'), true);

if ($data && isset($data['Links'])) {
    // Write the file and lock it
    $result = file_put_contents('links.json', json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
    if ($result !== false) {
        clearstatcache(true, 'links.json');
        echo "OK";
    } else {
        http_response_code(500);
        echo "Error: Could not write to links.json. Check permissions.";
    }
} else {
    http_response_code(400);
    echo "Error: Invalid JSON data.";
}
?>