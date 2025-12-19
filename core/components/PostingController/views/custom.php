

<!-- Wrapper Container -->
<div style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap; ">

  <!-- 📢 Posting Form Panel (Left Side) -->
  <div style="
    flex: 1;
    min-width: 450px;
    max-width: 500px;
    background: #2a2a4a;
    padding: 22px;
    border-radius: 16px;
    color: #f1f1f1;
    font-family: 'Segoe UI', sans-serif;
  ">
    <h4 style="margin-bottom: 1.5rem; font-size: 1.5rem;">📢 ISUCC Posting Center</h4>
    <p style="margin-bottom: 2rem; color: #ccc;">
      Create, manage, and publish ISUCC announcements, memos, and other important communications.
    </p>

    <form action="aftersubmit" method="POST" enctype="multipart/form-data" style="margin-bottom: 2.5rem;">
      
      <!-- Grouped Fields -->
      <div style="display: flex; gap: 20px; margin-bottom: 1rem; flex-wrap: wrap;">
        
        <!-- Author -->
        <div style="flex: 1; min-width: 250px;color:white">
          <label for="author" style="font-weight: bold;">Posted By</label><br />
          <input type="text" name="author" id="author" required
            placeholder="Enter your name or position (e.g., Admin Juan)"
            style="width: 100%; padding: 10px; border-radius: 8px; border: none; color: white; background-color: #414167;" />
        </div>


        <div style="flex: 1; min-width: 250px;color:white">
          <label for="event_date" style="font-weight: bold;">Date</label><br />
          <input type="datetime-local" name="event_date" id="event_date" required
            style="width: 100%;border-radius: 8px; border: none; color: white; background-color: #414167;" />
        </div>
        

        

        <!-- Post Type -->
        <div style="flex: 1; min-width: 250px;">
          <label for="post_type" style="font-weight: bold;">Post Type</label><br />
          <select name="post_type" id="post_type"
            style="width: 100%; padding: 10px; border-radius: 8px; border: none; background-color: #414167; color: #fff;">
            <option value="Normal Post">Just a Post (General Update)</option>
            <option value="Announcement">Announcement</option>
            <option value="Memorandum">Memorandum</option>
            <option value="Event">Event</option>
          </select>
        </div>

        <!-- Post Category -->
        <div style="flex: 1; min-width: 250px;">
          <label for="post_category" style="font-weight: bold;">Where to Post?</label><br />
          <select name="post_category" id="post_category"
            style="width: 100%; padding: 10px; border-radius: 8px; border: none; background-color: #414167; color: #fff;">
            <option value="Announcements & Memorandums">📌 Announcements & Memorandums</option>
            <option value="Environmental Services">🌱 Environmental Services</option>
            <option value="Assistance Programs">🤝 Assistance Programs</option>
            <option value="Community Services">🏘️ Community Services</option>
          </select>
        </div>
      </div>

      <!-- Subject -->
      <div style="margin-bottom: 1rem;">
        <label for="title" style="font-weight: bold;">Subject</label>
        <input type="text" name="title" id="title" required
          style="width: 100%; padding: 10px; border-radius: 8px; border: none; color: white; background-color: #414167;" />
      </div>


       <!-- Subject -->
      <div style="margin-bottom: 1rem;">
        <label for="location" style="font-weight: bold;">Location</label>
        <input type="text" name="location" id="location" required
          style="width: 100%; padding: 10px; border-radius: 8px; border: none; color: white; background-color: #414167;" />
      </div>

      <!-- 📄 Content -->
      <div style="margin-bottom: 1rem;">
        <label for="postContent" style="font-weight: bold; display: block; margin-bottom: 0.5rem;">Content</label>

        <!-- Toolbar -->
        <div style="margin-bottom: 10px; background-color: #32325d; padding: 8px; border-radius: 6px; display: flex; gap: 10px;">
          <button type="button" onclick="execCmd('bold')" title="Bold"
            style="padding: 5px 10px; border-radius: 5px; border: none; background-color: #6c5ce7; color: white;">B</button>
          <button type="button" onclick="execCmd('italic')" title="Italic"
            style="padding: 5px 10px; border-radius: 5px; border: none; background-color: #6c5ce7; color: white;"><i>I</i></button>
          <button type="button" onclick="execCmd('insertUnorderedList')" title="Bullet List"
            style="padding: 5px 10px; border-radius: 5px; border: none; background-color: #6c5ce7; color: white;">• List</button>
        </div>

        <!-- Rich Text Editor -->
        <div id="postContent" contenteditable="true"
          style="width: 100%; min-height: 348px; padding: 15px; border-radius: 10px; border: none; color: white; background-color: #414167; resize: vertical; overflow-y: auto;">
        </div>

        <!-- Hidden input to carry contenteditable content -->
        <input type="hidden" name="content" id="postContentHidden">
      </div>

      <!-- 📎 Attachment -->
      <div style="margin-bottom: 1rem;">
        <label for="attachment" style="font-weight: bold;">Attach File (optional)</label><br />
        <input type="file" name="attachment[]" id="attachment"
          accept=".jpg,.jpeg,.png,.gif,.pdf"
          style="width: 100%; padding: 10px; border-radius: 8px; border: none; background-color: #414167; color: #fff;" />
        <small style="color: #ccc;">Accepted formats: JPG, PNG, GIF, PDF</small>
      </div>

      <!-- 📨 Submit Button -->
      <button type="submit"
        onclick="document.getElementById('postContentHidden').value = document.getElementById('postContent').innerHTML;"
        style="width:100%;  background: #00b894; color: white; padding: 10px 20px; border: none; border-radius: 8px; font-weight: bold;"
        class="btn">
        📝 Submit Post
      </button>
    </form>
  </div>


<script>
  function execCmd(command) {
    document.execCommand(command, false, null);
  }
</script>


  <!-- 📊 Right Side Panel (Status + Table) -->
  <div style="flex: 1.2; min-width: 450px;">

 <!-- 📊 Status Summary Panel -->
<div style="
  padding: 25px 5px;
  border-radius: 20px;
  margin-bottom: -5px;
  color: #f1f1f1;
  font-family: 'Segoe UI', sans-serif;
  overflow-x: auto;
">
  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
    <h3 style="margin: 0; font-size: 1.6rem;">📊 Posting Summary</h3>
    <div style="flex-grow: 1; height: 1.5px; background-color: skyblue; margin-left: 15px;"></div>
  </div>

  <div style="display: flex; flex-wrap: nowrap; gap: 20px; justify-content: space-between; min-width: 500px;">

    <!-- Announcement -->
    <div style="flex: 1; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
      <div id="totalAnnouncement" style="background-color: #00b4d8; display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem;"> <?=$total["Announcement"]?>
      </div>
      <h6 style="margin: 0; font-size: 0.92rem; color: #a8c4ff;"><br>Announcements</h6>
    </div>

    <!-- Memorandum -->
    <div style="flex: 1; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
      <div id="totalMemos" style="background-color: #00b4d8; display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem;"><?=$total["Memorandum"]?>
      </div>
      <h6 style="margin: 0; font-size: 0.92rem; color: #a8c4ff;"><br>Memos</h6>
    </div>

    <!-- Event -->
    <div style="flex: 1; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
      <div id="totalEvents" style="background-color: #00b4d8; display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem;"><?=$total["Event"]?>
      </div>
      <h6 style="margin: 0; font-size: 0.92rem; color: #a8c4ff;"><br>Events</h6>
    </div>

    <!-- Normal Post -->
    <div style="flex: 1; background-color: #202040; border-radius: 1rem; padding: 1.25rem; text-align: center; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 8px 15px rgba(0, 0, 0, 0.4)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(0, 0, 0, 0.3)'">
      <div id="totalGeneral" style="background-color: #00b4d8; display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: bold; font-size: 1.1rem; margin-bottom: 0.5rem;"><?=$total["Normal Post"]?>
      </div>
      <h6 style="margin: 0; font-size: 0.92rem; color: #a8c4ff;"><br>General Posts</h6>
    </div>

  </div>

</div>


<div style="background: #2a2a4a; padding: 15px; border-radius: 16px; color: #f1f1f1; font-family: 'Segoe UI', sans-serif;">
  <h5 style="margin-bottom: 1rem;">📄 Posts</h5>

  <!-- Search & Filter -->
  <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px;">
    <input id="searchInput" type="text" placeholder="Search title..." style="flex: 1; padding: 8px; border-radius: 6px; border: none;">
    <select id="typeFilter" style="padding: 8px; border-radius: 6px; border: none;">
      <option value="">All Types</option>
      <option value="Normal Post">Just a Post (General Update)</option>
      <option value="Announcement">Announcement</option>
      <option value="Memorandum">Memorandum</option>
      <option value="Event">Event</option>
    </select>
    <button onclick="applyFilters()" style="padding: 8px 16px; background: #00b4d8; color: white; border: none; border-radius: 6px;">Search</button>
  </div>

  <!-- Table -->
<!-- Table -->
<div style="overflow-x: auto; height: 825px; min-height: 400px; overflow-y: auto; border: 1px solid #414167; border-radius: 8px;">

    <table style="width: 100%; border-collapse: collapse; color: #f1f1f1; table-layout: fixed;">
      <thead style="background: #414167;">
        <tr>
          <th style="padding: 10px; width: 240px; cursor: pointer;" onclick="sortTable('subject')">
            <span style="display: inline-flex; align-items: center; gap: 6px;">Subject <span id="sort-subject">↕</span></span>
          </th>
          <th style="padding: 10px; width: 120px; cursor: pointer;" onclick="sortTable('postedInAbbr')">
            <span style="display: inline-flex; align-items: center; gap: 6px;">Posted In <span id="sort-postedInAbbr">↕</span></span>
          </th>
          <th style="padding: 10px; width: 110px; cursor: pointer;" onclick="sortTable('date')">
            <span style="display: inline-flex; align-items: center; gap: 6px;">Date <span id="sort-date">↕</span></span>
          </th>
          <th style="padding: 10px; width: 80px;">Action</th>
        </tr>
      </thead>
      <tbody id="postsBody"></tbody>
    </table>
    <p id="noResultsMessage" style="margin-top: 15px; text-align: center; color: #f88; display: none;">⚠️ No data found.</p>
  </div>

  <!-- Pagination -->
  <div id="pagination" style="margin-top: 15px; text-align: center;"></div>


</div>

<script>
let posts = [];
let filteredPosts = [];
let currentPage = 1;
const rowsPerPage = 15;
let selectedPost = null;
let currentSort = { field: '', direction: '' };
let historyVisible = false;

document.getElementById("searchInput").addEventListener("input", applyFilters);
document.getElementById("typeFilter").addEventListener("change", applyFilters);

fetch("getPost")
  .then(res => res.json())
  .then(data => {
    posts = data;
    filteredPosts = [...posts];
    applyFilters();
  })
  .catch(err => console.error("Failed to load posts:", err));

function applyFilters() {
  const searchText = document.getElementById("searchInput").value.toLowerCase();
  const type = document.getElementById("typeFilter").value;

  filteredPosts = posts.filter(p =>
    (!type || p.type === type) &&
    p.subject.toLowerCase().includes(searchText)
  );

  currentPage = 1;
  renderTable();
}

function renderTable() {
  const tbody = document.getElementById("postsBody");
  const noResults = document.getElementById("noResultsMessage");
  tbody.innerHTML = "";

  const start = (currentPage - 1) * rowsPerPage;
  const pagePosts = filteredPosts.slice(start, start + rowsPerPage);

  noResults.style.display = filteredPosts.length === 0 ? "block" : "none";

  pagePosts.forEach((post, index) => {
    tbody.innerHTML += `
      <tr style="background: #32325d;">
        <td style="padding:10px;">${post.subject}</td>
        <td style="padding:10px;">${post.postedInFull}</td>
        <td style="padding:10px;">${post.date}</td>
        <td style="padding:10px;">
         <button class="btn   btn-primary btn-sm openmodaldetails-modal" data-type="edit" data-id=${post.id}><i class="fa fa-edit " ></i>View</button>
        </td>
      </tr>
    `;
  });

  renderPagination();
}

function renderPagination() {
  const pagination = document.getElementById("pagination");
  pagination.innerHTML = "";
  const totalPages = Math.ceil(filteredPosts.length / rowsPerPage);

  for (let i = 1; i <= totalPages; i++) {
    const btn = document.createElement("button");
    btn.textContent = i;
    btn.style = `margin: 0 5px; padding: 6px 12px; background: ${i === currentPage ? '#00b4d8' : '#414167'}; color: white; border: none; border-radius: 6px; cursor: pointer;`;
    btn.onclick = () => {
      currentPage = i;
      renderTable();
    };
    pagination.appendChild(btn);
  }
}

function sortTable(field) {
  const isAscending = currentSort.field === field && currentSort.direction === 'asc';
  currentSort = { field, direction: isAscending ? 'desc' : 'asc' };

  filteredPosts.sort((a, b) => {
    const valA = a[field]?.toLowerCase?.() ?? a[field];
    const valB = b[field]?.toLowerCase?.() ?? b[field];
    return (valA < valB ? -1 : valA > valB ? 1 : 0) * (currentSort.direction === 'asc' ? 1 : -1);
  });

  ['subject', 'postedInAbbr', 'date'].forEach(id => {
    const icon = document.getElementById(`sort-${id}`);
    if (icon) icon.textContent = '↕';
  });

  const currentIcon = document.getElementById(`sort-${field}`);
  if (currentIcon) currentIcon.textContent = currentSort.direction === 'asc' ? '↑' : '↓';

  renderTable();
}

function viewDetails(index) {
  selectedPost = filteredPosts[index];

  document.getElementById("editSubject").value = selectedPost.subject;
  document.getElementById("editContent").value = selectedPost.content || "";

  document.getElementById("viewType").textContent = selectedPost.type;
  document.getElementById("viewPostedIn").textContent = selectedPost.postedInFull;
  document.getElementById("viewDate").textContent = selectedPost.date;
  document.getElementById("viewPostedBy").textContent = selectedPost.postedBy;
  document.getElementById("viewAttachment").innerHTML = selectedPost.attachment
    ? `<a href="${selectedPost.attachment}" target="_blank" style="color: #0984e3;">📎 View Attachment</a>`
    : `<em>No attachment</em>`;

  const historyCount = parseInt(selectedPost.history || 0);
  const historySpan = document.getElementById("viewHistory");

  if (historyCount > 0) {
    historySpan.innerHTML = `
      <a href="#" onclick="toggleHistory(${selectedPost.id}); return false;" style="color: #0984e3; text-decoration: underline; cursor: pointer;">
        ${historyCount} ${historyCount === 1 ? 'edit' : 'edits'} (view)
      </a>`;
  } else {
    historySpan.textContent = 'No edits';
  }

  document.getElementById("historyContainer").style.display = "none";
  document.getElementById("modal").style.display = "flex";
}

function toggleHistory(postId) {
  const container = document.getElementById("historyContainer");
  const list = document.getElementById("historyList");

  if (historyVisible) {
    container.style.display = "none";
    historyVisible = false;
    return;
  }

  container.style.display = "block";
  historyVisible = true;
  list.innerHTML = "<li><em>Loading...</em></li>";

  fetch(`dashboard-admin-posting-get_history.php?post_id=${postId}`)
    .then(res => res.json())
    .then(data => {
      list.innerHTML = "";

      if (Array.isArray(data) && data.length > 0) {
        data.forEach(entry => {
          const item = document.createElement("li");
          item.innerHTML = `
            <div><strong>Edited By:</strong> ${entry.edited_by}</div>
            <div><strong>Date:</strong> ${new Date(entry.edited_at).toLocaleString()}</div>
            <div><strong>Title:</strong> "${entry.old_title}" → "${entry.new_title}"</div>
            <div><strong>Content:</strong><br>
              <pre style="white-space: pre-wrap; background:#f6f8fa; padding:6px; border-radius:4px;">${entry.old_content || ''}</pre>
              <span style="display:inline-block; margin:4px 0;">→</span>
              <pre style="white-space: pre-wrap; background:#f6f8fa; padding:6px; border-radius:4px;">${entry.new_content || ''}</pre>
            </div>
            <hr style="margin: 10px 0;">
          `;
          list.appendChild(item);
        });
      } else {
        list.innerHTML = "<li><em>No edit history found.</em></li>";
      }
    })
    .catch(err => {
      console.error("Error loading history:", err);
      list.innerHTML = "<li style='color: red;'>Failed to load history.</li>";
    });
}

function saveEdit() {
  const updatedSubject = document.getElementById("editSubject").value.trim();
  const updatedContent = document.getElementById("editContent").value.trim();

  if (!updatedSubject) {
    alert("Subject cannot be empty.");
    return;
  }

  fetch("dashboard-admin-posting-edit_post.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      id: selectedPost.id,
      title: updatedSubject,
      content: updatedContent,
      edited_by: currentUserId
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      alert("Post updated successfully.");
      fetch("dashboard-admin-posting-get_posts.php")
        .then(res => res.json())
        .then(newData => {
          posts = newData;
          filteredPosts = [...posts];
          applyFilters();
          closeModal();
        })
        .catch(() => {
          alert("Updated, but failed to reload data.");
          closeModal();
        });
    } else {
      alert("Failed to update post.");
    }
  })
  .catch(() => alert("An error occurred while saving."));
}

function confirmDelete() {
  if (!confirm("Are you sure you want to delete this post?")) return;

  fetch("dashboard-admin-posting-delete_post.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id: selectedPost.id })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      posts = posts.filter(p => p.id !== selectedPost.id);
      alert("Post deleted.");
      applyFilters();
      closeModal();
    } else {
      alert("Failed to delete post.");
    }
  })
  .catch(() => alert("An error occurred."));
}

function closeModal() {
  document.getElementById("modal").style.display = "none";
  document.getElementById("historyContainer").style.display = "none";
  document.getElementById("historyList").innerHTML = "";
  historyVisible = false;
  selectedPost = null;
}
</script>
