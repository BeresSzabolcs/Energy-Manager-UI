<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reszponzív Oldalpanel Minta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
        /* A kérésed szerinti sötét/minimalista stílus */
        :root {
            --sidebar-width: 250px; /* Menü szélessége asztali nézetben */
            --bg-color: #1a1a2e; /* Mély sötétkék háttér */
            --text-color: #ffffff; /* Fehér szöveg */
            --highlight-color: #00bcd4; /* Kiemelő szín (pl. hover) */
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        /* 1. Hamburger ikon stílusa (Nyitó gomb) */
        .open-btn {
            position: fixed; /* A tartalomtól független, fix pozíció */
            top: 15px;
            left: 15px;
            font-size: 30px;
            color: var(--bg-color); /* Sötét szín, hogy látszódjon a világos háttéren */
            cursor: pointer;
            z-index: 100; /* Legyen a többi tartalom felett */
            padding: 5px;
            border-radius: 4px;
        }

        .open-btn:hover {
            color: var(--highlight-color);
        }

        /* 2. Az oldalpanel (Sidebar) stílusa */
        .sidebar {
            height: 100%; /* Teljes magasság */
            width: var(--sidebar-width);
            position: fixed; /* Fix pozíció, a tartalom elé úszik */
            z-index: 101; /* Magasabb z-index, mint a gomb */
            top: 0;
            left: 0;
            background-color: var(--bg-color);
            overflow-x: hidden;
            transition: 0.5s; /* Animáció ideje a beúszáshoz */
            padding-top: 20px;
            transform: translateX(-100%); /* Alapból el van rejtve, balra kitéve */
            box-shadow: 2px 0 5px rgba(0,0,0,0.5);
            color: var(--text-color);
        }

        /* A menü megjelenítése (JavaScript hozzáadja a 'sidebar-open' class-t) */
        .sidebar.sidebar-open {
            transform: translateX(0); /* Beúszik, láthatóvá válik */
        }

        /* 3. Menüpontok stílusa */
        .sidebar a {
            padding: 15px 15px 15px 32px;
            text-decoration: none;
            font-size: 18px;
            color: var(--text-color);
            display: block; /* Teljes szélességű gombok */
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #2e2e4e; /* Sötétebb hover háttér */
            color: var(--highlight-color);
        }

        .sidebar a .fa {
            margin-right: 10px; /* Ikon és szöveg közötti távolság */
        }
        
        /* 4. Bezáró gomb stílusa (a menü tetején) */
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 25px;
            color: var(--text-color);
            cursor: pointer;
            padding: 5px;
        }
        
        .close-btn:hover {
             color: var(--highlight-color);
        }

        /* 5. Login/Logout gomb stílusa (a menü alján) */
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px 0;
            text-align: center;
            border-top: 1px solid #3a3a5a; /* Elválasztó vonal */
        }
        
        .login-btn {
            background-color: var(--highlight-color);
            color: var(--bg-color);
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }
        
        .login-btn:hover {
            background-color: #0097a7; /* Kicsit sötétebb hover szín */
        }
        
        /* 6. Reszponzivitás (Mobil nézet) */
        @media screen and (max-width: 768px) {
            :root {
                --sidebar-width: 80%; /* Mobilon legyen szélesebb a menü */
            }
        }
        
        /* 7. Fő tartalom (csak a vizuális teszthez) */
        .main-content {
            padding: 40px 20px;
        }
    </style>
</head>
<body>

    <div class="open-btn" onclick="openNav()">
        <i class="fa fa-bars" aria-hidden="true"></i>
    </div>
    
    <div id="mySidebar" class="sidebar">
        
        <div class="close-btn" onclick="closeNav()">
             <i class="fa fa-chevron-left" aria-hidden="true"></i> 
        </div>
        
        <a href="#home">
            <i class="fa fa-home" aria-hidden="true"></i> Főoldal
        </a>
        <a href="#all-data">
            <i class="fa fa-thermometer-full" aria-hidden="true"></i> Összes adat
        </a>
        <a href="#selected-data">
            <i class="fa fa-thermometer-half" aria-hidden="true"></i> Szelektált adat
        </a>
        
        <div class="sidebar-footer">
            <button class="login-btn" id="loginLogoutBtn" onclick="toggleLogin()">
                <i class="fa fa-sign-in" aria-hidden="true"></i> Belépés
            </button>
        </div>
        
    </div>

    <div class="main-content">
        <h2>Fő Tartalom</h2>
        <p>Ez a te meglévő oldalad tartalma. Ahogy látod, a menü **elég úszik be** a tartalom elé, nem tolja el azt.</p>
        
        <h3>Beágyazhatóság:</h3>
        <p>A menü és a gomb kódja a **fentebb lévő `div` elemekkel és a `style` / `script` blokkokkal** együtt beilleszthető bármelyik aloldalba, ami tartalmazza a Font Awesome linket (vagy a menü is tartalmazhatja).</p>
        
        <div style="height: 1000px; background-color: #eee; padding: 20px;">
            Helyfoglaló a görgetéshez és reszponzivitás teszteléséhez.
        </div>
    </div>
    
    <script>
        // Oldalpanel megnyitása
        function openNav() {
            document.getElementById("mySidebar").classList.add("sidebar-open");
        }
        
        // Oldalpanel bezárása
        function closeNav() {
            document.getElementById("mySidebar").classList.remove("sidebar-open");
        }

        // Login/Logout állapot kezelése (Minta)
        let isLoggedIn = false; // Kezdeti állapot: Ki van jelentkezve
        
        function toggleLogin() {
            isLoggedIn = !isLoggedIn; // Állapot váltása
            const button = document.getElementById("loginLogoutBtn");
            
            if (isLoggedIn) {
                // Bejelentkezett állapot
                button.innerHTML = '<i class="fa fa-sign-out" aria-hidden="true"></i> Kilépés';
                console.log("Felhasználó bejelentkezett.");
                // Itt helyezd el a bejelentkezés logikát (pl. token mentése)
            } else {
                // Kijelentkezett állapot
                button.innerHTML = '<i class="fa fa-sign-in" aria-hidden="true"></i> Belépés';
                console.log("Felhasználó kijelentkezett.");
                 // Itt helyezd el a kijelentkezés logikát (pl. token törlése)
            }
            
            // Bezárjuk a menüt a művelet után (opcionális, de jó UX)
            closeNav();
        }
        
        // Hívjuk meg a gomb állapotának inicializálását az oldal betöltésekor
        document.addEventListener('DOMContentLoaded', () => {
            // Ez biztosítja, hogy a kezdeti "Belépés" szöveg látszódjon a JS betöltése után is
            if (!isLoggedIn) {
                 document.getElementById("loginLogoutBtn").innerHTML = '<i class="fa fa-sign-in" aria-hidden="true"></i> Belépés';
            }
        });
        
    </script>
</body>
</html>