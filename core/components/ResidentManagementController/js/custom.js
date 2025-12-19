
const module = `${URL_BASED}component/residentManagement/`;
const component = `component/residentManagement/`;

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

        main.modalOpen(data.header, data.html,  data.button, action, 'modal-xl');


    });
  


});

$(document).on('click', '.delete', function() {


    var dataObj  = {
        id : $(this).data('id'),
        status :  $(this).data('status'),
    };

    // Convert the data object into FormData
    var formData = new FormData();
    for (const key in dataObj) {
        if (dataObj.hasOwnProperty(key)) {
            formData.append(key, dataObj[key]);
        }   
    }

    var type = "warning";
    var status = $(this).data('status');
    if($(this).data('status') == "APPROVED") {
        type = "success";
    }
    main.confirmMessage( type, status +  ' RECORD', 'Are you sure you want to '+ status +' this record? ', 'deleteRecord' ,formData )


});



function deleteRecord(formData) {

    var action = module + 'delete';
    

    var request = main.send_ajax(formData, action, 'POST', true);
    request.done(function (data) {

        if(data.status) {
            main.confirmMessage('success', 'Successfully Updated!', 'Are you sure you want to reload this page? ', 'reloadPage' ,'' )

        } else {
            main.alertMessage('danger','Failed to Delete!', '');

        }

    });
  
}




$(document).ready(function() {
  var doctorTable = $('#studentTable').DataTable({
    responsive: true,
      dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
        className: 'btn btn-success btn-sm ',
        title: 'Employee Management'
      }
    ]
  });

$('#studentTable thead th').each(function(index) {
  var title = $(this).text().trim();

  // Skip columns
  if (['action', '#','rate','time in am', 'time out am', 'time in pm', 'time out pm','total'].includes(title.toLowerCase())) return;

  var inputId = 'search_' + title
    .replace(/\s+/g, '_')
    .replace(/[^\w\-]/g, '')
    .toLowerCase();

  // 🧠 Check if column name contains "date"
  if (title.toLowerCase().includes('date')) {
    // 📅 Date range inputs
    $('#searchFilters').append(`
      <div class="col-md-2 mt-2">
        <label class="form-label">${title} From</label>
        <input type="date" class="form-control form-control-sm" id="${inputId}_from">
      </div>
      <div class="col-md-2 mt-2">
        <label class="form-label">${title} To</label>
        <input type="date" class="form-control form-control-sm" id="${inputId}_to">
      </div>
    `);

    // 🎯 Date range filtering logic
    $(document).on('change', `#${inputId}_from, #${inputId}_to`, function() {
      var minDate = $(`#${inputId}_from`).val();
      var maxDate = $(`#${inputId}_to`).val();

      // Custom filter for date range
      $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var dateValue = data[index]; // column data
        if (!dateValue) return true;

        var date = new Date(dateValue);
        var min = minDate ? new Date(minDate) : null;
        var max = maxDate ? new Date(maxDate) : null;

        if ((min && date < min) || (max && date > max)) {
          return false;
        }
        return true;
      });

      doctorTable.draw();
      $.fn.dataTable.ext.search.pop(); // clean filter after applying
    });

  } else {
    // 🔍 Regular text filter
    $('#searchFilters').append(`
      <div class="col-md-2 mt-2">
        <label for="${inputId}" class="form-label">${title}</label>
        <input type="text" class="form-control form-control-sm" id="${inputId}" placeholder="Search ${title}">
      </div>
    `);

    $(document).on('keyup change', '#' + inputId, function() {
      doctorTable.column(index).search(this.value).draw();
    });
  }
});



});
