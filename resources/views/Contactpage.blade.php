<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
   <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

</head>
<body>

    <header>
        <h1>Contact Us</h1>
    </header>

    <div class="container">
        <h2>Get in Touch</h2>
        <p>
            If you have any questions, suggestions, or feedback, feel free to reach out to us.
        </p>

        <h3>Contact Information</h3>
        <ul>
            <li><strong>Email:</strong> contact@mywebsite.com</li>
            <li><strong>Phone:</strong> +63 900 000 0000</li>
            <li><strong>Address:</strong> Main Street, Philippines</li>
        </ul>

        <h3>Send Us a Message</h3>
        <form>
            <label>Name:</label><br>
            <input type="text" style="width:100%; padding:8px;"><br><br>

            <label>Email:</label><br>
            <input type="email" style="width:100%; padding:8px;"><br><br>

            <label>Message:</label><br>
            <textarea style="width:100%; padding:8px; height:100px;"></textarea><br><br>

            <button type="submit" style="padding:10px 20px; cursor:pointer;">Send</button>
        </form>
    </div>

    <footer>
        &copy; 2025 My Website. All rights reserved.
    </footer>

</body>
</html>
