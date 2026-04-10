let navbar = document.querySelector('.header .flex .navbar');
let overlay = document.querySelector('.navbar-overlay');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   overlay.classList.toggle('active');
   profile.classList.remove('active');
}

// Close sidebar when overlay is clicked
overlay.onclick = () =>{
   navbar.classList.remove('active');
   overlay.classList.remove('active');
}

let profile = document.querySelector('.header .flex .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('active');
   navbar.classList.remove('active');
   overlay.classList.remove('active');
}

window.onscroll = () =>{
   profile.classList.remove('active');
   navbar.classList.remove('active');
   overlay.classList.remove('active');
}

// ADMIN SIDEBAR TOGGLE
const adminToggleBtn = document.getElementById('toggle-sidebar');
const closeBtn = document.getElementById('close-sidebar');
const adminSidebar = document.querySelector('.admin-sidebar');
const sidebarOverlay = document.getElementById('sidebar-overlay');

if(adminToggleBtn) {
   adminToggleBtn.addEventListener('click', function() {
      adminSidebar.classList.add('active');
      sidebarOverlay.classList.add('active');
   });
}

if(closeBtn) {
   closeBtn.addEventListener('click', function() {
      adminSidebar.classList.remove('active');
      sidebarOverlay.classList.remove('active');
   });
}

if(sidebarOverlay) {
   sidebarOverlay.addEventListener('click', function() {
      adminSidebar.classList.remove('active');
      sidebarOverlay.classList.remove('active');
   });
}