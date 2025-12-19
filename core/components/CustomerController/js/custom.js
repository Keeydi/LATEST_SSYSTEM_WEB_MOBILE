
const module = `${URL_BASED}component/customer/`;
const component = `component/customer/`;

  function toggleUsername(show) {
    const usernameField = document.getElementById("usernameField");
    if (show) {
      usernameField.style.display = "block";
    } else {
      usernameField.style.display = "none";
      usernameField.value = "";
    }
  }

  function toggleUsername(show) {
    const usernameField = document.getElementById("usernameField");
    if (show) {
      usernameField.style.display = "inline-block";
    } else {
      usernameField.style.display = "none";
      usernameField.value = "";
    }
  }

  function calculateAge() {
    const birthdate = document.getElementById("birthdate").value;
    const ageInput = document.getElementById("age");

    if (!birthdate) {
      ageInput.value = "";
      return;
    }

    const birth = new Date(birthdate);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) {
      age--;
    }

    ageInput.value = age;
  }

  //  const purokDropdown = document.getElementById('purokDropdown');
  //   for (let i = 1; i <= 19; i++) {
  //     const option = document.createElement('option');
  //     option.value = `Purok ${i}`;
  //     option.textContent = `Purok ${i}`;
  //     purokDropdown.appendChild(option);
  //   }



  function showTermsIfChecked() {
    const checkbox = document.getElementById('terms');
    // Always uncheck first to avoid pre-check bypass
    checkbox.checked = false;
    document.getElementById('termsModal').style.display = 'flex';
  }

  function agreeToTerms() {
    document.getElementById('terms').checked = true;
    closeTermsModal();
  }

  function declineTerms() {
    document.getElementById('terms').checked = false;
    closeTermsModal();
  }

  function closeTermsModal() {
    document.getElementById('termsModal').style.display = 'none';
  }



  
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
