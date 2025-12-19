/* 
 * Developer: Marvin Villanea
 * All Rigth Reserved 2023 
 */
const URL_BASED = document.querySelector('.URL_HOST').getAttribute('data-url');

var main = {
    modalOpen: function (title,html,footer, action, size = '') {

        $('.modalOpenCustom').find('.modal-dialog').addClass(size);


        $('.modalOpenCustom').modal('show');
       // Set the form's action attribute
        $('.modalOpenCustom').find('form').attr('action', URL_BASED + action);

        // Set the title
        $('.modalOpenCustom').find('.modal-title').text(title);
    
        // Set the HTML content
        $('.modalOpenCustom').find('.modal-body').html(html);

        $('.modalOpenCustom').find('.modal-footer').html(footer);

    
 

    },
    alertMessage: function (icon, title, text ) {
        swal({
            title: title,
            text: text,
            icon: icon,
        });
    },
    confirmMessage: function (icon,title,text, fn, data) {
        swal({
            title: title,
            text: text,
            icon: icon,
            buttons: true,
            dangerMode: false,
          })
        .then((willDelete) => {
            if (willDelete) {
                if (typeof window[fn] == 'function') {
                    window[fn](data);
                } 
            } 
        });
    },
    send_ajax: function (data, url, type, form = false) {
        if (form) {
            return $.ajax(
                    {
                        type: type,
                        url: url,
                        data: data,
                        dataType: 'json',
                        processData: false,
                        cache: false,
                        contentType: false
                    }
            );
        } else {
            return $.ajax(
                    {
                        type: type,
                        url: url,
                        data: data,
                        dataType: 'json',
                        processData: false
                    }
            );
    }
    },
    form_ajax : function (form_id) {
        var form = $(form_id);

        var data = new FormData($(form_id)[0]);
        var action = form.attr('action');
        var request = this.send_ajax(data, action, 'POST', true);


        request.done(function (data) {
            if (typeof data.error !== "undefined") {
                main.alertMessage('warning', 'System Error!', 'Please Contact The Administrator.');
                return false;
            }
            if (typeof window[data.function] == 'function') {
                window[data.function](data);
            } else {
                main.alertMessage(data.type, data.title, data.text);
            }


        });
        request.fail(function (xhr, ajaxOptions, thrownError) {
            main.alertMessage('warning', 'System Error!', 'Please Contact The Administrator.');
        });

      
    }
};



function reloadPage() {
    window.location.reload(true);
}




$(document).on('click', '.openModalViewDocument', function() {

    var action = `${URL_BASED}component/common-function/viewdoucment`;
    

    if (typeof $(this).data('column') === 'undefined') {
        var column = false;
    } else {
        column = $(this).data('column');
    }
    
    var dataObj  = {
        table :  $(this).data('table'),
        id : $(this).data('id'),
        folder : $(this).data('folder'),
        file : $(this).data('file'),
        column : column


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

        action = '';

        main.modalOpen(data.header, data.html,  data.button, action, data.size);


        $("#file-common-function").fileinput({
            theme: 'fas',
            showUpload: false,
            showBrowse: false,
            dropZoneEnabled: false,
            initialPreview: data.images,
            initialPreviewAsData: true,
           
            fileActionSettings: {
                showRemove: true,
                showUpload: false,
                showZoom: true
            },
            previewFileIconSettings: {
                'doc': '<i class="fas fa-file-word text-primary"></i>',
                'docx': '<i class="fas fa-file-word text-primary"></i>',
                'xls': '<i class="fas fa-file-excel text-success"></i>',
                'xlsx': '<i class="fas fa-file-excel text-success"></i>',
                'pdf': '<i class="fas fa-file-pdf text-danger"></i>'
            },
            allowedPreviewTypes: ['image', 'pdf', 'text', 'html', 'video', 'audio']

        });

        $('.file-caption').hide();
        $('.kv-file-remove').hide();
        $('.fileinput-remove').hide();

    });
  


  


});












$(document).on('click', '.openProfileModal', function() {

    var action = `${URL_BASED}component/common-function/viewuserprofile`;
    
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

    var request = main.send_ajax(formData, action, 'POST', true);
    request.done(function (data) {

        action = '';

        main.modalOpen(data.header, data.html,  data.button, action, data.size);


    });
  

});




$(document).on('click', '.updateTransactionToApproval', function() {

    var action = `${URL_BASED}component/common-function/updateTransactionToApproval`;
    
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

    var request = main.send_ajax(formData, action, 'POST', true);
    request.done(function (data) {

        main.modalOpen(data.header, data.html,  data.button, data.action, data.size);

    });
  

});






$(document).on('click', '.viewMyORNO', function() {

    var action = `${URL_BASED}component/common-function/viewMyORNO`;
    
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

    var request = main.send_ajax(formData, action, 'POST', true);
    request.done(function (data) {

        main.modalOpen(data.header, data.html,  data.button, data.action, data.size);

    });
  

});
function printDiv(divId) {
    // const printContent = document.getElementById(divId).innerHTML;
    // const originalContent = document.body.innerHTML;

    // document.body.innerHTML = printContent;
    // window.print();
    // document.body.innerHTML = originalContent;
    // location.reload(); // optional: to reload scripts/styles


    const content = document.getElementById(divId).innerHTML;

    const myWindow = window.open('', '', 'width=800,height=600');
    myWindow.document.write(`
        <html>
        <head>
            <title>Print Document</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    background: #fff;
                    color: #000;
                }
                .row {
                    display: flex;
                    gap: 10px;
                    margin-bottom: 12px;
                }
                .col {
                    flex: 1;
                }
                div {
                    margin-bottom: 5px;
                }
                
                .print-section {
                    background: #f9f9f9; color: white; padding: 25px; border-radius: 10px;
                }
            </style>
        </head>
        <body>
           ${content}
            <script>
            window.print();
        
        <\/script>
        </body>
        </html>
    `);
    
    myWindow.document.close();

}
$('#maintable').DataTable()
// function removeNotificationSystem() {
//     var $element = $(".boxings");

//     // Check if the element exists
//     if ($element.length > 0) {
//         // Set a timeout to remove it after 3 seconds
//         setTimeout(function () {
//             $element.remove();
//         }, 3000); // 3000ms = 3 seconds
//     }
// }


// removeNotificationSystem();
