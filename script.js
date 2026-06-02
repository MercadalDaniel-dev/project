document.addEventListener('DOMContentLoaded', function () {
    const launcher = document.getElementById('chatbotLauncher');
    const chatbox = document.getElementById('chatboxFloat');
    const minimize = document.getElementById('chatboxMinimize');
    const input = document.getElementById('chatboxInput');
    const sendBtn = document.getElementById('chatboxSend');
    const messages = document.getElementById('chatboxMessages');
    const suggestionBox = document.getElementById('chat-suggestions');

    let faqShown = false; // Add this at the top, outside any function

    function showChatbox() {
      chatbox.style.display = 'flex';
      launcher.style.display = 'none';
      setTimeout(() => { input.focus(); }, 300);

      // Show FAQ suggestions automatically only once per session
      if (!faqShown) {
        const faqReply = getBotReply("faq");
        if (typeof faqReply === 'object' && faqReply.buttons) {
          addMessage('bot', faqReply.text, faqReply.buttons);
        } else {
          addMessage('bot', faqReply);
        }
        faqShown = true;
      }
    }

    function hideChatbox() {
      chatbox.style.display = 'none';
      launcher.style.display = 'block';
    }

    if (launcher && chatbox) {
      launcher.addEventListener('click', showChatbox);
    }
    if (minimize && chatbox) {
      minimize.addEventListener('click', hideChatbox);
    }

    function addMessage(sender, text, buttons) {
      const msgDiv = document.createElement('div');
      msgDiv.className = 'chatbox-message ' + sender;

      // If buttons are provided (for FAQ suggestions)
      if (buttons && Array.isArray(buttons)) {
        msgDiv.innerText = text;
        const btnWrap = document.createElement('div');
        btnWrap.style.marginTop = '8px';
        buttons.forEach(btn => {
          const button = document.createElement('button');
          button.textContent = btn.title;
          button.className = 'faq-btn';
          button.style.margin = '2px 4px';
          button.style.padding = '4px 10px';
          button.style.borderRadius = '5px';
          button.style.border = '1px solid #0d6efd';
          button.style.background = '#fff';
          button.style.color = '#0d6efd';
          button.style.cursor = 'pointer';
          button.addEventListener('click', function () {
            addMessage('user', btn.title);
            setTimeout(() => {
              // Pass the payload to getBotReply for FAQ answers
              const reply = getBotReply(btn.payload);
              // If the reply is an object (shouldn't be for FAQ answers), show its text property, else show as is
              if (typeof reply === 'object' && reply.text) {
                addMessage('bot', reply.text);
              } else {
                addMessage('bot', reply);
              }
            }, 400);
          });
          btnWrap.appendChild(button);
        });
        msgDiv.appendChild(btnWrap);
      } else {
        msgDiv.innerText = text;
      }

      messages.appendChild(msgDiv);
      messages.scrollTop = messages.scrollHeight;
    }
   function getBotReply(message) {



    
const msg = message.toLowerCase();

// Greetings
if (msg.includes("hello") || msg.includes("hi") || msg.includes("hey") || msg.includes("good morning") || msg.includes("good afternoon") || msg.includes("good evening")) {
  return "👋 Hello! Welcome to Casuga Farm View Resort & Event Hall! How can I help you today? You can ask about rooms, cottages, activities, or rates.";
}

// FAQ Section with suggestions
if (msg.includes("faq") || msg.includes("frequently asked questions")) {
  return {
    text: "Here are some Frequently Asked Questions. Tap a question to see the answer:",
    buttons: [
      { title: "Check-in and check-out times", payload: "Check-in and check-out times" },
      { title: "Is there parking available", payload: "Is there parking available" },
      { title: "Are pets allowed", payload: "Are pets allowed" },
      { title: "Do you offer day tours", payload: "Do you offer day tours" },
      { title: "Is outside food allowed", payload: "Is outside food allowed" },
      { title: "Do you have a swimming pool", payload: "Do you have a swimming pool" },
      { title: "How do I book", payload: "How do I book" },
       { title: "How to book reservation", payload: "How to book reservation" },
    ]
  };
}

// FAQ answers for button payloads
if (msg.includes("check-in and check-out times")) {
  return "Check-in time is at 2:00 PM and check-out is at 12:00 NN the next day.";
}
if (msg.includes("is there parking available")) {
  return "Yes, we offer free parking for all guests.";
}
if (msg.includes("are pets allowed")) {
  return "Yes, pets are allowed, but please inform us ahead of time so we can make necessary arrangements.";
}
if (msg.includes("do you offer day tours")) {
  return "Yes, we offer day tours. You can enjoy our amenities and facilities from 8:00 AM to 5:00 PM.";
}
if (msg.includes("is outside food allowed")) {
  return "Yes, you can bring outside food. Just make sure to clean up after your group.";
}
if (msg.includes("do you have a swimming pool")) {
  return "Yes, we have a swimming pool available for both day tour and overnight guests.";
}
if (msg.includes("how do i book")) {
  return "You can book through our Facebook page, by messaging us directly, or by calling the contact number listed on our page.";
}
if (msg.includes("how to book reservation")) {
  return "You can book through our Facebook page, by messaging us directly, or by calling the contact number listed on our page.";
}

// How to Book Instructions
if (msg.includes("how to") || msg.includes("how do i book") || msg.includes("how to book")) {
  return (
    "Here are the steps to book:\n" +
    "1. Select your desired Room/Cottage and Type (Daytour or Night).\n" +
    "2. Enter your Full Name and Email Address.\n" +
    "3. Choose your preferred Mode of Payment.\n" +
    "4. Click the Pay Now button to proceed.\n" +
    "5. Follow the payment instructions on the next page to complete your booking."
  );
}

// Rooms
if (msg.includes("rooms")) {
return "🏠 We offer the following rooms:\n- Prefab Room\n- Cabin Room (with own CR)\n- Cabin Room (common CR)\n- A-House\nLet me know which one you'd like details about!";
}

if (msg.includes("prefab")) {
return "🏡 Prefab Room: ₱1,800/night | ₱1,200 daytour (9AM–2PM)\nIncludes breakfast for 2, entrance for 3. Max 10 guests.";
}

// Cabin Room with own CR
if (
msg.includes("cabin1") ||
(msg.includes("cabin") &&
  (msg.includes("own cr") || msg.includes("private cr") || msg.includes("with own cr")))
) {
return "🛏️ Cabin Room (with own CR): ₱1,500/night | ₱1,000 daytour\nIncludes free platter breakfast & entrance for 3.";
}

// Cabin Room with common CR
if (
msg.includes("cabin") &&
(msg.includes("common cr") || msg.includes("shared cr") || msg.includes("with common cr"))
) {
return "🛏️ Cabin Room (common CR): ₱1,200/night | ₱800 daytour\nIncludes free entrance for 3 and breakfast for 2.";
}

// General "cabin" query fallback
if (msg.includes("cabin")) {
return "🛏️ We have two types of Cabin Rooms:\n- With own CR: ₱1,500/night | ₱1,000 daytour\n- Common CR: ₱1,200/night | ₱800 daytour\nLet me know which one you'd like more info about.";
}

if (msg.includes("ahouse") || msg.includes("a-house")) {
return "🏘️ A-House: ₱6,500/night (with breakfast for 6) | ₱4,200 daytour\nWithout breakfast: ₱6,000";
}


// Cottages
if (msg.includes("cottages")) {
return "🛖 We offer the following cottages:\n- Wooden Cottage\n- Steel Cottage (with CR)\n- Steel Cottage (w/o CR)\n- Round Cottage\n- Overview Cottage\nLet me know which one you'd like more info about!";
}

//Wooden Cottages
if (msg.includes("wooden cottage")) {
return "🪵 Wooden Cottage: ₱500 daytour | ₱750 overnight";
}

// Steel Cottage without CR
if (
msg.includes("steel cottage") &&
(msg.includes("w/o cr") || msg.includes("without cr") || msg.includes("no cr") || msg.includes("common cr"))
) {
return "🔩 Steel Cottage (w/o CR): ₱400 daytour | ₱650 overnight";
}

// Steel Cottage with CR
if (
msg.includes("steel cottage") &&
(msg.includes("with cr") || msg.includes("own cr") || msg.includes("private cr"))
) {
return "🚿 Steel Cottage (with CR): ₱700 daytour | ₱1,000 overnight";
}

// Fallback for general "steel cottage" queries
if (msg.includes("steel cottage")) {
return "🏚️ We have two Steel Cottages:\n- With CR: ₱700 daytour | ₱1,000 overnight\n- Without CR: ₱400 daytour | ₱650 overnight\nLet me know which one you're asking about.";
}

//Cottages
if (msg.includes("round cottage")) 
{return "⭕ Round Cottage: ₱400 daytour | ₱550 overnight";}
if (msg.includes("overview cottage")) {
return "🌄 Overview Cottage (good for 5): ₱350 daytour | ₱450 overnight";
}

// Tables
 if (msg.includes("tables")) return "🪑 Tables:\n- Kalesa Table\n- Cement Table\n- Table with Chairs";
if (msg.includes("kalesa")) return "🐴 Kalesa Table: ₱300 daytour | ₱400 overnight";
if (msg.includes("long cement table")) return "🪨 Long Cement Table: ₱300 daytour | ₱400 overnight";
if (msg.includes("table") && msg.includes("chairs")) return "🪑 Table with 4 Chairs: ₱150 daytour | ₱400 overnight";


// Tent
if (msg.includes("tent")) {
return "⛺ We offer the following tent options:\n" +
       "- Tent (with mat only): ₱250 only\n" +
       "- Tent (with pillows and linens): ₱450 only\n" +
       "Let me know which one you're interested in!";
}

if (msg.includes("swim") || msg.includes("swimming")) {
  return "🏊 Swimming in River is allowed! Additional ₱250 if your group is 10+ or you're not staying overnight.";
}
if (msg.includes("bonfire") || msg.includes("bondfire") || msg.includes("bon")) {
  return "🔥 Bonfire Setup: ₱200\n🍡 Hotdog sticks & marshmallows: ₱180 (good for 5)\n🪵 Extra firewood: ₱50";
}



if (msg.includes("activities")) {
  return "⛺ We offer the following activity options:\n" +
         "- 🔥 Bonfire Setup: ₱200\n" +
         "🍡 Hotdog sticks & marshmallows: ₱180 (good for 5)\n" +
         "🌲 Extra firewood: ₱50\n" +
         "- 🏊 Swimming in River: Additional ₱250 if group is 10+ or not staying overnight.\n" +
         "Let me know which one you're interested in!";
}

// Prices
if (msg.includes("price") || msg.includes("prices") || msg.includes("rate") || msg.includes("rates")) {
  return (
    "Here are our basic rates (per day/night):\n" +
    "- Prefab Room: ₱1,800/night | ₱1,200 daytour\n" +
    "- Cabin Room (Own CR): ₱1,500/night | ₱1,000 daytour\n" +
    "- Cabin Room (Common CR): ₱1,200/night | ₱800 daytour\n" +
    "- A-House: ₱6,500/night (w/ breakfast for 6) | ₱4,200 daytour\n" +
    "- Steel Cottage (Large): ₱1,000/night | ₱700 daytour\n" +
    "- Steel Cottage (Small): ₱650/night | ₱400 daytour\n" +
    "- Wooden Cottage: ₱750/night | ₱500 daytour\n" +
    "- Overview Cottage: ₱450/night | ₱350 daytour\n" +
    "- Tent (W/ mat Only): ₱250\n" +
    "- Tent (W/ Pillows and lines): ₱450\n" +
    "- table with 4 chairs: ₱200 overnigth | ₱150 daytour\n" +
    "- Long  cement Table: ₱400 overnigth | ₱300 daytour\n" +
    "- kalase  cement Table: ₱400 overnigth | ₱300 daytour\n" +
    "- Round Cottage: ₱550 overnigth | ₱ 400 daytour\n" +
    "- Bonfire: Bonfire Setup: ₱200\n🍡 Hotdog sticks & marshmallows: ₱180 (good for 5)🪵 Extra firewood: ₱50\n" +  
    "If you need a specific price or more details, just ask!"
  );
}

// Farewell
if (msg.includes("bye") || msg.includes("goodbye")) return "👋 Goodbye! Let us know if you need anything else. Have a great day!";
if (msg.includes("goodmorning") || msg.includes("goodevening")) return "👋 Hello! Let us know if you need anything else. Have a great day!";
// Fallback
return "❓ I'm not sure how to answer that. Try asking about rooms, cottages, tables, tent rental, or activities.";
}

    function sendMessage() {
      const message = input.value.trim();
      if (!message) return;
      addMessage('user', message);
      input.value = '';
      setTimeout(() => {
        const reply = getBotReply(message);
        if (typeof reply === 'object' && reply.buttons) {
          addMessage('bot', reply.text, reply.buttons);
        } else {
          addMessage('bot', reply);
        }
      }, 400);
    }
    if (sendBtn) {
      sendBtn.addEventListener('click', sendMessage);
    }
    if (input) {
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          sendMessage();
        }
      });
    }

    // Show "how to book", "how to book reservation" if starts with "h", show "rooms", "room rates", "rates" if starts with "r", 
    const suggestionWords = [
      "how to book", 
       "hello", 
       "hi", 
      // Add this for the instruction suggestion
      "rates",
      "room rates",
      "rooms",
      "booknow",
      // Add full info for steel cottage suggestions
      "Steel Cottage (Small): ₱650/night | ₱400 daytour",
      "Steel Cottage (Large): ₱1,000/night | ₱700 daytour",
      // Add full info for steel cabin room suggestions
      "Cabin Room (Own CR): ₱1,500/night | ₱1,000 daytour",
      "Cabin Room (Common CR): ₱1,200/night | ₱800 daytour",
      // Add these for prefab suggestion
      "Prefab Room: ₱1,800/night",
      "Prefab Room: ₱1,200 daytour",
      // Add these for wooden cottage suggestion
      "Wooden Cottage: ₱750/night",
      "Wooden Cottage: ₱500 daytour",
      // Add these for tent suggestion
      "Tent (W/ mat Only): ₱250",
      "Tent (W/ Pillows and lines): ₱450",
      // Add these for overview cottage suggestion
      "Overview Cottage: ₱450/night",
      "Overview Cottage: ₱350 daytour",
      // Add these for Table with 4 Chairs suggestion
      " ₱400 overnight",
      " ₱300 daytour",
       // Add these for Long Cement Table suggestion
      " ₱400 overnight",
      " ₱300 daytour",
       // Add these for Kalesa Tabel suggestion
      " ₱400 overnight",
      " ₱300 daytour",
      // Add these for Round Cottage suggestion
      " ₱550 overnight",
      " ₱400 daytour",
       // Add these for bondfire suggestion
      "  Bonfire Setup: ₱200: ₱200 setup",
      "  Hotdog sticks & marshmallows (good for 5): ₱180",
      " Extra firewood: ₱50",
       // Add these for swim suggestion
      "  Bonfire Setup: ₱200: ₱200 setup",
     

    ];
    let suggestionIndex = -1;

    input.addEventListener('input', function () {
      const val = input.value.trim().toLowerCase();
      suggestionBox.innerHTML = '';
      suggestionIndex = -1;
      if (!val) {
        suggestionBox.style.display = 'none';
        return;
      }
      let matches = [];
      if  (val.startsWith('h')) {
        // Only show "how to book" and "how to book reservation" as suggestion
        matches = ["hello", "hi","How to book   " ];
      } else if (val.startsWith('r')) {
        // Only show "rooms", "room rates", and "round cottage" as suggestion
        matches = ["rooms", "rates", "round cottage"];
      } else if (val.startsWith('c')) {
        // Only show "cabin room" as suggestion
        matches = ["cabin room","cottages"];
      } else if (val.startsWith('b')) {
        // Only show "booknow" as suggestion
        matches = ["booknow","bonfire"];
      } else if (val.startsWith('s')) {
        // Only show Steel Cottage suggestions
        matches = [ "Steel Cottage","Swimming"];
      } else if (val.startsWith('p')) {
        // Only show Prefab Room suggestions
        matches = ["Prefab", "Pool"];
      } else if (val.startsWith('t')) {
        // Only show Tent and tables suggestions
        matches = [ "Tent", "table with 4 chairs","Tables"];
      } else if (val.startsWith('w')) {
        // Only show Wooden Cottage suggestions
        matches = ["wooden cottage"];
      } else if (val.startsWith('o')) {
        // Only show Overview Cottage suggestions
        matches = ["Overview Cottage "];
      } else if (val.startsWith('a')) {
        // Only show A-House suggestion
        matches = ["ahouse","activities"];
      } else if (val.startsWith('g')) {
        // Only show Greetings suggestion
        matches = ["goodmorning", "goodevening", "goodbye"];
      } else if (val.startsWith('k')) {
        // Only show A-House suggestion
        matches = ["kalesa table"];
          // Only show Long cement Table  suggestion
      } else if (val.startsWith('l')) {
      matches = ["long  cement table"];
     }
      

      if (matches.length) {
        matches.forEach((word, idx) => {
          const div = document.createElement('div');
          div.className = 'chat-suggestion-item';
          div.textContent = word;

          // For all: require click then Enter to show info/price
          div.addEventListener('mousedown', function (e) {
            e.preventDefault();
            input.value = word;
            suggestionBox.style.display = 'none';
            input.focus();
            suggestionIndex = -1;
          });

          suggestionBox.appendChild(div);
        });
        suggestionBox.style.display = 'block';
      } else {
        suggestionBox.style.display = 'none';
      }
    });

    // Keyboard navigation for suggestions
    input.addEventListener('keydown', function (e) {
      const items = suggestionBox.querySelectorAll('.chat-suggestion-item');
      if (!items.length || suggestionBox.style.display === 'none') return;

      if (e.key === 'ArrowDown') {
        e.preventDefault();
        suggestionIndex = (suggestionIndex + 1) % items.length;
        items.forEach((item, idx) => item.classList.toggle('active', idx === suggestionIndex));
        items[suggestionIndex].scrollIntoView({ block: 'nearest' });
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        suggestionIndex = (suggestionIndex - 1 + items.length) % items.length;
        items.forEach((item, idx) => item.classList.toggle('active', idx === suggestionIndex));
        items[suggestionIndex].scrollIntoView({ block: 'nearest' });
      } else if (e.key === 'Enter') {
        const val = input.value.trim().toLowerCase();
        // Show info/price only after suggestion is selected and Enter is pressed
        if (val === "cabin room") {
          addMessage('user', "cabin room");
          addMessage('bot', "🛏️ We have two types of Cabin Rooms:\n- With own CR: ₱1,500/night | ₱1,000 daytour\n- Common CR: ₱1,200/night | ₱800 daytour\nLet me know which one you'd like more info about.");
        } else if (val === "wooden cottage") {
          addMessage('user', "wooden cottage");
          addMessage('bot', "🪵 Wooden Cottage: ₱750/night | ₱500 daytour\nGood for 8-10 persons. Includes table and chairs. Let me know if you want to reserve or need more details!");
        } else if (val === "rooms") {
          addMessage('user', "rooms");
          addMessage('bot', "🏠 We offer the following rooms:\n- Prefab Room\n- Cabin Room (with own CR)\n- Cabin Room (common CR)\n- A-House\nLet me know which one you'd like details about!");
        } else if (val === "room rates") {
          addMessage('user', "room rates");
          addMessage('bot', "Here are our basic room rates:\n- Prefab Room: ₱1,800/night | ₱1,200 daytour\n- Cabin Room (Own CR): ₱1,500/night | ₱1,000 daytour\n- Cabin Room (Common CR): ₱1,200/night | ₱800 daytour\n- A-House: ₱6,500/night (w/ breakfast for 6) | ₱4,200 daytour");
        } else if (val === "how to book" || val === "how to book reservation") {
          addMessage('user', val);
          addMessage('bot', "You can book through our Facebook page, by messaging us directly, or by calling the contact number listed on our page.");
        } else if (val === "booknow") {
          window.location.href = "book.html";
        } else if (val === "steel cottage (small): ₱650/night | ₱400 daytour" || val === "steel cottage (large): ₱1,000/night | ₱700 daytour") {
          addMessage('user', val);
          addMessage('bot', "🏚️ We have two Steel Cottages:\n- With CR: ₱700 daytour | ₱1,000 overnight\n- Without CR: ₱400 daytour | ₱650 overnight\nLet me know which one you're asking about.");
        } else if (val === "prefab room: ₱1,800/night" || val === "prefab room: ₱1,200 daytour") {
          addMessage('user', val);
          addMessage('bot', "🏡 Prefab Room: ₱1,800/night | ₱1,200 daytour (9AM–2PM)\nIncludes breakfast for 2, entrance for 3. Max 10 guests.");
        } else if (val === "tent (w/ mat only): ₱250" || val === "tent (w/ pillows and lines): ₱450") {
          addMessage('user', val);
          addMessage('bot', "⛺ We offer the following tent options:\n- Tent (with mat only): ₱250 only\n- Tent (with pillows and linens): ₱450 only\nLet me know which one you're interested in!");
        } else if (val === "wooden cottage: ₱750/night" || val === "wooden cottage: ₱500 daytour") {
          // Optionally keep this for legacy support, but main logic is above
          addMessage('user', val);
          addMessage('bot', "🪵 Wooden Cottage: ₱500 daytour | ₱750 overnight");
        } else if (val === "table with 4 chairs: ₱400 overnight" || val === "table with 4 chairs: ₱300 daytour") {
          addMessage('user', val);
          addMessage('bot', "🪑 Table with 4 Chairs: ₱300 daytour | ₱400 overnight");
        } else if (val === "Kalesa Table: ₱400 overnight" || val === "Kalesa Table: ₱300 daytour") {
          addMessage('user', val);
          addMessage('bot', "🪑 Kalesa Table: ₱300 daytour | ₱400 overnight");
        } else if (val === "Long  Cement Table: ₱400 overnight" || val === "Long  Cement Table: ₱300 daytour") {
          addMessage('user', val);
          addMessage('bot', "🪑 Long Cement Table: ₱300 daytour | ₱400 overnight");
        } else if (val === "swimming in river: additional ₱250 if group is 10+ or not staying overnight") {
          addMessage('user', val);
          addMessage('bot', "🏊 Swimming in River: Additional ₱250 if group is 10+ or not staying overnight.");
        } else if (val === "ahouse" || val === "a-house") {
          addMessage('user', val);
          addMessage('bot', "🏘️ A-House: ₱6,500/night (with breakfast for 6) | ₱4,200 daytour\nWithout breakfast: ₱6,000");
        } else if (val === "round cottage") {
          addMessage('user', "round cottage");
          addMessage('bot', "⭕ Round Cottage: ₱400 daytour | ₱550 overnight");
        } else if (val === "bonfire") {
          addMessage('user', "bonfire");
          addMessage('bot', "🔥 Bonfire:\n- Bonfire Setup: ₱200\n- 🍡 Hotdog sticks & marshmallows: ₱180 (good for 5)\n- 🪵 Extra firewood: ₱50");
}

        
        suggestionBox.style.display = 'none';
        input.value = '';
        suggestionIndex = -1;
        e.preventDefault();
      }
    });
  });