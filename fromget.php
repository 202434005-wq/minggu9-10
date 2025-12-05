<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET Method Demonstration</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-container { border: 2px solid #4CAF50; padding: 20px; border-radius: 10px; }
        .postcard { background-color: #e8f5e9; padding: 15px; margin: 15px 0; border-left: 5px solid #4CAF50; }
        label { display: inline-block; width: 80px; margin-bottom: 10px; }
        input { padding: 8px; width: 200px; margin-bottom: 15px; }
        .submit-btn { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .info-box { background-color: #e3f2fd; padding: 15px; margin-top: 20px; border-radius: 5px; }
    </style>
</head>
<body>
        
        <form action="process-get.php" method="get">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required placeholder="Enter your name"><br>
            
            <label for="age">Age:</label>
            <input type="number" id="age" name="age" required min="1" max="120" placeholder="Your age"><br>
            
            <label for="city">City:</label>
            <input type="text" id="city" name="city" placeholder="Optional"><br>
            
            <input type="submit" value="Send via GET" class="submit-btn">
        </form>
        
        <div class="info-box">
            <h3> GET Method Characteristics:</h3>
            <ul>
                <li>Data appears in URL address bar</li>
                <li>Can be bookmarked</li>
                <li>Limited data length (~2048 characters)</li>
                <li>Should be used for idempotent operations</li>
                <li>Example uses: Search forms, filters, pagination</li>
            </ul>
        </div>
        
        <p><a href="form-post.php"> Try POST Method Instead</a></p>
    </div>
</body>
</html>