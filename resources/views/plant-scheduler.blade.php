<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Smart Plant Scheduler</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-green-50 flex items-center justify-center min-h-screen">

  <div class="bg-white shadow-2xl rounded-2xl p-8 w-[650px] space-y-6">

    <!-- Title -->
    <h1 class="text-3xl font-bold text-green-700 text-center">🌱 Smart Plant Scheduler</h1>

    <!-- Plant Selector -->
    <div>
      <label for="plant" class="block text-lg font-semibold text-gray-700 mb-2">Choose Plant</label>
      <select id="plant" onchange="updateRecommendation()" 
              class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-green-500">
        <option value="">-- Select a plant --</option>
        <option value="Tomato">Tomato</option>
        <option value="Lettuce">Lettuce</option>
        <option value="Basil">Basil</option>
        <option value="Cucumber">Cucumber</option>
        <option value="Pepper">Pepper</option>
        <option value="Carrot">Carrot</option>
        <option value="Strawberry">Strawberry</option>
        <option value="Rosemary">Rosemary</option>
        <option value="Spinach">Spinach</option>
        <option value="Sunflower">Sunflower</option>
      </select>
    </div>

    <!-- Recommendation + Adjust in one card -->
    <div id="scheduleCard" class="hidden bg-green-100 border border-green-300 rounded-xl p-6 space-y-4">
      <h2 class="text-2xl font-semibold text-green-800">Recommended Schedule</h2>

      <!-- Recommended info -->
      <p id="recommendText" class="text-gray-700 italic"></p>

      <!-- Editable fields -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-600">Watering Interval (days)</label>
          <input type="number" id="waterInput" class="w-full mt-1 p-2 rounded-lg border focus:ring-2 focus:ring-green-400">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-600">Fertilizing Interval (days)</label>
          <input type="number" id="fertInput" class="w-full mt-1 p-2 rounded-lg border focus:ring-2 focus:ring-green-400">
        </div>
      </div>

      <!-- Countdown display -->
      <div class="grid grid-cols-2 gap-4 text-center pt-4">
        <div>
          <p class="font-bold text-blue-700">Watering Countdown</p>
          <p id="waterCountdown" class="text-2xl font-mono">--</p>
        </div>
        <div>
          <p class="font-bold text-yellow-700">Fertilizing Countdown</p>
          <p id="fertCountdown" class="text-2xl font-mono">--</p>
        </div>
      </div>

      <!-- Buttons -->
      <div class="flex justify-between pt-4">
        <button onclick="pumpNow('water')" 
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
          💧 Pump Water Now
        </button>
        <button onclick="pumpNow('fert')" 
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
          🌿 Pump Fertilizer Now
        </button>
        <button onclick="saveSchedule()" 
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
          💾 Save Schedule
        </button>
      </div>
    </div>

  </div>

  <script>
    // Recommended intervals for 10 plants (days)
    const recommendations = {
      Tomato: { water: 2, fert: 14 },
      Lettuce: { water: 1, fert: 10 },
      Basil: { water: 2, fert: 14 },
      Cucumber: { water: 2, fert: 10 },
      Pepper: { water: 3, fert: 14 },
      Carrot: { water: 3, fert: 21 },
      Strawberry: { water: 2, fert: 14 },
      Rosemary: { water: 4, fert: 21 },
      Spinach: { water: 2, fert: 10 },
      Sunflower: { water: 3, fert: 14 }
    };

    let waterTimer, fertTimer;
    let waterTimeLeft, fertTimeLeft;

    function updateRecommendation() {
      let plant = document.getElementById("plant").value;
      let card = document.getElementById("scheduleCard");
      let text = document.getElementById("recommendText");
      let waterInput = document.getElementById("waterInput");
      let fertInput = document.getElementById("fertInput");

      if (!plant) {
        card.classList.add("hidden");
        return;
      }

      let rec = recommendations[plant];
      card.classList.remove("hidden");
      text.innerText = `${plant}: Water every ${rec.water} day(s), Fertilize every ${rec.fert} day(s).`;

      // Pre-fill inputs
      waterInput.value = rec.water;
      fertInput.value = rec.fert;
    }

    function saveSchedule() {
      let waterDays = parseInt(document.getElementById("waterInput").value);
      let fertDays = parseInt(document.getElementById("fertInput").value);

      if (isNaN(waterDays) || isNaN(fertDays)) {
        alert("⚠️ Please set both intervals!");
        return;
      }

      // Convert days → seconds (for demo we make 1 day = 60s)
      waterTimeLeft = waterDays * 60;
      fertTimeLeft = fertDays * 60;

      startCountdowns();
      alert("✅ Schedule started! Countdown running...");
    }

    function startCountdowns() {
      clearInterval(waterTimer);
      clearInterval(fertTimer);

      waterTimer = setInterval(() => {
        waterTimeLeft--;
        document.getElementById("waterCountdown").innerText = formatTime(waterTimeLeft);

        if (waterTimeLeft <= 0) {
          pumpNow("water");
          waterTimeLeft = parseInt(document.getElementById("waterInput").value) * 60;
        }
      }, 1000);

      fertTimer = setInterval(() => {
        fertTimeLeft--;
        document.getElementById("fertCountdown").innerText = formatTime(fertTimeLeft);

        if (fertTimeLeft <= 0) {
          pumpNow("fert");
          fertTimeLeft = parseInt(document.getElementById("fertInput").value) * 60;
        }
      }, 1000);
    }

    function formatTime(seconds) {
      let m = Math.floor(seconds / 60);
      let s = seconds % 60;
      return `${m}m ${s}s`;
    }


    function pumpNow(type) {
    axios.post('/pump', { type: type })
        .then(res => {
        alert(res.data.message);
        })
        .catch(err => {
        alert("⚠️ Error triggering pump");
        console.error(err);
        });
    }


  </script>

</body>
</html>
