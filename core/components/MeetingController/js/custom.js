
const module = `${URL_BASED}component/meeting/`;
const component = `component/meeting/`;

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
    status: document.getElementById("filterStatus"),
    search: document.getElementById("searchInput")
  };

  Object.values(filters).forEach(el => el.addEventListener("input", renderUserTable));

  function renderSummaryStats() {
      document.getElementById("totalCancelled").textContent = users.filter(u => u.val_status === "Cancelled").length;
      document.getElementById("totalCompleted").textContent = users.filter(u => u.val_status === "Completed").length;
      document.getElementById("totalUpcoming").textContent = users.filter(u => u.val_status === "Upcoming").length;
      document.getElementById("totalToday").textContent = users.filter(u => u.val_status === "Today").length;
  }

  function renderUserTable() {
    const tbody = document.getElementById("userTableBody");
    tbody.innerHTML = "";
    const f = {
      status: filters.status.value,
      search: filters.search.value.toLowerCase()
    };

    users.filter(u => 
      (!f.status || u.val_status === f.status) &&
      (!f.search || u.purpose.toLowerCase().includes(f.search) || u.name.toLowerCase().includes(f.search))
    ).forEach(u => {
      const tr = document.createElement("tr");
       tr.style.background = "#32325d";
      tr.innerHTML = `
        <td style="padding: 10px;">${u.meeting_datetime}</td>
        <td style="padding: 10px;">${u.meeting_datetime}</td>
        <td style="padding: 10px;">${u.meeting_with}</td>
        <td style="padding: 10px;">${u.purpose}</td>
        <td style="padding: 10px;">${u.location}</td>
        <td style="padding: 10px;">${u.val_status}</td>
        <td style="padding: 10px;">${u.details}</td>
        <td style="padding: 10px;">
        <button class="btn   btn-primary btn-sm openmodaldetails-modal" data-type="edit" data-id=${u.id}><i class="fa fa-edit " ></i></button>
        |
        <button class="btn   btn-danger btn-sm delete" data-id=${u.id}><i class="fa fa-times " ></i></button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }



  renderSummaryStats();
  renderUserTable();