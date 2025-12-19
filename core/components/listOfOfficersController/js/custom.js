
const module = `${URL_BASED}component/listOfOfficers/`;
const component = `component/listOfOfficers/`;

$(document).on('click', '.openmodaldetails-modal', function() {

    var action = module + 'source';
    
    var dataObj  = {
        action : $(this).data('type'),
        id : $(this).data('id')
    };

    // Convert the data object into FormData
    var formData = new FormData();
    for (const key in dataObj) {
        if (dataObj.hasOwnProperty(key)) {
            formData.append(key, dataObj[key]);
        }   
    }

    var request = main.send_ajax(formData, action, 'POST', true);
    request.done(function (data) {

        action = component +  data.action;

        main.modalOpen(data.header, data.html,  data.button, action);


    });
  


});

$(document).on('click', '.delete', function() {


    var dataObj  = {
        id : $(this).data('id')
    };

    // Convert the data object into FormData
    var formData = new FormData();
    for (const key in dataObj) {
        if (dataObj.hasOwnProperty(key)) {
            formData.append(key, dataObj[key]);
        }   
    }

    main.confirmMessage('warning', 'DELETE RECORD', 'Are you sure you want to delete this record? ', 'deleteRecord' ,formData )


});



function deleteRecord(formData) {

    var action = module + 'delete';
    

    var request = main.send_ajax(formData, action, 'POST', true);
    request.done(function (data) {

        if(data.status) {
            main.confirmMessage('success', 'Successfully Deleted!', 'Are you sure you want to reload this page? ', 'reloadPage' ,'' )

        } else {
            main.alertMessage('danger','Failed to Delete!', '');

        }

    });
  
}






  let selectedId = null;

  const filters = {
    role: document.getElementById("filterRole"),
    status: document.getElementById("filterStatus"),
    search: document.getElementById("searchInput")
  };

  Object.values(filters).forEach(el => el.addEventListener("input", renderUserTable));

  function renderSummaryStats() {
    document.getElementById("totalUsers").textContent = users.length;
    document.getElementById("totalAdmins").textContent = users.filter(u => u.role === "Admin").length;
    document.getElementById("totalPresidents").textContent = users.filter(u => u.role === "Officer").length;
  }

  function renderUserTable() {
    const tbody = document.getElementById("userTableBody");
    tbody.innerHTML = "";
    const f = {
      role: filters.role.value,
      status: filters.status.value,
      search: filters.search.value.toLowerCase()
    };

    users.filter(u => 
      (!f.role || u.role === f.role) &&
      (!f.status || u.status === f.status) &&
      (!f.search || u.username.toLowerCase().includes(f.search) || u.name.toLowerCase().includes(f.search))
    ).forEach(u => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td style="padding: 10px;">${u.id}</td>
        <td style="padding: 10px;">${u.username}</td>
        <td style="padding: 10px;">${u.name}</td>
        <td style="padding: 10px;">${u.role}</td>
        <td style="padding: 10px;">${u.dateCreated}</td>
        <td style="padding: 10px;">${u.status}</td>
        <td style="padding: 10px;">
        <button class="btn   btn-primary btn-sm openmodaldetails-modal" data-type="edit" data-id=${u.id}><i class="fa fa-edit " ></i></button>
        |
        <button class="btn   btn-danger btn-sm delete" data-id=${u.id}><i class="fa fa-times " ></i></button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  function openModal(id) {
    selectedId = id;
    const user = users.find(u => u.id === id);
    if (!user) return;
    document.getElementById("modalStatus").value = user.status;
    document.getElementById("modalMessage").value = "";
    document.getElementById("modal").style.display = "flex";
  }

  function closeModal() {
    document.getElementById("modal").style.display = "none";
  }

  function submitUpdate() {
    const status = document.getElementById("modalStatus").value;
    const message = document.getElementById("modalMessage").value.trim();
    const user = users.find(u => u.id === selectedId);

    if (!user) return;

    user.status = status;

    alert(`User status updated to ${status}!\nMessage sent to ${user.name}:\n${message || "(No message)"}`);
    closeModal();
    renderSummaryStats();
    renderUserTable();
  }

  // renderSummaryStats();
  renderUserTable();