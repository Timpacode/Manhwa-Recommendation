<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Splash Screen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="sample/RealIcon.png" type="image/jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
  <style>
   
    body {
      background-color: #222;
      display: flex;
      font-family: 'Montserrat', Arial, sans-serif;
      justify-content: center;
      align-items: center;
      height: 100vh;
      overflow: hidden;
      margin: 0;
    }
    .flex {
      display: flex;
    }
    /* Letter Boxes */
    .letter, .letter2 {
      font-size: 3rem;
      font-weight: bold;
      width: 50px;
      height: 50px;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 5px;
      background: #333;
      border-radius: 5px;
      animation: flip 1.5s infinite;
    }
    .letter {
      color: orange;
    }
    .letter2 {
      color: white;
    }
    /* Flip Animation */
    @keyframes flip {
      0% { transform: rotateY(0deg); }
      50% { transform: rotateY(180deg); }
      100% { transform: rotateY(360deg); }
    }
    /* Loading Text */
    .loading {
      font-size: 1.5rem;
      color: white;
      margin-top: 20px;
      text-align: center;
      animation: blink 1s infinite alternate;
    }
    @keyframes blink {
      from { opacity: 1; }
      to { opacity: 0.5; }
    }

    @media screen and (max-width: 600px) {
       
      .letter, .letter2 {
        font-size: 2rem;
        width: 20px;
        height: 20px;
        margin: 3px;
      }
      .loading {
        font-size: 1.2rem;
        margin-top: 10px;
      }
    }
  </style>
  <script>
    // Redirect to sample.html after 3 seconds
    setTimeout(function() {
      window.location.href = 'sample.php'; 
    }, 3000);
  </script>
</head>
<body>
  <div>
    <div class="flex">
      <div class="letter2" style="animation-delay: 0s;">M</div>
      <div class="letter2" style="animation-delay: 0.1s;">A</div>
      <div class="letter2" style="animation-delay: 0.2s;">N</div>
      <div class="letter2" style="animation-delay: 0.3s;">H</div>
      <div class="letter2" style="animation-delay: 0.4s;">W</div>
      <div class="letter2" style="animation-delay: 0.5s;">A</div>
      <div class="letter" style="animation-delay: 0.6s;">H</div>
      <div class="letter" style="animation-delay: 0.7s;">A</div>
      <div class="letter" style="animation-delay: 0.8s;">V</div>
      <div class="letter" style="animation-delay: 0.9s;">E</div>
      <div class="letter" style="animation-delay: 1s;">N</div>
    </div>
    <div class="loading">Loading...</div>
  </div>
</body>
</html>
