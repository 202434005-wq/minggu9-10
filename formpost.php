<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST Method Demonstration</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-container { border: 2px solid #2196F3; padding: 20px; border-radius: 10px; }
        .envelope { background-color: #e3f2fd; padding: 15px; margin: 15px 0; border-left: 5px solid #2196F3; }
        label { display: inline-block; width: 100px; margin-bottom: 10px; }
        input, textarea { padding: 8px; width: 250px; margin-bottom: 15px; }
        .submit-btn { background-color: #2196F3; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .info-box { background-color: #f3e5f5; padding: 15px; margin-top: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1> POST Method (Like a Sealed Envelope)</h1>
        <div class="envelope">
            <p><strong>Analogy:</strong> Data is hidden like a letter in a sealed envelope</p>
            <p><strong>URL remains clean:</strong> Only shows <code>process-post.php</code></p>
        </div>
        
        <form action="process-post.php" method="post">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required placeholder="Enter your full name"><br>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required placeholder="example@email.com"><br>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required placeholder="********"><br>
            
            <label for="message">Secret Message:</label><br>
            <textarea id="message" name="message" rows="4" cols="40" placeholder="Type your secret message here..."></textarea><br>
            
            <input type="submit" value="Send via POST" class="submit-btn">
            <input type="reset" value="Clear Form" style="margin-left: 10px;">
        </form>
        
        <div class="info-box">
            <h3> POST Method Characteristics:</h3>
            <ul>
                <li>Data is NOT visible in URL</li>
                <li>Sent in HTTP request body</li>
                <li>No length restrictions (theoretical)</li>
                <li>Cannot be bookmarked</li>
                <li>Required for file uploads</li>
                <li>Example uses: Login forms, registrations, sensitive data</li>
            </ul>
        </div>
    </div>
</body>
</html>