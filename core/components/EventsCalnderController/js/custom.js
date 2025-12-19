
const module = `${URL_BASED}component/eventsCalnder/`;
const component = `component/eventsCalnder/`;


const calendarGrid = document.getElementById('calendar-grid');
const monthYear = document.getElementById('month-year');
const prevMonthBtn = document.getElementById('prev-month');
const nextMonthBtn = document.getElementById('next-month');
const upcomingEventsList = document.getElementById('upcomingEventsList');
const allEventsList = document.getElementById('allEventsList');
const eventsModal = document.getElementById('events-modal');
const modalCloseBtn = document.getElementById('modal-close');
const modalEventsContainer = document.getElementById('modal-events-container');

const tabButtons = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');

const addEventBtn = document.getElementById('add-event-btn');
const addEventModal = document.getElementById('add-event-modal');
const closeAddEventBtn = document.getElementById('close-add-event');
const addEventForm = document.getElementById('add-event-form');

const editEventModal = document.getElementById('edit-event-modal');
const closeEditEventBtn = document.getElementById('close-edit-event');
const editEventForm = document.getElementById('edit-event-form');

    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();

    let events = [];



    function fetchEvents() {
      fetch('getListofEvent', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(response => response.json())
        .then(data => {
          events = data;
          renderCalendar(currentMonth, currentYear);
          renderUpcomingEvents();
          renderAllEvents();
        })
        .catch(error => {
          console.error('Fetch error:', error);
        });
    }

    function formatTime(time24) {
      let [hour, minute] = time24.split(':');
      hour = parseInt(hour);
      const ampm = hour >= 12 ? 'PM' : 'AM';
      hour = hour % 12 || 12;
      return `${hour}:${minute} ${ampm}`;
    }

    function formatDate(date) {
      return date.toISOString().split('T')[0];
    }

    function renderCalendar(month, year) {
      calendarGrid.innerHTML = '';
      monthYear.textContent = `${new Date(year, month).toLocaleString('default', { month: 'long' })} ${year}`;
      const firstDay = new Date(year, month, 1).getDay();
      const daysInMonth = new Date(year, month + 1, 0).getDate();

      for (let i = 0; i < firstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.classList.add('day', 'inactive');
        calendarGrid.appendChild(emptyDay);
      }

      for (let day = 1; day <= daysInMonth; day++) {
        const dayCell = document.createElement('div');
        dayCell.classList.add('day');
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        if (dateStr === formatDate(currentDate)) dayCell.classList.add('today');

        const dayEvents = events.filter(ev => ev.date === dateStr);
        if (dayEvents.length > 0) {
          dayCell.classList.add('has-event');
          dayCell.setAttribute('title', dayEvents.map(ev => ev.title).join(', '));
          const dot = document.createElement('div');
          dot.classList.add('event-dot');
          dayCell.appendChild(dot);
        }

        const dateNumber = document.createElement('div');
        dateNumber.classList.add('date-number');
        dateNumber.textContent = day;
        dayCell.appendChild(dateNumber);

        dayCell.addEventListener('click', () => {
          if (dayEvents.length === 0) {
            alert('No events today.');
          } else {
            openEventsModal(dateStr, dayEvents);
          }
        });

        calendarGrid.appendChild(dayCell);
      }
    }

    function openEventsModal(dateStr, dayEvents) {
      modalEventsContainer.innerHTML = `<h3>Events for ${new Date(dateStr).toLocaleDateString(undefined, {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
      })}</h3>`;

      dayEvents.forEach(ev => {
        const evDiv = document.createElement('div');
        evDiv.classList.add('modal-event');
        evDiv.innerHTML = `
          <h4>${ev.title}</h4>
          <p><strong>Time:</strong> ${formatTime(ev.time)}</p>
          <p><strong>Location:</strong> ${ev.location}</p>
          <p>${ev.description}</p>
        `;
        modalEventsContainer.appendChild(evDiv);
      });

      modalEventsContainer.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => handleEditEvent(btn.dataset.id));
      });
      modalEventsContainer.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => handleDeleteEvent(btn.dataset.id));
      });

      eventsModal.style.display = 'block';
      eventsModal.setAttribute('aria-hidden', 'false');
    }

    function renderUpcomingEvents() {
      upcomingEventsList.innerHTML = '';
      const now = new Date();
      const upcoming = events.filter(ev => new Date(ev.date + 'T' + ev.time) >= now)
        .sort((a, b) => new Date(a.date + 'T' + a.time) - new Date(b.date + 'T' + b.time));
      if (upcoming.length === 0) {
        upcomingEventsList.innerHTML = '<li>No upcoming events.</li>';
        return;
      }
      upcoming.forEach(ev => {
        const li = document.createElement('li');
        li.innerHTML = `<strong>${new Date(ev.date).toLocaleDateString()}</strong>: ${ev.title} @ ${formatTime(ev.time)}`;
        li.addEventListener('click', () => openEventsModal(ev.date, [ev]));
        upcomingEventsList.appendChild(li);
      });
    }

    function renderAllEvents() {
      allEventsList.innerHTML = '';
      if (events.length === 0) {
        allEventsList.innerHTML = '<li>No events available.</li>';
        return;
      }
      [...events].sort((a, b) => new Date(a.date + 'T' + a.time) - new Date(b.date + 'T' + b.time)).forEach(ev => {
        const li = document.createElement('li');
        li.innerHTML = `<strong>${new Date(ev.date).toLocaleDateString()}</strong>: ${ev.title} @ ${formatTime(ev.time)}`;
        li.addEventListener('click', () => openEventsModal(ev.date, [ev]));
        allEventsList.appendChild(li);
      });
    }

    function handleEditEvent(id) {
  const event = events.find(e => e.id == id);
  if (!event) return;

  // Populate fields
  document.getElementById('edit-event-id').value = event.id;
  document.getElementById('edit-event-title-input').value = event.title;
  document.getElementById('edit-event-date').value = event.date;
  document.getElementById('edit-event-time').value = event.time;
  document.getElementById('edit-event-location').value = event.location;
  document.getElementById('edit-event-description').value = event.description;

  // Show edit modal
  editEventModal.style.display = 'block';
  editEventModal.setAttribute('aria-hidden', 'false');
}


 function handleEditEvent(id) {
  const event = events.find(e => e.id == id);
  if (!event) return;

  // Populate fields
  document.getElementById('edit-event-id').value = event.id;
  document.getElementById('edit-event-title-input').value = event.title;
  document.getElementById('edit-event-date').value = event.date;
  document.getElementById('edit-event-time').value = event.time;
  document.getElementById('edit-event-location').value = event.location;
  document.getElementById('edit-event-description').value = event.description;

  // Show edit modal
  editEventModal.style.display = 'block';
  editEventModal.setAttribute('aria-hidden', 'false');
}

function handleDeleteEvent(id) {
  if (!confirm('Are you sure you want to delete this event?')) return;

  fetch('dashboard-admin-events-calendar-page-delete_event.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id })
  })
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success') {
        fetchEvents(); // Reload the calendar and event list
        eventsModal.style.display = 'none';
        eventsModal.setAttribute('aria-hidden', 'true');
      } else {
        alert('Failed to delete event: ' + data.message);
      }
    })
    .catch(err => {
      console.error('Delete error:', err);
      alert('An error occurred while deleting the event.');
    });
}



   

    tabButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        tabButtons.forEach(b => b.classList.remove('active'));
        tabContents.forEach(tc => tc.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab + 'EventsList').classList.add('active');
      });
    });

    prevMonthBtn.addEventListener('click', () => {
      currentMonth--;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear--;
      }
      renderCalendar(currentMonth, currentYear);
    });

    nextMonthBtn.addEventListener('click', () => {
      currentMonth++;
      if (currentMonth > 11) {
        currentMonth = 0;
        currentYear++;
      }
      renderCalendar(currentMonth, currentYear);
    });

    // addEventBtn.addEventListener('click', () => {
    //   addEventModal.style.display = 'block';
    //   addEventModal.setAttribute('aria-hidden', 'false');
    // });

    closeAddEventBtn.addEventListener('click', () => {
      addEventModal.style.display = 'none';
      addEventModal.setAttribute('aria-hidden', 'true');
    });

    modalCloseBtn.addEventListener('click', () => {
      eventsModal.style.display = 'none';
      eventsModal.setAttribute('aria-hidden', 'true');
    });
    

    // $(document).on('click', '.modal-close', function() {
    //     eventsModal.style.display = 'none';
    //     eventsModal.setAttribute('aria-hidden', 'true');
    // });

    window.addEventListener('click', (e) => {
      if (e.target === addEventModal) {
        addEventModal.style.display = 'none';
        addEventModal.setAttribute('aria-hidden', 'true');
      }
      if (e.target === eventsModal) {
        eventsModal.style.display = 'none';
        eventsModal.setAttribute('aria-hidden', 'true');
      }

        if (e.target === editEventModal) {
            editEventModal.style.display = 'none';
            editEventModal.setAttribute('aria-hidden', 'true');
        }

    });

    // editEventForm.onsubmit = function (e) {
    //     e.preventDefault();
    //     const updatedEvent = {
    //         id: document.getElementById('edit-event-id').value,
    //         title: document.getElementById('edit-event-title-input').value,
    //         date: document.getElementById('edit-event-date').value,
    //         time: document.getElementById('edit-event-time').value,
    //         location: document.getElementById('edit-event-location').value,
    //         description: document.getElementById('edit-event-description').value
    //     };

    //     fetch('dashboard-admin-events-calendar-page-edit_event.php', {
    //         method: 'POST',
    //         headers: { 'Content-Type': 'application/json' },
    //         body: JSON.stringify(updatedEvent)
    //     })
    //         .then(res => res.json())
    //         .then(data => {
    //         if (data.status === 'success') {
    //             fetchEvents();
    //             editEventModal.style.display = 'none';
    //             editEventModal.setAttribute('aria-hidden', 'true');
    //             editEventForm.reset();
    //         } else {
    //             alert('Edit failed: ' + data.message);
    //         }
    //         });
    //     };

// closeEditEventBtn.addEventListener('click', () => {
//   editEventModal.style.display = 'none';
//   editEventModal.setAttribute('aria-hidden', 'true');
// });

fetchEvents();
  