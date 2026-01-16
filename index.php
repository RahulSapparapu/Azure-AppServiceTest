<!DOCTYPE html>  
<html lang="en">  
<head>  
  <meta charset="UTF-8">  
  <meta name="viewport" content="width=device-width, initial-scale=1.0">  
  <title>Hey Rahul!</title>  
  <style>  
    /* General Reset */  
    * {  
      margin: 0;  
      padding: 0;  
      box-sizing: border-box;  
    }  
  
    /* Body Styling */  
    body {  
      font-family: 'Arial', sans-serif;  
      background: linear-gradient(135deg, #89CFF0, #FFD700);  
      height: 100vh;  
      display: flex;  
      justify-content: center;  
      align-items: center;  
      overflow: hidden;  
    }  
  
    /* Main Container */  
    .container {  
      text-align: center;  
      padding: 50px;  
      border-radius: 15px;  
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);  
      background: rgba(255, 255, 255, 0.8);  
      animation: fadeIn 2s;  
    }  
  
    /* Text Styling */  
    .title {  
      font-size: 3rem;  
      font-weight: bold;  
      color: #333;  
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);  
    }  
  
    .subtitle {  
      margin-top: 20px;  
      font-size: 1.5rem;  
      color: #555;  
    }  
  
    /* Button Styling */  
    .button {  
      display: inline-block;  
      margin-top: 40px;  
      padding: 10px 20px;  
      font-size: 1.2rem;  
      color: #fff;  
      text-decoration: none;  
      border-radius: 25px;  
      background: linear-gradient(90deg, #FF6347, #FF4500);  
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);  
      transition: all 0.3s ease;  
      cursor: pointer;  
    }  
  
    .button:hover {  
      transform: scale(1.1);  
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);  
    }  
  
    /* Popup Styling */  
    .popup {  
      position: fixed;  
      top: 50%;  
      left: 50%;  
      transform: translate(-50%, -50%);  
      width: 300px;  
      background: white;  
      border-radius: 10px;  
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);  
      padding: 20px;  
      text-align: center;  
      display: none;  
    }  
  
    .popup h2 {  
      margin-bottom: 10px;  
      font-size: 1.5rem;  
      color: #333;  
    }  
  
    .popup p {  
      margin-bottom: 20px;  
      font-size: 1rem;  
      color: #555;  
    }  
  
    .close-btn {  
      padding: 10px 20px;  
      font-size: 1rem;  
      color: #fff;  
      background: #FF6347;  
      border: none;  
      border-radius: 5px;  
      cursor: pointer;  
      transition: all 0.3s ease;  
    }  
  
    .close-btn:hover {  
      background: #FF4500;  
    }  
  
    /* Animation */  
    @keyframes fadeIn {  
      from {  
        opacity: 0;  
        transform: translateY(-20px);  
      }  
      to {  
        opacity: 1;  
        transform: translateY(0);  
      }  
    }  
  </style>  
</head>  
<body>  
  <div class="container">  
    <h1 class="title"><?php echo "Hey Rahul,"; ?></h1>  
    <p class="subtitle"><?php echo "This page is up and running!"; ?></p>  
    <button class="button" onclick="showPopup()">Click Me</button>  
  </div>  
  
  <!-- Popup -->  
  <div class="popup" id="popup">  
    <h2>Popup Message</h2>  
    <p>The button also works!</p>  
    <button class="close-btn" onclick="closePopup()">Close</button>  
  </div>  
  
  <script>  
    // Show the popup  
    function showPopup() {  
      const popup = document.getElementById('popup');  
      popup.style.display = 'block';  
    }  
  
    // Close the popup  
    function closePopup() {  
      const popup = document.getElementById('popup');  
      popup.style.display = 'none';  
    }  
  </script>  
</body>  
</html>  