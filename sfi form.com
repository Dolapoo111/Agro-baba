<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Landing Page Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container { max-width: 400px; margin: 60px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);}
        h2 { text-align: center; }
        input, textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 12px; background: #4285f4; color: #fff; border: none; border-radius: 4px; font-size: 16px; }
        button:hover { background: #357ae8; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Contact Us</h2>
        <form action="https://formsubmit.co/rsdofollybeefarms001@gmail.com" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
            <!-- Optional: Prevent spam -->
            <input type="hidden" name="_captcha" value="false">
            <!-- Optional: Redirect after submit -->
            <input type="hidden" name="_next" value="https://yourdomain.com/thank-you.html">
            <button type="submit">Send</button>
        </form>
    </div>
</body>
</html>