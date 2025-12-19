
const module = `${URL_BASED}component/dashboard/`;
const component = `component/dashboard/`;


$(document).on('click', '.openModal', function() {

    var action = module + 'requestform';
    
    var dataObj  = {
        action : 'requestform',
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


function renderSummaryStats() {
    document.getElementById("totalRequests").textContent = viewlist.length;
    document.getElementById("totalPending").textContent = viewlist.filter(r => r.status === "PENDING").length;
    document.getElementById("totalVerify").textContent = viewlist.filter(r => r.status === "VERIFY").length;
    document.getElementById("totalApproved").textContent = viewlist.filter(r => r.status === "APPROVED").length;


    document.getElementById("totalRequests2").textContent = viewlist2.length;
    document.getElementById("totalPending2").textContent = viewlist2.filter(r => r.status === "PENDING").length;
    document.getElementById("totalVerify2").textContent = viewlist2.filter(r => r.status === "VERIFY").length;
    document.getElementById("totalApproved2").textContent = viewlist2.filter(r => r.status === "APPROVED").length;


    document.getElementById("totalRequests3").textContent = viewlist3.length;
    document.getElementById("totalPending3").textContent = viewlist3.filter(r => r.status === "PENDING").length;
    document.getElementById("totalVerify3").textContent = viewlist3.filter(r => r.status === "VERIFY").length;
    document.getElementById("totalApproved3").textContent = viewlist3.filter(r => r.status === "APPROVED").length;
}
renderSummaryStats();