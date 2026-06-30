<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manhwa Haven</title>
    <link rel="icon" href="sample/RealIcon.png" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Trending.css">
    <link rel="stylesheet" href="Contact.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<body>
    <!-- Logo and Header -->
    <div>
        <span class="logo">MANHWA<span class="highlight">HAVEN</span></span>
        <div class="underline"></div>
    </div>
    
    <header class="header">
        <h4>
            <a href="Manhwalist.php">MANHWA LIST</a>
            <a href="Trending.php">TRENDING</a>
            <a href="sample.php">HOME</a>
            <a href="editprofile.php">PROFILE</a>
            <a href="ContactUs.php">CONTACT US</a>
        </h4>
    </header>

    <div class="underline"></div>
    <div class="highlight">CONTACT US</div>
    <div class="underline"></div>

    <!-- Main Container -->
    <div class="container">
        <div class="main">
            <div class="contactContainer">
                <!-- Column 1: Profile Image -->
                <img src="Profile.jpg" alt="Profile Image">

                <!-- Column 2: Contact Information -->
                <div class="contactContent">
                    <h1>Contact Information</h1>
                    <h3>Email: jericdulay<br>009@gmail.com</h3>
                    <h3>Phone: 09771295540</h3>
                    <h3>Facebook: Jeric Frigillana Dulay</h3>
                </div>

                <!-- Address -->
                <div class="contactContent">
                    <h1>Address</h1>
                    <h3>MANHWA HAVEN</h3>
                    <h3>4324 Banayad St.</h3>
                    <h3>Orangutan City, Gorilla Country</h3>
                </div>

                <!-- Social Media Links -->
                <div class="contactContent">
                    <h1>Follow us</h1>
                    <h3>Facebook: <a href="#">MANHWAHAVEN</a></h3>
                    <h3>Instagram: <a href="#">@ManhwaHaven</a></h3>
                    <h3>Twitter: <a href="#">@ManhwaHaven</a></h3>
                </div>

                <!--  Chat Box -->
                <button class="chatToggle" onclick="toggleChat()">Contact us</button>
                
                <div id="chatContainer" class="chatContainer">
                    <div class="chatHeader" onclick="toggleChat()">Chat with us!</div>
                    <div class="chatMessages" id="chatMessages"></div>
                    <div class="chatInput">
                        <input type="text" id="messageInput" placeholder="Type your message...">
                        <button onclick="sendMessage()">Send</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        © 2025 Manhwa Haven. All rights reserved.
    </footer>


    <script src="Code Contact.js"></script>
</body>
</html>
