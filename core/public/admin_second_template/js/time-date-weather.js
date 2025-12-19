 // Time and Date Display
  function updateTime() {
    const now = new Date();

    // Update time
    document.getElementById("time").textContent = now.toLocaleTimeString([], {
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    });

    // Update date (only once)
    document.getElementById("date").textContent = now.toLocaleDateString(undefined, {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  }

  setInterval(updateTime, 1000);
  updateTime();

  // Static Weather Info
  document.getElementById("weather").textContent = "Cabagan Isabela, 29°C";