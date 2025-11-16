// js/sidebar.js - A korábbi <script> tartalmát másold ide
let isLoggedIn = false; // Kezdeti állapot: Ki van jelentkezve (ez a logikádhoz igazítható)

// Oldalpanel megnyitása
function openNav() {
    document.getElementById("mySidebar").classList.add("sidebar-open");
}

// Oldalpanel bezárása
function closeNav() {
    document.getElementById("mySidebar").classList.remove("sidebar-open");
}

// Login/Logout állapot kezelése (Minta)
function toggleLogin() {
    isLoggedIn = !isLoggedIn;
    const button = document.getElementById("loginLogoutBtn");

    if (isLoggedIn) {
        button.innerHTML = '<i class="fa fa-sign-out" aria-hidden="true"></i> Kilépés';
    } else {
        button.innerHTML = '<i class="fa fa-sign-in" aria-hidden="true"></i> Belépés';
    }
    
    closeNav();
}

// Inicializálás az oldal betöltésekor
document.addEventListener('DOMContentLoaded', () => {
    if (!isLoggedIn) {
         document.getElementById("loginLogoutBtn").innerHTML = '<i class="fa fa-sign-in" aria-hidden="true"></i> Belépés';
    }
});