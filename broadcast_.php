<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <title>Doctors Broadcast</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link
    rel="stylesheet"
    href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
  />
  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      overflow: hidden;
      background-color: #f8f9fa;
    }

    .doctor-slide {
      display: none;
      justify-content: center;
      align-items: center;
      height: 100vh;
      animation: fade 1s ease-in-out;
    }

    .doctor-slide.active {
      display: flex;
    }

    .doctor-card {
  background-color: #fff;
  border-radius: 20px;
  text-align: center;
  padding: 4vh 4vw;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  position: relative;
  width: 90vw;
  max-width: 100vw;
  min-height: 90vh;
  overflow-y: auto;  /* allow scrolling inside card if needed */
}


    .doctor-card img {
      width: 30vh;
      height: 30vh;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 2vh;
      border: 5px solid #dee2e6;
    }

    .doctor-card h4 {
      font-size: 4vh;
      font-weight: bold;
    }

    .doctor-card p {
      font-size: 2.8vh;
      line-height: 1.6;
      margin: 1vh 0;
    }

    .status-icon {
  position: absolute;
  top: 2vh;
  right: 2vh;
  width: 5vh;   /* bigger width */
  height: 5vh;  /* bigger height */
  border-radius: 50%;
  background: #ccc;
  border: 2px solid #fff;
}


.status-icon.online {
  background: #4caf50;
}


    .status-msg {
  white-space: nowrap;
  overflow: hidden;
  box-sizing: border-box;
  font-weight: bold;
  color: #007bff;
  font-size: 3.5vh;
  margin-top: 2vh;
  margin-bottom: 2vh;  /* Add spacing below */
  height: 4.5vh;
}


    .status-msg span {
      display: inline-block;
      padding-left: 100%;
      animation: scroll-text 12s linear infinite;
    }

    @keyframes scroll-text {
      0% {
        transform: translateX(0%);
      }
      100% {
        transform: translateX(-100%);
      }
    }

    .countdown {
  margin-top: 1vh;
  font-weight: bold;
  color: #e91e63;
  font-size: 3.5vh;
}


    @keyframes fade {
      from { opacity: 0; }
      to { opacity: 1; }
    }

  .navbar-custom {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  background-color: #007bff;
  z-index: 10;
  padding-top: 0.3rem;  /* reduce vertical padding */
  padding-bottom: 0.3rem;
  height: auto;         /* ensure it wraps content */
}

.navbar-custom .navbar-brand {
  color: #fff;
  font-weight: bold;
  font-size: 3vh;  /* smaller font size */
  line-height: 1.2;
}

  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-custom">
    <div class="container">
      <span class="navbar-brand">📡 Doctors Live Broadcast Panel</span>
    </div>
  </nav>

  <!-- Slides container -->
  <div id="carousel-container"></div>

  <!-- jQuery -->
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
          const slideHtml = `
          <div class="doctor-slide" id="doctor-slide-${d.id}">
            <div class="card doctor-card">
              <div class="status-icon ${statusClass}" id="status-icon-${d.id}"></div>
              <img src="${d.photo_url}" alt="${d.name}" class="mx-auto d-block" />
              <h2 style="font-size:40px;">${d.name}</h2>
              <p>${d.specialty}<br/>${d.degrees}<br/>${d.position}<br/>${d.hospital}</p>
              <p><strong>রোগী দেখার সময়ঃ</strong><br/>${d.visiting_time}</p>
              <div class="status-msg" id="scroll-${d.id}"><span>${d.status_message}</span></div>
              <div class="countdown" id="countdown-${d.id}"></div>
            </div>
          </div>`;
          container.append(slideHtml);
          if (d.end_time) startCountdown(d.id, d.end_time);
        } else {
          $(`#status-icon-${d.id}`).toggleClass("online", d.online_status == 1);
          $(`#scroll-${d.id} span`).text(d.status_message);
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

      const slides = container.find(".doctor-slide");
      if (slides.length === 0) {
        container.html('<div class="doctor-slide active"><div class="doctor-card"><h2>No active doctors</h2></div></div>');
        currentIndex = 0;
        return;
      }

      if (currentIndex >= slides.length) currentIndex = 0;
      slides.removeClass("active");
      slides.eq(currentIndex).addClass("active");
    }

    function rotateSlides() {
      const slides = $(".doctor-slide");
      if (activeDoctors.length === 0) return;

      slides.removeClass("active");
      currentIndex = (currentIndex + 1) % activeDoctors.length;
      $(`#doctor-slide-${activeDoctors[currentIndex].id}`).addClass("active");
    }

    function fetchDoctors() {
      $.getJSON("fetch_doctors_json.php", (data) => {
        updateSlides(data);
      });
    }

    fetchDoctors();
    setInterval(fetchDoctors, 10000);
    setInterval(rotateSlides, 5000); // Faster rotation for live TV style
  </script>
</body>
</html>
