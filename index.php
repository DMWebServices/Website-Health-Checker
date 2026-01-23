<?php
$error = '';
$result = []; // Array to store the outputted URL

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      
    // Get URL from the form, then Validate and sanitize the input URL Field for URLS only
    $domain = trim($_POST['url']);
    $domain = preg_replace('#^https?://#', '', $domain);

    // Validate domain format
    if ( !preg_match('/^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $domain) || !checkdnsrr($domain, "A")) {
        $error = '"' . htmlspecialchars($domain) . '"is not a valid domain name. Please Enter ( example.com )"';    
    } else { 
        $url = 'https://' . $domain;
        $result['url'] = $url; 
    }  
         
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
        <input  type="text"
            name="url"
            placeholder="example.com"
            pattern="^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
            title="Enter a valid domain like example.com"
            value="<?php echo htmlspecialchars($_POST['url'] ?? ''); ?>"
            required>
        <button type="submit">Check Website</button>
    </form>

    <?php 
    if ( $error ) {
       echo $error;
    }
    if ( !empty($result['url'])) {
       echo "<p>You entered: " . htmlspecialchars($result['url']) . "</p>";;
    }
    ?>
</body>
</html>