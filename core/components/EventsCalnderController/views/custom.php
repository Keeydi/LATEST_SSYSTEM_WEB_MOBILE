 <style>

 .container {
  max-width: auto;
  padding: 20px;
  background: #2a2a4a;
  border-radius: 16px;
  display: flex;
  gap: 30px;
  flex-wrap: wrap;
  min-height: 600px;
}

.calendar-panel {
  flex: 1;
  min-width: 450px;
  background: #1f1f3b;
  border-radius: 16px;
  padding: 24px 28px;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.calendar-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.calendar-header h3 {
  margin: 0;
  font-size: 1.5rem;
}

.calendar-btn {
  background: #00b4d8;
  border: none;
  padding: 8px 14px;
  border-radius: 8px;
  color: white;
  cursor: pointer;
  font-size: 0.9rem;
}

.calendar-btn:hover {
  background-color: #00b4d8;
}

#calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 8px;
  min-height: 280px;
}

.day {
  background: #2a2a4a;
  border-radius: 10px;
  padding: 10px;
  min-height: 60px;
  cursor: pointer;
  position: relative;
  user-select: none;
}

.day.inactive {
  opacity: 0.4;
  cursor: default;
}

.day.today {
  border: 2px solid skyblue;
}

.day .date-number {
  font-weight: bold;
}

.day.has-event {
  background-color: rgba(130, 76, 175, 0.8);
  font-weight: bold;
  cursor: pointer;
}

.day.has-event:hover {
  background-color: rgba(124, 27, 235, 0.8);
}

.day.has-event[title] {
  position: relative;
}

.event-dot {
  width: 8px;
  height: 8px;
  background: skyblue;
  border-radius: 50%;
  position: absolute;
  bottom: 6px;
  right: 6px;
}

#month-year {
  font-weight: bold;
  font-size: 1.2rem;
}

.event-list-panel {
  flex: 1;
  min-width: 350px;
  background: #1f1f3b;
  border-radius: 16px;
  padding: 24px 28px;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.event-list-panel h4 {
  margin: 0 0 10px 0;
}

.modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0;
  top: 0;
  width: 100vw;
  height: 100vh;
  overflow: auto;
  background-color: rgba(0, 0, 0, 0.6) !important;
}

.modal-content {
  background-color: #2a2a4a !important;
  margin: 6% auto;
  padding: 20px;
  border-radius: 16px;
  max-width: 800px;
  color: #f1f1f1;
  max-height: 80vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-close {
  cursor: pointer;
  font-size: 28px;
  font-weight: bold;
  color: #bbb;
}

.modal-close:hover {
  color: white;
}

.modal-event {
  border-bottom: 1px solid #444;
  padding: 12px 0;
}

.modal-event:last-child {
  border-bottom: none;
}

.modal-event h4 {
  margin: 0 0 6px 0;
}

.modal-event p {
  margin: 3px 0;
}

.modal-content h2 {
  margin-top: 0;
}

.close-btn {
  float: right;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
  color: #bbb;
}

.close-btn:hover {
  color: white;
}

form label {
  display: block;
  margin: 12px 0 6px 0;
}

form input,
form textarea {
  width: 100%;
  padding: 8px;
  border-radius: 8px;
  border: none;
  font-size: 1rem;
  background: #1f1f3b;
  color: #f1f1f1;
}

form textarea {
  resize: vertical;
}

.datetime-group {
  display: flex;
  gap: 20px;
  margin-bottom: 12px;
}

.datetime-group .form-group {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.calendar-cell {
  border: 1px solid #ccc;
  padding: 8px;
  cursor: pointer;
  position: relative;
}

.calendar-cell.has-event {
  background-color: #d1f0d1;
  font-weight: bold;
}

.event-tabs {
  display: flex;
  margin-bottom: 12px;
  border-bottom: 2px solid #333;
}

.event-tabs .tab-btn {
  padding: 10px 18px;
  font-size: 0.95rem;
  background: transparent;
  color: #ccc;
  border: none;
  border-bottom: 3px solid transparent;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-right: 8px;
}

.event-tabs .tab-btn:hover {
  color: #fff;
  background: #2a2a4a;
  border-radius: 8px 8px 0 0;
}

.event-tabs .tab-btn.active {
  color: #ffffff;
  background: rgba(124, 27, 235, 0.8);
  border-radius: 8px 8px 0 0;
  border-bottom: 3px solid #00b4d8;
}

.tab-content {
  list-style: none;
  padding: 0;
  margin: 0;
  display: none;
  max-height: 400px;
  overflow-y: auto;
  border: 1px solid #333;
  border-radius: 0 0 12px 12px;
  background: #2a2a4a;
}

.tab-content.active {
  display: block;
}

#upcomingEventsList li,
#allEventsList li {
  padding: 12px 16px;
  border-bottom: 1px solid #444;
  color: #f1f1f1;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
}

#upcomingEventsList li:hover,
#allEventsList li:hover {
  background: #1f1f3b;
  color: white;
}

</style>

<section  style="background: #2a2a4a; padding: 2rem; color: white; min-height: 100vh; border-radius: 13px;">
  <h3 class="mb-4">📢 Event Calendar</h3>

 
  <section class="container">
    <div class="calendar-panel">
      <div class="calendar-header">
        <h3>📅 Events Calendar</h3>
      </div>

      <!-- Add Event Modal -->
        <div id="add-event-modal" class="modal" aria-hidden="true" role="dialog" aria-labelledby="add-event-title" style="display: none;">
          <div class="modal-content">
            <div class="modal-header">
              <h2 id="add-event-title">Add New Event</h2>
              <span id="close-add-event" class="modal-close" tabindex="0" role="button" aria-label="Close modal">&times;</span>
            </div>
            <form id="add-event-form">
              <label for="event-title">Title</label>
              <input type="text" id="event-title" required />

              <div class="datetime-group">
                <div class="form-group">
                  <label for="event-date">Date</label>
                  <input type="date" id="event-date" required />
                </div>
                <div class="form-group">
                  <label for="event-time">Time</label>
                  <input type="time" id="event-time" required />
                </div>
              </div>

              <label for="event-location">Location</label>
              <input type="text" id="event-location" required />

              <label for="event-description">Description</label>
              <textarea id="event-description" rows="3" required></textarea>

              <button type="submit" id="save-event">Save Event</button>
            </form>
          </div>
        </div>


      <!-- Calendar Navigation -->
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <button id="prev-month" class="calendar-btn">Prev</button>
        <span id="month-year">Month Year</span>
        <button id="next-month" class="calendar-btn">Next</button>
      </div>

      <!-- Calendar Grid -->
      <div id="calendar-grid"></div>
    </div>

    <!-- Event List Panel -->
    <div class="event-list-panel">
      <div class="event-tabs">
        <button class="tab-btn active" data-tab="upcoming">📌 Upcoming Events</button>
        <button class="tab-btn" data-tab="all">🗂️ All Events</button>
      </div>
      <ul id="upcomingEventsList" class="tab-content active"></ul>
      <ul id="allEventsList" class="tab-content"></ul>
    </div>
  </section>

  <!-- View Events Modal -->
  <div id="events-modal" class="modal" aria-hidden="true" aria-labelledby="modal-title" role="dialog" style="display: none;">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="modal-title">Events Details</h2>
        <span id="modal-close" class="modal-close" tabindex="0" role="button" aria-label="Close modal">&times;</span>
      </div>
      <div id="modal-events-container" style="margin:12px"></div>
    </div>
  </div>


</section>

