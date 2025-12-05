<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET Data Received</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .result-box { border: 2px solid #4CAF50; padding: 20px; border-radius: 10px; }
        .url-display { background-color: #f1f1f1; padding: 10px; margin: 15px 0; font-family: monospace; word-wrap: break-word; }
        .data-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .data-table th, .data-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .data-table th { background-color: #4CAF50; color: white; }
        .warning { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="result-box">
        <h1> GET Data Successfully Received</h1>
        
        <?php
        if (!empty($_GET)) {
            echo "<h2> Received Data:</h2>";
            
            echo "<table class='data-table'>";
            echo "<tr><th>Parameter</th><th>Value</th><th>Type</th></tr>";
            
            foreach ($_GET as $key => $value) {
                $cleanValue = htmlspecialchars($value);
                $dataType = gettype($value);
                echo "<tr>
                        <td><strong>$key</strong></td>
                        <td>$cleanValue</td>
                        <td>$dataType</td>
                      </tr>";
            }
            echo "</table>";
            if (isset($_GET['name']) && isset($_GET['age'])) {
                $name = htmlspecialchars($_GET['name']);
                $age = (int)$_GET['age'];
                $city = isset($_GET['city']) ? htmlspecialchars($_GET['city']) : 'Unknown';
                
                echo "<h3> Hello, $name!</h3>";
                echo "<p>You are $age years old";
                if ($city != 'Unknown') {
                    echo " from $city";
                }
                echo ".</p>";
                
                if ($age < 18) {
                    echo "<p>You're a minor.</p>";
                } elseif ($age >= 18 && $age < 60) {
                    echo "<p>You're an adult.</p>";
                } else {
                    echo "<p>You're a senior.</p>";
                }
            }
        } else {
            echo "<div class='warning'> No GET data received. Please go back and submit the form.</div>";
        }
        ?>
        
        <div class="warning">
            <h3> Security Notice:</h3>
            <p>GET method exposes data in the URL. <strong>Never use GET for:</strong></p>
            <ul>
                <li>Passwords or sensitive information</li>
                <li>Credit card numbers</li>
                <li>Personal identification numbers</li>
                <li>Large amounts of data</li>
            </ul>
            <p>Data is visible in browser history, server logs, and can be easily shared.</p>
        </div>
        
        <p><a href="form-get.php"> Back to GET Form</a> | <a href="form-post.php">Try POST Method</a></p>
        
        <h3> Debug Information:</h3>
        <pre style="background: #f5f5f5; padding: 10px;">
        </pre>
    </div>
</body>
</html>