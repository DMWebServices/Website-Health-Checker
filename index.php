<?php
$result = []; // Array to store the outputted URL

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the URL from the form
    $url = $_POST['url'];

    // Test protocol (http:// or https://)
    if ( !preg_match('#^https?://#', $url)) {
        $url = 'https://' . $url;
    }

    $result['url'] = $url;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Health Checker</title>
</head>
<body>
    <form method="POST" class="form">
        <input type="text" name="url" placeholder="https://example.com" required>
        <button type="submit">Check Website</button>
    </form>

    <?php 

    if ( !empty($result['url'])) {
        echo "<p>You entered: " . htmlspecialchars($result['url']) . "</p>";
    }
    ?>
</body>
</html>