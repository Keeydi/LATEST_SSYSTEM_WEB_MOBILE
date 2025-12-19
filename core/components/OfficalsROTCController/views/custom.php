
<section class="main-main-content" style="background: #0f0c27; padding: 5px; min-height: 80vh; color: white;">

<section style="background: #0f0c27; padding: 5px; color: white; font-family: 'Segoe UI', sans-serif; min-height: 100vh;">
  <div style="max-width: 2200px; margin: auto; display: flex; flex-direction: column; gap: 1px;">

    <div style="display: flex; gap: 2rem; flex-wrap: wrap; justify-content: space-between;">

  <!-- Barangay Officials -->
  <div style="flex: 1; min-width: 300px; background: #161432; border-radius: 12px; padding: 1.5rem; box-shadow: 0 0 12px rgba(0,0,0,0.6);">

    <!-- Title, Chairman, Councilor #1 in one row -->
    <div style="display: flex; align-items: center; gap: 2px; margin-bottom: 4px; justify-content: space-between;">
      <div style="color: #00b4d8; font-size: 1.75rem; font-weight: 700; margin-left: 58px;">
  ISUCC ADMIN
</div>


      <!-- Chairman -->
      <div id="barangayChairmanContainer" style="display: flex; margin-left:5px"></div>

      <!-- Councilor #1 -->
      <div id="barangayCouncilorOneContainer" style="display: flex; margin-right: 40px"></div>
    </div>

    <!-- Councilors 2-7 -->
    <div id="barangayCouncilorsContainer" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 10px;"></div>
  </div>

  <!-- SK Officials -->
  <div style="flex: 1; min-width: 300px; background: #161432; border-radius: 12px; padding: 1.5rem; box-shadow: 0 0 12px rgba(0,0,0,0.6);display:none;">

    <!-- Title, SK Chairman, SK Councilor #1 in one row -->
    <div style="display: flex; align-items: center; gap: 2px; margin-bottom:4px; justify-content: space-between;">
      <div style="color: #00b4d8; font-size: 1.75rem; font-weight: 700; margin-left: 58px;">
        CADET`S OFFICER
      </div>

      <!-- SK Chairman -->
      <div id="skChairmanContainer"  style="display: flex; margin-left:5px"></div>

      <!-- SK Councilor #1 -->
      <div id="skCouncilorOneContainer" style="display: flex; margin-right: 40px"></div>
    </div>

    <!-- SK Councilors 2-7 -->
    <div id="skCouncilorsContainer" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 10px;"></div>
  </div>

</div>


   <!-- Two-column layout: Update Form | Contact Directory -->
<div style="display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center; margin: 1.50rem auto; max-width: 1300px; font-family: 'Segoe UI', sans-serif; color: white;">

  <!-- Official Update Form -->
  <div style="background: #161432; border-radius: 12px; padding: 2rem; box-shadow: 0 0 12px rgba(0,0,0,0.6); flex: 1 1 400px;">
    <h2 style="color: #00b4d8; margin-bottom: 1.5rem;">Update OFFICER</h2>

    <form id="updateForm" style="display: flex; flex-wrap: wrap; gap: 1rem;">
      <!-- Full Name -->
      <div style="flex: 1 1 48%;">
        <label for="nameInput" style="font-weight: 600;">Full Name</label>
        <input type="text" id="nameInput" placeholder="Enter full name" required style="width: 100%; padding: 0.6rem; border-radius: 8px; border: none; background: #2a2a4a; color: white;" />
      </div>

      <!-- Position -->
      <div style="flex: 1 1 48%;">
        <label for="positionSelect" style="font-weight: 600;">Select Position</label>
        <select id="positionSelect" required style="width: 100%; padding: 0.6rem; border-radius: 8px; border: none; background: #2a2a4a; color: white;">
          <optgroup label="DESIGNATION">
            <option value="0">Commandant</option>
            <option value="1">Ass Commandant</option>
            <option value="2">Admin NCO</option>
            <option value="3">TACNCO</option>
            <option value="4">GMA</option>
         
          </optgroup>
        
        </select>
      </div>

      <!-- Contact Number -->
      <div style="flex: 1 1 48%;">
        <label for="contactInput" style="font-weight: 600;">Contact Number</label>
        <input type="text" id="contactInput" placeholder="Enter contact number" style="width: 100%; padding: 0.6rem; border-radius: 8px; border: none; background: #2a2a4a; color: white;" />
      </div>

      <!-- Email -->
      <div style="flex: 1 1 48%;">
        <label for="emailInput" style="font-weight: 600;">Email Address</label>
        <input type="email" id="emailInput" placeholder="Enter email address" style="width: 100%; padding: 0.6rem; border-radius: 8px; border: none; background: #2a2a4a; color: white;" />
      </div>

      <!-- Upload -->
      <div style="flex: 1 1 48%;">
        <label for="photoInput" style="font-weight: 600;">Upload Photo</label>
        <input type="file" id="photoInput" accept="image/*" style="width: 100%; color: white;" />
      </div>

      <!-- Photo Preview -->
      <div style="flex: 1 1 48%; display: flex; justify-content: center; align-items: center;">
        <img id="photoPreview" src="https://via.placeholder.com/120" alt="Photo Preview" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 2px solid #00b4d8;" />
      </div>

      <div style="flex-basis: 100%; text-align: center; margin-top: 1.5rem;">
        <button type="submit" style="width: 100%; background: #00b4d8; border: none; padding: 0.9rem; border-radius: 12px; color: white; font-weight: 600; font-size: 1.1rem; cursor: pointer;">
          Save OFFICER
        </button>
      </div>
    </form>


    <div style="max-height: 240px; overflow-y: auto; border: 1px solid #2a2a4a; border-radius: 8px;display:none">
    <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
      <thead>
        <tr style="background: #2a2a4a;">
          <th style="padding: 10px; text-align: left; color: #00b4d8;">Name</th>
          <th style="padding: 10px; text-align: left; color: #00b4d8;">Contact #1</th>
          <th style="padding: 10px; text-align: left; color: #00b4d8;">Contact #2</th>
          <th style="padding: 10px; text-align: left; color: #00b4d8;">Email</th>
        </tr>
      </thead>
      <tbody id="contactList" style="background: #1f1d3a;"></tbody>
    </table>
  </div>
  </div>


  </div>
</section>
</section>
<script>
// Containers for display
const barangayChairmanContainer = document.getElementById('barangayChairmanContainer');
const barangayCouncilorOneContainer = document.getElementById('barangayCouncilorOneContainer');
const barangayCouncilorsContainer = document.getElementById('barangayCouncilorsContainer');
const skChairmanContainer = document.getElementById('skChairmanContainer');
const skCouncilorOneContainer = document.getElementById('skCouncilorOneContainer');
const skCouncilorsContainer = document.getElementById('skCouncilorsContainer');

// Form elements
const positionSelect = document.getElementById('positionSelect');
const nameInput = document.getElementById('nameInput');
const contactInput = document.getElementById('contactInput');
const emailInput = document.getElementById('emailInput');
const photoInput = document.getElementById('photoInput');
const photoPreview = document.getElementById('photoPreview');
const updateForm = document.getElementById('updateForm');

// Official data storage
let officialsData = new Array(16).fill(null);
// Position mapping
const positionMap = {
  'Commandant': 0,
  'Ass Commandant': 1,
  'Admin NCO': 2,
  'TACNCO': 3,  
  'GMA': 4,
  'Councilor #5': 5,
  'Councilor #6': 6,
  'Councilor #7': 7,
  'SK Chairman': 8,
  'SK Councilor #1': 9,
  'SK Councilor #2': 10,
  'SK Councilor #3': 11,
  'SK Councilor #4': 12,
  'SK Councilor #5': 13,
  'SK Councilor #6': 14,
  'SK Councilor #7': 15
};

// Update photo preview
photoInput.addEventListener('change', e => {
  const file = e.target.files[0];
  if (!file) {
    photoPreview.src = 'https://via.placeholder.com/120';
    return;
  }
  const reader = new FileReader();
  reader.onload = e2 => {
    photoPreview.src = e2.target.result;
  };
  reader.readAsDataURL(file);
});

// Create profile card
function createProfileCard({ name, position, contact, email, photo }) {
  const card = document.createElement('div');
  card.style.cssText = `
    background: #2a2a4a;
    border-radius: 12px;
    padding: 1rem;
    width: 150px;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    margin-bottom: 10px;
  `;
  card.innerHTML = `
    <div style="width: 90px; height: 90px; border-radius: 50%; overflow: hidden; margin: 0 auto 0.6rem auto; border: 2px solid #00b4d8;">
      <img src="${photo || 'https://via.placeholder.com/90?text=No+Photo'}" alt="${name || position}" 
        style="width: 100%; height: 100%; object-fit: cover; display: block;" />
    </div>
    <h4 style="margin: 0; font-size: 1rem;">${name || 'No Name'}</h4>
    <p style="margin: 0.3rem 0; color: #ccc; font-size: 0.9rem;">${position}</p>
    <p style="margin: 0; font-size: 0.85rem; color: #aaa;">📞 ${contact || 'N/A'}</p>
    <p style="margin: 0; font-size: 0.8rem; color: #aaa;">✉️ ${email || 'N/A'}</p>
  `;
  return card;
}

// Render profiles to containers
function renderProfiles() {
  barangayChairmanContainer.innerHTML = '';
  barangayCouncilorOneContainer.innerHTML = '';
  barangayCouncilorsContainer.innerHTML = '';
  skChairmanContainer.innerHTML = '';
  skCouncilorOneContainer.innerHTML = '';
  skCouncilorsContainer.innerHTML = '';

  if (officialsData[0]) barangayChairmanContainer.appendChild(createProfileCard(officialsData[0]));
  if (officialsData[1]) barangayCouncilorOneContainer.appendChild(createProfileCard(officialsData[1]));
  officialsData.slice(2, 8).forEach(off => {
    if (off) barangayCouncilorsContainer.appendChild(createProfileCard(off));
  });

  if (officialsData[8]) skChairmanContainer.appendChild(createProfileCard(officialsData[8]));
  if (officialsData[9]) skCouncilorOneContainer.appendChild(createProfileCard(officialsData[9]));
  officialsData.slice(10, 16).forEach(off => {
    if (off) skCouncilorsContainer.appendChild(createProfileCard(off));
  });
}

// Load data from server
function loadOfficialsFromServer() {
  fetch('getListofOffical')
    .then(res => res.json())
    .then(data => {
      officialsData = new Array(16).fill(null);
      data.forEach(off => {
        const idx = positionMap[off.position];
        console.log(off.position);
        if (idx !== undefined) {
          officialsData[idx] = off;
        }
      });
      renderProfiles();
      positionSelect.dispatchEvent(new Event('change'));
    })
    .catch(err => {
      console.error("Error loading officials:", err);
      alert("Failed to load officials.");
    });
}

// Form selection change
positionSelect.addEventListener('change', () => {
  const idx = Number(positionSelect.value);
  const official = officialsData[idx] || { name: '', contact: '', email: '', photo: '' };
  nameInput.value = official.name || '';
  contactInput.value = official.contact || '';
  emailInput.value = official.email || '';
  photoPreview.src = official.photo || 'https://via.placeholder.com/120';
  photoInput.value = '';
});

// Form submission
updateForm.addEventListener('submit', e => {
  e.preventDefault();
  const idx = Number(positionSelect.value);
  const name = nameInput.value.trim();
  const contact = contactInput.value.trim();
  const email = emailInput.value.trim();
  const existingPhoto = officialsData[idx]?.photo || '';
  const photo = photoPreview.src !== 'https://via.placeholder.com/120' ? photoPreview.src : '';

  if (!name) {
    alert("Name is required.");
    return;
  }

  const payload = {
    position: positionSelect.options[positionSelect.selectedIndex].text,
    name,
    contact,
    email,
    photo: photo || existingPhoto
  };

  fetch('updateOfficials', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      officialsData[idx] = payload;
      renderProfiles();
      // alert('Official updated!');
    } else {
      // alert(data.error || 'Failed to update official.');
    }
  })
  .catch(() => {
    // alert("Error updating official.");
  });
});

// Load initial data
loadOfficialsFromServer();
</script>


<script>
document.addEventListener('DOMContentLoaded', () => {
  fetchContacts();
});

function fetchContacts() {
  fetch('get_contacts')
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById('contactList');
      tbody.innerHTML = '';
      data.forEach(contact => addContactRow(contact));
    });
}

function addContactRow(contact) {
  const tbody = document.getElementById('contactList');
  const row = document.createElement('tr');
  row.dataset.id = contact.id;

  row.innerHTML = `
    <td>${contact.name}</td>
    <td>${contact.contact1}</td>
    <td>${contact.contact2 || '-'}</td>
    <td>${contact.email || '-'}</td>
  `;
  tbody.appendChild(row);
}

function addContact() {
  const name = document.getElementById('contactName').value.trim();
  const contact1 = document.getElementById('contactNum1').value.trim();
  const contact2 = document.getElementById('contactNum2').value.trim();
  const email = document.getElementById('contactEmail').value.trim();

  if (!name || !contact1) {
    alert("Name and Contact Number 1 are required.");
    return;
  }

  const payload = { name, contact1, contact2, email };

  fetch('api/add_contact.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      payload.id = data.id;
      addContactRow(payload);
      document.getElementById('contactDirectoryForm').reset();
    } else {
      alert(data.error || 'Failed to add contact');
    }
  });
}

function deleteContact(btn) {
  const row = btn.closest('tr');
  const id = row.dataset.id;

  if (!confirm('Are you sure you want to delete this contact?')) return;

  fetch('api/delete_contact.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) row.remove();
    else alert(data.error || 'Failed to delete contact');
  });
}

function editContact(btn) {
  const row = btn.closest('tr');
  const cells = row.querySelectorAll('td');
  const id = row.dataset.id;
  const isEditing = btn.textContent === 'Save';

  if (isEditing) {
    const inputs = row.querySelectorAll('input');
    const updated = {
      id,
      name: inputs[0].value,
      contact1: inputs[1].value,
      contact2: inputs[2].value,
      email: inputs[3].value
    };

    fetch('api/update_contact.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(updated)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        cells[0].innerHTML = updated.name;
        cells[1].innerHTML = updated.contact1;
        cells[2].innerHTML = updated.contact2 || '-';
        cells[3].innerHTML = updated.email || '-';
        btn.textContent = 'Edit';
      } else {
        alert(data.error || 'Update failed');
      }
    });

  } else {
    const name = cells[0].textContent;
    const contact1 = cells[1].textContent;
    const contact2 = cells[2].textContent === '-' ? '' : cells[2].textContent;
    const email = cells[3].textContent === '-' ? '' : cells[3].textContent;

    cells[0].innerHTML = `<input value="${name}" />`;
    cells[1].innerHTML = `<input value="${contact1}" />`;
    cells[2].innerHTML = `<input value="${contact2}" />`;
    cells[3].innerHTML = `<input value="${email}" />`;

    btn.textContent = 'Save';
  }
}
</script>

