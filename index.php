<!DOCTYPE html>
<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 1 Jan 2000 00:00:00 GMT");
?>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css"
      rel="stylesheet"
    />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2Lh3rWz8gI2F+H08M7hK/XwD/90fIqB6G7Vq/R4vT8+BqXz9bJg8Cg==" 
    crossorigin="anonymous" 
    referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/emoji-mart@5.5.2/dist/browser.js"></script>
    <link rel="stylesheet" href="styles.css" />
    <title>Reserva Capstone</title>
  </head>
  <body>
    <header class="header">
    <nav>
        <div class="nav__bar">
          <div class="logo">
            <a href="#"><img src="assets/reserva_logo3.png" alt="logo" /></a>
          </div>
          <div class="nav__menu__btn" id="menu-btn">
            <i class="ri-menu-line"></i>
          </div>
        </div>
        <ul class="nav__links" id="nav-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#service">Services</a></li>
          <li><a href="#explore">Explore</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="book.php">Book Now</a></li>
        </ul>
      </nav>
      <div class="section__container header__container" id="home">
        <p>Simple - Unique - Friendly</p>
        <h1>Make Yourself At Home<br />In Our <span>Hotel</span>.</h1>
      </div>
    </header>

    <section class="section__container about__container" id="about">
      <div class="about__image">
        <img src="assets/about.png" alt="about" />
      </div>
      <div class="about__content">
        <p class="section__subheader">ABOUT US</p>
        <h2 class="section__header">The Best Holidays Start Here!</h2>
        <p class="section__description">
          With a focus on quality accommodations, personalized experiences, and
          seamless booking, our platform is dedicated to ensuring that every
          traveler embarks on their dream holiday with confidence and
          excitement.
        </p>
        <div class="about__btn">
          <button class="btn">Read More</button>
        </div>
      </div>
    </section>


    <section class="service" id="service">
      <div class="section__container service__container">
        <div class="service__content">
          <p class="section__subheader">SERVICES</p>
          <h2 class="section__header">Strive Only For The Best.</h2>
          <ul class="service__list">
            <li>
              <span><i class="ri-shield-star-line"></i></span>
              High Class Security
            </li>
            <li>
              <span><i class="ri-24-hours-line"></i></span>
              24 Hours Room Service
            </li>
          </ul>
        </div>
      </div>
    </section>

    <section class="section__container banner__container">
      <div class="banner__content">
        <div class="banner__card">
          <h4>25+</h4>
          <p>Properties Available</p>
        </div>
        <div class="banner__card">
          <h4>350+</h4>
          <p>Bookings Completed</p>
        </div>
        <div class="banner__card">
          <h4>600+</h4>
          <p>Happy Customers</p>
        </div>
      </div>
    </section>

    <section class="explore" id="explore">
      <p class="section__subheader">EXPLORE</p>
      <h2 class="section__header">What's New Today.</h2>
      <div class="explore__bg">
        <div class="explore__content">
          <p class="section__description">10th MAR 2023</p>
          <h4>A New Menu Is Available In Our Hotel.</h4>
          <button class="btn">Continue</button>
        </div>
      </div>
    </section>
    <footer class="footer" id="contact">
      <div class="section__container footer__container">
        <div class="footer__col">
          <div class="logo">
            <a href="#home"><img src="assets/images.jpeg" alt="logo" /></a>
          </div>
          <p class="section__description">
            Discover a world of comfort, luxury, and adventure as you explore
            our curated selection of hotels, making every moment of your getaway
            truly extraordinary.
          </p>
          <a href="book.php"><button class="btn">Book Now</button></a>
        </div>
        <div class="footer__col">
          <h4>QUICK LINKS</h4>
          <ul class="footer__links">
            <li><a href="special_packages.php">Special Offers & Packages</a></li>
            <li><a href="room_types.php">Room Types & Amenities</a></li>
          </ul>
        </div>

        <div class="footer__col">
          <h4>CONTACT US</h4>
          <ul class="footer__links">
            <li><a href="mailto:CasugaFarmViewResortandEventhall@info.com">CasugaFarmViewResortandEventhall@info.com</a></li>
            <li><a href="tel:09227965005">0922 796 5005</a></li>
          </ul>
          <div class="footer__socials">
            <a href="https://www.facebook.com/CasugaFarmDavao"><img src="assets/facebook.png" alt="f" /></a>
            <a href="#"><img src="assets/whatsapp.jpeg" alt="w" /></a>
            <a href="#"><img src="assets/viber.png" alt="v" /></a>
            <a href="https://www.instagram.com/casugafarmviewmalagosdavao"><img src="assets/instagram.png" alt="instagram" /></a>
          </div>
        </div>
      </div>
      <div class="footer__bar">
        Copyright © 2023 Web Design Mastery. All rights reserved.
      </div> 
    </footer>
  

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="main.js"></script>
  </body>
</html>


<!DOCTYPE html>
<html>
<head>
<title>Floating Chatbot Booking</title>
<style>
body { font-family: Arial; }

/* Floating button */
#chatbot-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px; height: 60px;
    border-radius: 50%;
    background: #4CAF50;
    color: white;
    font-size: 30px;
    text-align: center;
    line-height: 60px;
    cursor: pointer;
    z-index: 1000;
}

/* Chatbot container */
#chatbot-container {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 380px;
    max-height: 600px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    z-index: 1000;
    transform: translateY(50px);
    opacity: 0;
    pointer-events: none;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

/* Open state */
#chatbot-container.open {
    transform: translateY(0);
    opacity: 1;
    pointer-events: auto;
}

/* Header */
#chatbot-header {
    background: #4CAF50;
    color: white;
    padding: 10px;
    text-align: center;
}

/* Messages */
#chatbot-messages {
    padding: 10px;
    flex: 1;
    overflow-y: auto;
    border-top:1px solid #ccc;
}

/* Input */
#chatbot-input {
    display: flex;
    border-top:1px solid #ccc;
}
#chatbot-input input {
    flex:1;
    padding:8px;
    border:none;
    outline:none;
}
#chatbot-input button {
    padding:8px 12px;
    background:#4CAF50;
    color:white;
    border:none;
    cursor:pointer;
}

/* Chat messages */
.chatbot-msg { margin-bottom: 10px; }
.bot { color: green; text-align: left; }
.user { color: blue; text-align: right; }

/* FAQ */
#chatbot-faq { padding:10px; border-bottom:1px solid #ccc; }
#chatbot-faq button { padding:5px 8px; margin:3px 2px; cursor:pointer; }

input, select { width:100%; padding:8px; margin-top:5px; }
button.confirm-btn { margin-top:10px; width:100%; padding:10px; background:#4CAF50; color:white; border:none; cursor:pointer; }
</style>
</head>
<body>

<!-- Floating button -->
<div id="chatbot-btn" onclick="toggleChatbot()">💬</div>

<!-- Chatbot container -->
<div id="chatbot-container">
    <div id="chatbot-header">
        Chatbot Booking
        <span style="float:right; cursor:pointer;" onclick="toggleChatbot()">✖</span>
    </div>

    <!-- Messages -->
    <div id="chatbot-messages">
        <div class="chatbot-msg bot">
            Hi! I can help you book Rooms, Cottages, Tables, and Tents. Select a category or type a message below:
        </div>
        <div id="chatbot-faq">
            <div class="chatbot-msg bot">Frequently Asked Questions:</div>
            <button onclick="faqResponse('checkin')">Check-in and Check-out times</button>
            <button onclick="faqResponse('parking')">Is parking available?</button>
            <button onclick="faqResponse('pets')">Are pets allowed?</button>
            <button onclick="faqResponse('food')">Is outside food allowed?</button>
            <button onclick="faqResponse('pool')">Do you have a swimming pool?</button>
        </div>
    </div>

    <!-- Category buttons -->
    <div class="chatbot-options" style="padding:10px;">
        <button onclick="showCategory('Room')">Rooms</button>
        <button onclick="showCategory('Cottage')">Cottages</button>
        <button onclick="showCategory('Table')">Tables</button>
        <button onclick="showCategory('Tent')">Tents</button>
    </div>

    <!-- Input -->
    <div id="chatbot-input">
        <input type="text" id="userInput" placeholder="Type your message...">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
let chatbotOpen = false;
let basePrice = 0;
let categorySelected = '';

// Toggle chatbot
function toggleChatbot(){
    chatbotOpen = !chatbotOpen;
    let container = document.getElementById('chatbot-container');
    if(chatbotOpen){
        container.classList.add('open');
    } else {
        container.classList.remove('open');
    }
}

// Scroll to bottom
function scrollToBottom(){
    let messages = document.getElementById('chatbot-messages');
    messages.scrollTop = messages.scrollHeight;
}

// Show category items
function showCategory(cat){
    categorySelected = cat;
    let items = [];
    if(cat === 'Room'){
        items = [
            {name:'Prefab Room', price:1800},
            {name:'Cabin Room (Own CR)', price:1500},
            {name:'Cabin Room (Common CR)', price:1200},
            {name:'A-House', price:6500}
        ];
    } else if(cat === 'Cottage'){
        items = [
            {name:'Cottage A', price:1500},
            {name:'Cottage B', price:1800}
        ];
    } else if(cat === 'Table'){
        items = [
            {name:'Table for 4', price:500},
            {name:'Table for 8', price:900}
        ];
    } else if(cat === 'Tent'){
        items = [
            {name:'Small Tent', price:1200},
            {name:'Large Tent', price:2500}
        ];
    }

    let messages = document.getElementById('chatbot-messages');
    messages.innerHTML += `<div class="chatbot-msg bot">Category: ${cat}. Select an item to book:</div>`;
    items.forEach(item=>{
        messages.innerHTML += `<div class="chatbot-msg"><button onclick="showBookingForm('${item.name}',${item.price})">${item.name} - ₱${item.price}</button></div>`;
    });
    scrollToBottom();
}

// Show booking form
function showBookingForm(name, price){
    basePrice = price;
    let messages = document.getElementById('chatbot-messages');
    messages.innerHTML += `
        <div class="chatbot-msg bot">Booking: ${name} (₱${price})</div>
        <div class="chatbot-msg bot">
            <form id="bookingForm" method="POST" action="save_booking.php" onsubmit="return validateForm()">
                <input type="hidden" name="category" value="${categorySelected}">
                <input type="hidden" name="room_name" value="${name}">
                <input type="hidden" name="room_price" id="formRoomPrice" value="${price}">
                <label>Tour Type</label>
                <select name="tour_type" id="tourType" onchange="calculate()">
                    <option value="Day Tour">Day Tour</option>
                    <option value="Overnight">Overnight</option>
                </select>
                <label>Date</label>
                <input type="date" name="booking_date" id="booking_date" required>
                <label>Units</label>
                <input type="number" name="units" id="units" value="1" min="1" onchange="calculate()" required>
                <label>Total Price</label>
                <input type="text" id="total" readonly>
                <input type="hidden" name="total_price" id="totalHidden">
                <button type="submit" class="confirm-btn">Confirm Booking</button>
            </form>
        </div>
    `;
    calculate();
    scrollToBottom();
}

// Calculate total
function calculate(){
    let units = parseInt(document.getElementById('units') ? document.getElementById('units').value : 1);
    let tour = document.getElementById('tourType') ? document.getElementById('tourType').value : 'Day Tour';
    let price = basePrice;
    if(tour === 'Overnight'){ price += 1500; }
    let total = price * units;
    if(document.getElementById('total')) document.getElementById('total').value = '₱'+total;
    if(document.getElementById('totalHidden')) document.getElementById('totalHidden').value = total;
}

// Chat input
function sendMessage(){
    let input = document.getElementById('userInput');
    let msg = input.value.trim();
    if(!msg) return;

    let messages = document.getElementById('chatbot-messages');
    messages.innerHTML += `<div class="chatbot-msg user">${msg}</div>`;

    let lower = msg.toLowerCase();
    let reply = "I'm here to help you book. Please select a category.";
    if(lower.includes("hi") || lower.includes("hello")){
        reply = "Hello! You can book rooms, cottages, tables, or tents.";
    }
    else if(lower.includes("thanks") || lower.includes("thank you")){
        reply = "You are welcome.";
    }
    else if(lower.includes("how to book")){
        reply = "Select a service, fill the form, then choose a payment method.";
    }
    else if(lower.includes("cancel") || lower.includes("refund")){
        reply = "Open status, find your reservation, then fill the refund form.";
    }
    else if(lower.includes("room")){
        reply = "Prefab Room, Cabin Room with CR, Cabin Room common CR, A House.";
    }
    else if(lower.includes("cottage")){
        reply = "Steel Cottage, Wooden Cottage, Overview Cottage, Round Cottage.";
    }
    else if(lower.includes("tables") ){
        reply = "Long Cement Table, Kalesa Table, Table with 4 Chairs, Tent mat only, Tent with pillow and lines.";
    }
     else if(lower.includes("tents") ){
        reply = "Tent mat only, Tent with pillow and lines.";
    }



    messages.innerHTML += `<div class="chatbot-msg bot">${reply}</div>`;
    scrollToBottom();
    input.value = '';
}

// FAQ response
function faqResponse(type){
    let messages = document.getElementById('chatbot-messages');
    let userClickText = '';
    let reply = '';
    switch(type){
        case 'checkin': userClickText = "Check-in and Check-out times"; reply = "Check-in is 2 PM, check-out is 12 NN."; break;
        case 'parking': userClickText = "Is parking available?"; reply = "Yes, free parking is available."; break;
        case 'pets': userClickText = "Are pets allowed?"; reply = "Yes, pets are allowed with prior notice."; break;
        case 'food': userClickText = "Is outside food allowed?"; reply = "Yes, outside food is allowed. Please clean up after your group."; break;
        case 'pool': userClickText = "Do you have a swimming pool?"; reply = "Yes, we have a swimming pool available for guests."; break;
    }
    messages.innerHTML += `<div class="chatbot-msg user">${userClickText}</div>`;
    messages.innerHTML += `<div class="chatbot-msg bot">${reply}</div>`;
    scrollToBottom();
}

// Validate booking form
function validateForm(){
    let date = document.getElementById('booking_date').value;
    if(!date){ alert("Please select a date"); return false; }
    return true;
}


document.getElementById("userInput").addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
        e.preventDefault();
        sendMessage();
    }
});
</script>

</body>
</html>
