let header = document.querySelector("header");
let menu = document.querySelector("#menu-icon");
let navbar = document.querySelector(".navbar");

window.addEventListener("scroll", () => {
  header.classList.toggle("shadow", window.scrollY > 0);
});

menu.onclick = () => {
  navbar.classList.toggle("active");
};

window.onscroll = () => {
  navbar.classList.remove("active");
};

// Dark Mode (bx-moon hidden)
let darkmode = document.querySelector("#darkmode");

// Check if dark mode is enabled from localStorage
if (localStorage.getItem("darkmode") === "enabled") {
  document.body.classList.add("active");
  darkmode.classList.add("bx-moon"); // Ensure bx-moon is always present
  // darkmode.style.visibility = 'hidden'; // Hide bx-moon icon
}

darkmode.onclick = () => {

  if (localStorage.getItem("darkmode")) {
     

      if(localStorage.getItem("darkmode") ==="enabled") {
          document.body.classList.remove("active");  // Always enable dark mode
          localStorage.setItem("darkmode", "disabled");  // Save dark mode state
      } else {
        document.body.classList.add("active");  // Always enable dark mode
        localStorage.setItem("darkmode", "enabled");  // Save dark mode state
      }

  } else {
    document.body.classList.add("active");  // Always enable dark mode
    localStorage.setItem("darkmode", "enabled");  // Save dark mode state
  }
  // darkmode.style.visibility = 'hidden'; // Hide bx-moon icon
};

const loginIcon = document.getElementById('login_icon'); // Corrected the ID
const loginPopup = document.getElementById('login-popup');
const closeLoginPopup = document.getElementById('close-login-popup'); // Corrected the ID

loginIcon.addEventListener('click', () => {
  loginPopup.style.display = 'block';
});

closeLoginPopup.addEventListener('click', () => {
  loginPopup.style.display = 'none';
});
