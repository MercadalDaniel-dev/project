 // how-to-book.js

function getPrice(room, type) {
  const prices = {
    "Prefab Room": { Daytour: 1200, Night: 1800 },
    "Cabin Room (Own CR)": { Daytour: 1000, Night: 1500 },
    "Cabin Room (Common CR)": { Daytour: 800, Night: 1200 },
    "A-House (Own CR)": { Daytour: 4000, Night: 6500 },
    "A-House (Common CR)": { Daytour: 4000, Night: 3000 },
    "Steel Cottage (Large)": { Daytour: 700, Night: 1000 },
    "Steel Cottage (Small)": { Daytour: 400, Night: 650 },
    "Wooden Cottage": { Daytour: 500, Night: 750 },
    "Overview Cottage": { Daytour: 350, Night: 450 },
     "Overview Cottage": { Daytour: 400, Night: 500 },
    "Tent (W/ mat Only)": { Daytour: 250, Night: 250 },
    "Tent (W/ Pillows and lines)": { Daytour: 450, Night: 450 },
    "Table with 4 Chairs": { Daytour: 150, Night: 200 },
    "Long  Cement  Table": { Daytour: 300, Night: 400 },
    "Kalesa Table": { Daytour: 300, Night: 400 },
  };
  return prices[room]?.[type] || 0;
}

document.addEventListener('DOMContentLoaded', function () {
  const bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    bookingForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const room = document.getElementById('room').value;
      const type = document.getElementById('type').value;
      const price = getPrice(room, type);
      const paymentMode = document.getElementById('paymentMode').value;
      const booking = {
        room,
        type,
        fullname: document.getElementById('fullname').value,
        email: document.getElementById('email').value,
        price,
        paymentMode
      };
      localStorage.setItem('casugaBooking', JSON.stringify(booking));
      window.location.href = 'Confirmation.php';
    });
  }

});
