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