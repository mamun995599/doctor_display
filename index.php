<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <title>Doctors Broadcast</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <style>
  @font-face {
  font-family: 'Kalpurush';
  src: url('Kalpurush.ttf') format('truetype');
}


    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      overflow: hidden;
      background-color: #f8f9fa;
	  
    }

    #carousel-wrapper {
      width: 100vw;
      height: 100vh;
      overflow: hidden;
      position: relative;
    }

    #carousel-container {
      display: flex;
      height: 100%;
      transition: transform 1s ease-in-out;
      will-change: transform;
    }

    .doctor-slide {
      flex: 0 0 100vw;
      height: 100vh;
      display: flex !important;
      justify-content: center;
      align-items: center;
      animation: none !important;
      opacity: 1 !important;
      position: relative;
    }

    .doctor-card {
      background-color: #fff;
      border-radius: 20px;
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
      text-align: left;
      padding: 4vh 4vw;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      position: relative;
      width: 90vw;
      max-width: 100vw;
      min-height: 90vh;
      overflow-y: auto;
      margin-top: 50px;
    }

    .doctor-info {
      flex: 1;
      padding-right: 2vw;
      margin-top: -25vh;
	  font-family: 'Kalpurush', sans-serif;
    }

    .doctor-image {
      flex-shrink: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100%;
      padding-left: 2vw;
      margin-top: -30vh;
    }

    .doctor-image img {
      width: 55vh;
      height: 55vh;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid #dee2e6;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      animation: floatImage 3s ease-in-out infinite;
    }

    @keyframes floatImage {
      0%   { transform: translateY(0); }
      50%  { transform: translateY(-10px); }
      100% { transform: translateY(0); }
    }

    .doctor-info h1 {
      font-size: 9.5vh;
      font-weight: bold;
    }

    .doctor-info p {
      font-size: 4vh;
      line-height: 1.2;
      margin: 1vh 0;
    }

    .status-icon {
      position: absolute;
      top: 2vh;
      right: 2vh;
      width: 5vh;
      height: 5vh;
      border-radius: 50%;
      background: #ccc;
      border: 2px solid #fff;
    }

    .status-icon.online {
      background: #4caf50;
    }

    .status-msg {
      position: absolute;
      bottom: 2vh;
      left: 2vh;
      right: 2vh;
      white-space: nowrap;
      overflow: hidden;
      font-weight: bold;
      color: #007bff;
      font-size: 5.5vh;
      height: 5.6vh;
      z-index: 1;
      margin-bottom: 12vh;
	  font-family: 'Kalpurush', sans-serif;
    }

    .status-msg span {
      display: inline-block;
      padding-left: 100%;
      animation: scroll-text 12s linear infinite;
    }

    @keyframes scroll-text {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-100%); }
    }

    .countdown {
      margin-top: 1vh;
      font-weight: bold;
      color: #e91e63;
      font-size: 4.5vh;
    }

    .navbar-custom {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      background-color: #007bff;
      z-index: 10;
      padding-top: 0.3rem;
      padding-bottom: 0.3rem;
      height: auto;
    }

    .navbar-custom .navbar-brand {
      color: #fff;
      font-weight: bold;
      font-size: 3.5vh;
      line-height: 1.2;
    }

    #slideDurationContainer {
      position: fixed;
      bottom: 0.5px;
      right: 5px;
      background: #fff;
      padding: 10px 15px;
      border-radius: 8px;
      box-shadow: 0 0 10px #aaa;
      z-index: 20;
      font-family: sans-serif;
      user-select: none;
    }

    #slideDurationContainer label {
      font-weight: bold;
      margin-right: 10px;
      font-size: 16px;
    }

    #slideDurationContainer input[type=range] {
      vertical-align: middle;
    }

    #slideDurationValue {
      font-weight: bold;
      margin-left: 10px;
      font-size: 16px;
      color: #007bff;
      min-width: 35px;
      display: inline-block;
      text-align: right;
    }

    #liveClock {
      color: #fff;
      font-size: 3.5vh;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-custom">
    <div class="container">
      <div class="row w-100 justify-content-between align-items-center">
        <div class="col-auto">
          <span class="navbar-brand">📡 আজকের ডাক্তার সমূহঃ</span>
        </div>
        <div class="col text-left" id="liveClock"></div>
        <div class="col-auto"></div>
      </div>
    </div>
  </nav>

  <div id="carousel-wrapper">
    <div id="carousel-container"></div>
  </div>

  <div id="slideDurationContainer">
    <label for="slideDuration">Slide Duration (seconds):</label>
    <input type="range" id="slideDuration" min="20" max="120" value="20" step="5" />
    <span id="slideDurationValue">20</span>s
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script>
    let countdownTimers = {};
    let activeDoctors = [];
    let currentIndex = 0;

    function startCountdown(id, endTimeStr) {
      clearInterval(countdownTimers[id]);
      if (!endTimeStr) return;

      const endDate = new Date(endTimeStr);
      countdownTimers[id] = setInterval(() => {
        const now = new Date();
        const remaining = endDate - now;

        if (remaining <= 0) {
          $("#countdown-" + id).text("✅ Time expired");
          clearInterval(countdownTimers[id]);
          return;
        }

        const h = Math.floor(remaining / 3600000);
        const m = Math.floor((remaining % 3600000) / 60000);
        const s = Math.floor((remaining % 60000) / 1000);
        $("#countdown-" + id).text(`⏳ Remaining: ${h}h ${m}m ${s}s`);
      }, 1000);
    }

    function updateSlides(doctors) {
      const newActiveDoctors = doctors.filter((d) => d.online_status == 1);
      const newIds = new Set(newActiveDoctors.map((d) => d.id));

      for (let id in countdownTimers) {
        if (!newIds.has(parseInt(id))) {
          clearInterval(countdownTimers[id]);
          delete countdownTimers[id];
        }
      }

      activeDoctors = newActiveDoctors;
      const container = $("#carousel-container");

      newActiveDoctors.forEach((d) => {
        let slide = $(`#doctor-slide-${d.id}`);
        if (slide.length === 0) {
          const statusClass = d.online_status == 1 ? "online" : "";
          // INSIDE: updateSlides(doctors)

const slideHtml = `
  <div class="doctor-slide" id="doctor-slide-${d.id}">
    <div class="card doctor-card">
      <div class="status-icon ${statusClass}" id="status-icon-${d.id}"></div>
      <div class="doctor-info">
        <h1>${d.name}</h1>
        <p style="font-size:25px;">
          <strong>${d.specialty}</strong><br/>
          <strong>${d.degrees}</strong><br/>
          <strong>${d.position}</strong><br/>
          ${d.hospital}
        </p>
        <p style="font-size:25px;"><strong>রোগী দেখার সময়ঃ</strong><br/>${d.visiting_time}</p>
        <div class="countdown" id="countdown-${d.id}"></div>
      </div>
      <div class="doctor-image">
        <img src="${d.photo_url}" alt="${d.name}" />
      </div>
      <div class="status-msg" id="scroll-${d.id}"><span>${d.status_message}</span></div>
    </div>
  </div>`;

          container.append(slideHtml);
          if (d.end_time) startCountdown(d.id, d.end_time);
        } else {
          $(`#doctor-slide-${d.id} h2`).text(d.name);
$(`#doctor-slide-${d.id} img`).attr("src", d.photo_url).attr("alt", d.name);

// ✅ This line is updated
$(`#doctor-slide-${d.id} p`).eq(0).html(`<strong>${d.specialty}</strong><br/><strong>${d.degrees}</strong><br/><strong>${d.position}</strong><br/>${d.hospital}`);

$(`#doctor-slide-${d.id} p`).eq(1).html(`<strong>রোগী দেখার সময়ঃ</strong><br/>${d.visiting_time}`);
$(`#scroll-${d.id} span`).text(d.status_message);
$(`#status-icon-${d.id}`).toggleClass("online", d.online_status == 1);

          if (d.end_time) startCountdown(d.id, d.end_time);
          else {
            clearInterval(countdownTimers[d.id]);
            $(`#countdown-${d.id}`).text("");
          }
        }
      });

      container.find(".doctor-slide").each(function () {
        const id = parseInt(this.id.replace("doctor-slide-", ""));
        if (!newIds.has(id)) {
          $(this).remove();
          clearInterval(countdownTimers[id]);
        }
      });

      if (activeDoctors.length === 0) {
        container.html(`<div class="doctor-slide active"><div class="doctor-card"><h2>No active doctors</h2></div></div>`);
        currentIndex = 0;
        $("#carousel-container").css("transform", `translateX(0)`);
        return;
      }

      if (currentIndex >= activeDoctors.length) currentIndex = 0;
      const offsetX = -currentIndex * window.innerWidth;
      container.css("transform", `translateX(${offsetX}px)`);
    }

    function rotateSlides() {
      if (activeDoctors.length === 0) return;
      currentIndex = (currentIndex + 1) % activeDoctors.length;
      const offsetX = -currentIndex * window.innerWidth;
      $("#carousel-container").css("transform", `translateX(${offsetX}px)`);
    }

    function fetchDoctors() {
      $.getJSON("fetch_doctors_json.php", (data) => {
        updateSlides(data);
      });
    }

    let slideInterval = null;
    function startSlideRotation() {
      if (slideInterval) clearInterval(slideInterval);
      const durationSeconds = parseInt($("#slideDuration").val(), 10);
      $("#slideDurationValue").text(durationSeconds);
      slideInterval = setInterval(() => {
        rotateSlides();
      }, durationSeconds * 1000);
    }

    function updateClock() {
      const now = new Date();
      const options = { weekday: 'long' };
      const day = now.getDate().toString().padStart(2, '0');
      const month = now.toLocaleString('en-US', { month: 'short' }).toUpperCase();
      const year = now.getFullYear();
      const weekday = now.toLocaleDateString('en-US', options);
      let hours = now.getHours();
      const minutes = now.getMinutes().toString().padStart(2, '0');
      const seconds = now.getSeconds().toString().padStart(2, '0');
      const ampm = hours >= 12 ? 'PM' : 'AM';
      hours = hours % 12 || 12;
      const timeStr = `${hours}:${minutes}:${seconds} ${ampm} || ${day}/${month}/${year} || ${weekday} `;
      $("#liveClock").text(timeStr);
    }

    fetchDoctors();
    startSlideRotation();
    setInterval(fetchDoctors, 10000);
    $("#slideDuration").on("input change", () => startSlideRotation());
    $(window).on('resize', () => {
      const offsetX = -currentIndex * window.innerWidth;
      $("#carousel-container").css("transform", `translateX(${offsetX}px)`);
    });

    setInterval(updateClock, 1000);
    updateClock();
  </script>
</body>
</html>
