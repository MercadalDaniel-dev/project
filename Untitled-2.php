<?php
$pdo = new PDO("mysql:host=localhost;dbname=casuga_db", "root", "");

// Check dates from today to 2 days ahead
$today = date("Y-m-d");
$twoDaysLater = date("Y-m-d", strtotime("+2 days"));

// Fetch all rooms that are currently booked or within 2 days
$stmt = $pdo->prepare("SELECT room FROM bookings WHERE status = 'Approved' AND check_out_date >= :today");
$stmt->execute(['today' => $today]);
$bookedRooms = $stmt->fetchAll(PDO::FETCH_COLUMN);

function isAvailable($roomName, $bookedRooms) {
  return !in_array($roomName, $bookedRooms);
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.0.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css" />
    <title>Casuga_Farm_View_Resort_and_Event_hall</title>
    <style>
      .room__card {
        border: 4px solid transparent;
        border-radius: 12px;
        padding: 10px;
        transition: 0.3s ease;
      }
      .available {
        border-color: green;
      }
      .unavailable {
        border-color: red;
      }
      .btn[disabled] {
        background-color: grey;
        cursor: not-allowed;
        opacity: 0.7;
      }
    </style>
  </head>
  <body>
    <!-- Header -->
    <header class="header">
      <nav> 
        <div class="nav__bar">
          <div class="logo">
            <a href="#"><img src="assets/casuga_logo2.png" alt="logo" /></a>
          </div>
          <div class="nav__menu__btn" id="menu-btn">
            <i class="ri-menu-line"></i>
          </div>
        </div>
      </nav>
      <div class="section__container header__container" id="home">
        <p>Simple - Unique - Friendly</p>
        <h1>Make Yourself At Home<br />In Our <span>Hotel</span>.</h1>
      </div>
    </header>

    <!-- Room Section -->
    <section class="section__container room__container" id="booknow">
      <p class="section__subheader">OUR ROOM RATES</p>
      <h2 class="section__header">The Most Memorable Rest Time Starts Here.</h2>
      <div class="room__grid">
  
        <?php
          $roomName = "Prefab Room";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/prefab.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p> W/ OWN COMFORT ROOM AND BALCONY</p>
            <P> * breakfast  fow  two (2 person)</P>
            <p> * entrance fees for three (3 person)</p>
            <p> * back to back  with other prefab rooms</p>
            <p>check-inb 2:00 pm check out:12:00 ff day</p>
            <P>A  MAXUMUM O0F 10 PEROSN CAN AVAIL THW ROOM: ANY EXCESS REQUIRES AN EXTRA TABLE, OR ROOM</P>
            <h5><span>Php 1,800/NIGHTTOUR</span></h5>
            <h5> <span>PHP 1,200/DAYTOUR</span></h5>
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "Cabin Room";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/cabin.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <P>W/ OWN COMFORTROOM</P>
                <h5><span>Php 1,500/NIGHT</span></h5>
                <h5><span>Php 1,00/NIGHT</span> <span>DAYTOUR</span><span>8AM - 2PM</span></h5>
            <h4>CABIN ROOM</h4>
              <P>W/O OWN COMFORTROOM</P>
                <span><h5> <span> <span>₱ 1,200/NIGHTTOUR</span></h5></span>
            <h5><span>Php 800/DAYTOUR</span></h5>
       
           <h5><span>8AM - 2PM</span></h5>
           <P><b>Daytour:</b> &nbsp; Free entrance for three (3) person</P>
           <P><b>Overnight</b> &nbsp; Free platter  breakfast  for two (2) person</P>
           <h5><span></span> 2:00pm check-out ff days</h5></span></h5>
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "A-House";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/prefab.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>w/ OWN COMFORT ROOM</p>
            <P>breakfast five (5) person</P>
            <p>entrance  fees for ten (10) person</p>
            <p>4 double bedsize G/F, 5 single</p>
            <p>(with breakfast for Only)</p>
            <h5> <span>Php 6,000</span></h5>
             <p> PER NIGHT</p>
           <h5> <span>Php 6,500</span></h5>
           <p>DAYTOUR</p>
           <h5> <span>Php 4,000</span></h5>
           <P>9AM TO 2PM</P>
            <P>breakfast five (3) person</P>
            <p>entrance  fees for ten (5) person</p>
            <p>4 double bedsize G/F, 5 single</p>
            <p>without breakfast</p>
            <h5> <span>Php 3,700</span></h5>
            <p>PER NIGHT</p>
           <h5> <span>Php 4,000</span></h5>
           <P>DAYTOUR</P>
           <h5> <span>Php 3,000</span></h5>     
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <section class="section__container room__container" id="booknow">
      <p class="section__subheader">OUR ROOM RATES</p>
      <h2 class="section__header">The Most Memorable Rest Time Starts Here.</h2>
      <div class="room__grid">
  
        <?php
          $roomName = "Steel Cottahe (Large)";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/steelcottage_1.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>Good for 25 - 35 person</p>
            <p>W/ unli videoke</p>
             <h5> <span>PHP 2,500 DAYTOUR</span></h5>
             <h5> <span>PHP 3,000 NIGHT</span></h5>
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "Steel Cottage (Small)";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/steelcottage_2.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>Good for 15 - 20 person</p>
            <h5> <span>Php 600,00 DAYTOUR</span></h5>
            <h5> <span>Php 650,00 NIGHTTOUR</span></h5>
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "WOODEN COTTAGE";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/woodencottage.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <P>Good for 5 - 10 person</P>
             <h5> <span> Php 500,00 DAYTOUR</span></h5>
              <h5> <span>Php 400,00 NIGHTTOUR</span></h5>
            
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "OVERVIEW COTTAGE";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/overviewcottage.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>Good for 5 - 6 person</p>
             <h5> <span>PHP 350,00 DAYTOUR</span></h5>
             <h5> <span>PHP 450,00 NIGHTTOUR</span></h5>
            
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "ROUND COTTAGE";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/round_cottage.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>Good for 8 - 10 person</p>
             <h5> <span>PHP 400,00 DAYTOUR</span></h5>
             <h5> <span>PHP 550,00 NIGHTTOUR</span></h5>
            
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <section class="section__container room__container" id="booknow">
      <p class="section__subheader">OUR TENTS AND TABLES RATES</p>
      <h2 class="section__header">The Most Memorable Rest Time Starts Here.</h2>
      <div class="room__grid">
  
        <?php
          $roomName = "TENT";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/tent.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>Good for 4 - 5 person</p>
            <p>W/ unli videoke</p>
             <h5> <span>Tent (W/ mat Only): ₱250</span></h5>
             <h5> <span>Tent (W/ Pillows and lines): ₱450</span></h5>
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "LONG CEMENT TABLE";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/long_table.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>Good for 8 person</p>
            <h5> <span>Php 300,00 DAYTOUR</span></h5>
            <h5> <span>Php 400,00 NIGHT</span></h5>
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "KALEAS TABLE";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/kalesa_table.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <p>Good for 6 - 9 person</p>
            <h5> <span>Php 300,00 DAYTOUR</span></h5>
            <h5> <span>Php 400,00 NIGHT</span></h5>
            
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
        <?php
          $roomName = "TABLE WITH 4 CHAIRS";
          $available = isAvailable($roomName, $bookedRooms);
        ?>
        <div class="room__card <?= $available ? 'available' : 'unavailable' ?>">
          <div class="room__card__image">
            <img src="assets/table_chairs.png" alt="room" />
          </div>
          <div class="room__card__details">
            <h4><?= $roomName ?></h4>
            <h5> <span> Php 300,00 DAYTOUR</span></h5>
            <h5> <span>Php 400,00 NIGHT</span></h5>
            
            <?php if (!$available): ?>
              <p style="color: red;"><strong>This room will be available in 2 days.</strong></p>
              <button class="btn" disabled>Unavailable</button>
            <?php else: ?>
              <a href="payment.php?room=<?= urlencode($roomName) ?>"><button class="btn">Book Now</button></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="main.js"></script>
  </body>
</html>
