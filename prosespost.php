<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST Data Received</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .result-box { border: 2px solid #2196F3; padding: 20px; border-radius: 10px; }
        .success { background-color: #d4edda; color: #155724; padding: 15px; margin: 20px 0; }
        .data-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .data-table th, .data-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .data-table th { background-color: #2196F3; color: white; }
        .security-note { background-color: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="result-box">
        <h1> POST Data Successfully Received</h1>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            echo "<div class='success'>";
            echo "<strong> Form submitted using POST method</strong><br>";
            echo "Data is secure and not visible in the URL.";
            echo "</div>";
            
            echo "<h2> Received Data (Hidden from URL):</h2>";
            
            echo "<table class='data-table'>";
            echo "<tr><th>Field</th><th>Value (Sanitized)</th><th>Raw Length</th></tr>";
            
            foreach ($_POST as $key => $value) {
                if ($key == 'password') {
                    $displayValue = '••••••••';
                    $rawLength = strlen($value);
                } else {
                    $displayValue = htmlspecialchars($value);
                    $rawLength = strlen($value);
                }
                
                echo "<tr>
                        <td><strong>$key</strong></td>
                        <td>$displayValue</td>
                        <td>$rawLength characters</td>
                      </tr>";
            }
            echo "</table>";
            
            if (!empty($_POST['name']) && !empty($_POST['email'])) {
                $name = htmlspecialchars($_POST['name']);
                $email = htmlspecialchars($_POST['email']);
                
                echo "<h3> Email Validation:</h3>";
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo "<p style='color: green;'>✓ Valid email format: $email</p>";
                } else {
                    echo "<p style='color: red;'>✗ Invalid email format</p>";
                }
                
                echo "<h3> Password Security:</h3>";
                $password = $_POST['password'];
                $strength = 'Weak';
                if (strlen($password) >= 8) {
                    $strength = 'Medium';
                    if (preg_match('/[A-Z]/', $password) && preg_match('/[0-9]/', $password)) {
                        $strength = 'Strong';
                    }
                }
                echo "<p>Password strength: <strong>$strength</strong></p>";
            }
            
        } else {
            echo "<div class='security-note'>";
            echo "<h3> Access Denied</h3>";
            echo "<p>This page should only be accessed via POST method.</p>";
            echo "<p>Please use the <a href='form-post.php'>POST form</a> to submit data.</p>";
            echo "</div>";
        }
        ?>
        
        <div class="security-note">
            <h3> POST Method Security Advantages:</h3>
            <ul>
                <li>Data not stored in browser history</li>
                <li>Not visible in server logs (if HTTPS)</li>
                <li>Can't be bookmarked with data</li>
                <li>No length limitations in URL</li>
                <li>Required for file uploads</li>
                <li>More secure for sensitive operations</li>
            </ul>
        </div>
        
        <h3> Technical Details:</h3>
        <pre style="background: #f5f5f5; padding: 10px;">
Request Method: <?php echo $_SERVER['REQUEST_METHOD']; ?>
Content Type: <?php echo $_SERVER['CONTENT_TYPE'] ?? 'Not specified'; ?>
Content Length: <?php echo $_SERVER['CONTENT_LENGTH'] ?? 'Unknown'; ?> bytes
Request Time: <?php echo date('Y-m-d H:i:s'); ?>

Total POST parameters: <?php echo count($_POST); ?>
        </pre>
    </div>
</body>
</html>