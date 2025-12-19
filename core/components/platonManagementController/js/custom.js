
const module = `${URL_BASED}component/platonManagement/`;
const component = `component/platonManagement/`;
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

        main.modalOpen(data.header, data.html,  data.button, action, data.size);



        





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

function updateStudentCount() {
    var checkedCount = $('.checkItem:checked').length;
    var maxLimit = 37;
    
    // Update count display if it exists
    if($('.student-count-display').length > 0) {
        $('.student-count-display').text('Selected: ' + checkedCount + '/' + maxLimit);
        
        if(checkedCount >= maxLimit) {
            $('.student-count-display').css('color', '#ff6b6b').text('Selected: ' + checkedCount + '/' + maxLimit + ' (FULL!)');
            // Disable unchecked items
            $('.checkItem:not(:checked)').prop('disabled', true).closest('tr').css('opacity', '0.5');
        } else {
            $('.student-count-display').css('color', '#4ecdc4');
            // Enable all items
            $('.checkItem').prop('disabled', false).closest('tr').css('opacity', '1');
        }
    }
}

$(document).on('change', '#checkAll', function() {
    var maxLimit = 37;
    var currentChecked = $('.checkItem:checked').length;
    var totalItems = $('.checkItem').length;
    var uncheckedItems = totalItems - currentChecked;
    
    if($(this).is(':checked')) {
        // Check if we can check all
        if(currentChecked + uncheckedItems > maxLimit) {
            $(this).prop('checked', false);
            main.alertMessage('warning', 'Platoon Limit', 'Cannot select more than 37 students. Current: ' + currentChecked + ', Attempting to add: ' + uncheckedItems);
            return;
        }
    }
    
    $('.checkItem:not(:disabled)').prop('checked', this.checked);
    
    // Update deleted values
    $('.checkItem:checked').each(function() {
        $(this).closest('tr').find('.deleted').val(0);
    });
    $('.checkItem:not(:checked)').each(function() {
        $(this).closest('tr').find('.deleted').val(1);
    });
    
    updateStudentCount();
});

$(document).on('change', '.checkItem', function () {
    var row = $(this).closest('tr');
    var deleted = row.find('.deleted');
    var maxLimit = 37;
    var currentChecked = $('.checkItem:checked').length;

    if ($(this).is(':checked')) {
        // Check limit before allowing selection
        if(currentChecked >= maxLimit) {
            $(this).prop('checked', false);
            main.alertMessage('warning', 'Platoon Full', 'This platoon has reached the maximum limit of 37 students. Please unselect another student first.');
            return;
        }
        deleted.val(0);
    } else {
        deleted.val(1);
    }
    
    updateStudentCount();
    
    // Update checkAll checkbox state
    var totalCheckboxes = $('.checkItem:not(:disabled)').length;
    var checkedCheckboxes = $('.checkItem:checked').length;
    $('#checkAll').prop('checked', totalCheckboxes > 0 && checkedCheckboxes === totalCheckboxes);
});

// Initialize count on modal open
$(document).on('shown.bs.modal', function() {
    setTimeout(function() {
        updateStudentCount();
    }, 500);
});