<?php
// Címkék/nevek átnevezése
$labels = array(
    "heater_tank_temp"           => "Fűtéstartály",
    "hot_water_tank_temp"      => "HMV Tartály",
    "heater_wood_burning_temp" => "Kazán csőhőmérséklet",
    "outer_temp"                 => "Külső hőmérséklet"
);

$sensorsToShow = array();

// Célzottan a sensor1, sensor2... GET paraméterek kiolvasása
foreach ($_GET as $key => $val) {
    if (strpos(strtolower($key), 'sensor') === 0) { // Ha a paraméter neve "sensor"-ral kezdődik
        $cleanVal = strtolower(trim(htmlspecialchars($val)));
        $label = isset($labels[$cleanVal]) ? $labels[$cleanVal] : $cleanVal;
        $sensorsToShow[] = array("key" => $cleanVal, "label" => $label);
    }
}

// Alapértelmezett nézet, ha nem érkezett érvényes paraméter
if (empty($sensorsToShow)) {
    $sensorsToShow = array(
        array("key" => "heater_tank_temp", "label" => "Fűtéstartály"),
        array("key" => "hot_water_tank_temp", "label" => "HMV Tartály")
    );
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
	<!-- Kijelző teljes képernyős módja régi Androidon és iOS-en -->
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
	<meta name="mobile-web-app-capable" content="yes">
	<link rel="icon" type="image/x-icon" href="/images/favicon/favicon.ico">
    <title>Szenzor Dashboard</title>
    <style>
        html {
			margin: 0;
			padding: 0;
			width: 100%;
			height: 100%;
			background-color: #000000;
		}

		body {
			margin: 0;
			padding: 0;
			width: 100%;
			height: 100%;
			min-height: 100%;
			background-color: #000000;
			color: #ffffff;
			font-family: Helvetica, Arial, sans-serif;
			position: relative;
			overflow: hidden; /* Megakadályozza a szétesést és a görgetősávot */
			-webkit-text-size-adjust: none;
		}

		#dashboard-container {
			display: table;
			width: 100%;
			height: 100%;
			min-height: 100vh;
			table-layout: fixed;
			text-align: center;
			box-sizing: border-box;
		}

		.sensor-cell {
			display: table-cell;
			vertical-align: middle;
			padding: 0;
			box-sizing: border-box;
			transition: background-color 0.5s ease;
            position: relative;
		}

		/* Szenzor név - fix sáv felül, flexboxos függőleges középre igazítással */
		.sensor-name {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 130px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-weight: bold;
			color: #FFFFFF;
			color: rgba(255,255,255,0.9);
			text-transform: uppercase;
			text-align: center;
			letter-spacing: 1px;
			padding: 0 15px;
			box-sizing: border-box;
			z-index: 3;
		}

		/* Érték és nyilak konténere – Fix magasságú flex oszlop, hogy a számok mindig ugyanabban a magasságban legyenek */
		.sensor-content {
			margin-top: 100px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
            min-height: 240px;
		}

        /* Felső és alsó nyíl konténerek fix helyfoglalással */
        .arrow-slot-top, .arrow-slot-bottom {
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            line-height: 1;
        }

		.sensor-value-row {
			display: flex;
			align-items: baseline;
			justify-content: center;
		}

		.sensor-value {
			font-weight: bold;
			line-height: 1;
			text-shadow: 2px 4px 6px #000000;
		}

		.unit {
			color: #FFFFFF;
			color: rgba(255,255,255,0.9);
			margin-left: 5px;
		}

		/* 1 ELEM ESETÉN */
		.single-mode .sensor-name {
			font-size: 36px;
		}
		.single-mode .sensor-value {
			font-size: 130px;
		}
		.single-mode .unit {
			font-size: 50px;
		}
        .single-mode .arrow-slot-top, .single-mode .arrow-slot-bottom {
            font-size: 40px;
        }

		/* 2 ELEM ESETÉN */
		.double-mode .sensor-cell {
			width: 50%;
			border-right: 3px solid rgba(0,0,0,1);
		}
		.double-mode .sensor-cell:last-child {
			border-right: none;
		}
		.double-mode .sensor-name {
			font-size: 44px;
		}
		.double-mode .sensor-value {
			font-size: 150px;
		}
		.double-mode .unit {
			font-size: 55px;
		}
        .double-mode .arrow-slot-top, .double-mode .arrow-slot-bottom {
            font-size: 80px;
        }

		/* Reszponzív / Kisebb képernyők biztonsági mentése */
		@media screen and (max-width: 1024px) {
			.single-mode .sensor-name { font-size: 40px !important; }
			.single-mode .sensor-value { font-size: 110px !important; }
			.single-mode .unit { font-size: 55px !important; }

			.double-mode .sensor-name { font-size: 40px !important; }
			.double-mode .sensor-value { font-size: 110px !important; }
			.double-mode .unit { font-size: 55px !important; }
		}

		#staleWarning {
			display: none;
			position: fixed;
			bottom: 0;
			left: 0;
			width: 100%;
			background-color: #FFFF00;
			color: #000000;
			text-align: center;
			font-size: 28px;
			font-weight: bold;
			padding: 8px 0;
			letter-spacing: 2px;
			text-transform: uppercase;
			z-index: 9999;
			border-top: 3px solid #000000;
			box-sizing: border-box;
		}

		#staleWarning[style*="block"],
		#staleWarning[style*="flex"] {
			display: flex !important;
			align-items: center;
			justify-content: center;
		}

		.stale-text {
			padding: 0 20px;
			white-space: nowrap;
			position: relative;
			z-index: 2;
		}

		.stripes {
			flex: 1;
			height: 34px; /* Igazítsd a betűméret/sáv magasságához */
			background: repeating-linear-gradient(
				-45deg,
				#000000,
				#000000 14px,
				#FFFF00 14px,
				#FFFF00 28px
			);
		}
    </style>
</head>
<body>

    <!-- Dinamikus konténer az adatoknak -->
    <div id="dashboard-container" class="single-mode">
        <!-- A JavaScript automatikusan ide generálja a cellá(ka)t -->
    </div>

    <div id="staleWarning">
		<span class="stripes"></span>
		<span class="stale-text">Elavult adat!</span>
		<span class="stripes"></span>
	</div>

    <script type="text/javascript">
				
        var SENSORS_TO_SHOW = <?php echo json_encode($sensorsToShow); ?>;
        var sensorHistory = {}; // Tárolja az utolsó 1 perc értékeit szenzoronként

        function interpolateColor(value) {
            var minVal = 20;
            var maxVal = 80;
            var opacity = 0.6;

            var blue = { r: 255, g: 255, b: 0 }; // Sárga
            var red = { r: 255, g: 0, b: 0 };    // Vörös

            if (value <= minVal) return "rgba(255, 255, 0, 0)";
            if (value >= maxVal) return "rgba(255, 0, 0, 1)";

            var ratio = (value - minVal) / (maxVal - minVal);

            opacity = ratio;
            if (opacity < 0.1) opacity = 0.1;
            if (opacity > 1) opacity = 1;

            var r = Math.round(blue.r + ratio * (red.r - blue.r));
            var g = Math.round(blue.g + ratio * (red.g - blue.g));
            var b = Math.round(blue.b + ratio * (red.b - blue.b));

            return "rgba(" + r + ", " + g + ", " + b + ", " + opacity + ")";
        }

        function formatValueWithTrend(key, currentVal, now) {
            if (typeof currentVal !== 'number' || isNaN(currentVal)) return { top: "", value: "--", bottom: "" };

            if (!sensorHistory[key]) {
                sensorHistory[key] = [];
            }

            var history = sensorHistory[key];
            history.push({ time: now, val: currentVal });

            // 60 másodpercnél régebbi adatok eldobása
            while (history.length > 0 && (now - history[0].time) > 60000) {
                history.shift();
            }

            var baselineVal = history[0].val;
            var diff = currentVal - baselineVal;
            var valStr = Math.round(currentVal).toString();

            var topArrows = "";
            var bottomArrows = "";

            // Változás vizsgálata (0.3 alatt nincs jel)
            if (Math.abs(diff) >= 0.3) {
                if (diff > 0) {
                    // Emelkedés -> Nyilak FENTRE
                    if (diff >= 3) {
                        topArrows = "▲▲▲";
                    } else if (diff >= 2) {
                        topArrows = "▲▲";
                    } else {
                        topArrows = "▲";
                    }
                } else {
                    // Süllyedés -> Nyilak LENTRE
                    var absDiff = Math.abs(diff);
                    if (absDiff >= 3) {
                        bottomArrows = "▼▼▼";
                    } else if (absDiff >= 2) {
                        bottomArrows = "▼▼";
                    } else {
                        bottomArrows = "▼";
                    }
                }
            }

            return {
                top: topArrows,
                value: valStr,
                bottom: bottomArrows
            };
        }

        function renderDashboard(dataRecord, now) {
            var container = document.getElementById("dashboard-container");
            var html = "";
            var count = SENSORS_TO_SHOW.length;

            if (count > 1) {
                container.className = "double-mode";
            } else {
                container.className = "single-mode";
            }

            for (var i = 0; i < count; i++) {
                var sensor = SENSORS_TO_SHOW[i];
                var rawVal = dataRecord[sensor.key];
                var formatted = { top: "", value: "--", bottom: "" };
                var bgColor = "rgba(0,0,0,0)";

                if (typeof rawVal !== "undefined" && rawVal !== null) {
                    var valNum = parseFloat(rawVal);
                    bgColor = interpolateColor(valNum);
                    formatted = formatValueWithTrend(sensor.key, valNum, now);
                }

                html += '<div class="sensor-cell" style="background-color: ' + bgColor + ';">';
                html += '  <div class="sensor-name">' + sensor.label + '</div>';
                html += '  <div class="sensor-content">';
                html += '    <div class="arrow-slot-top">' + formatted.top + '</div>';
                html += '    <div class="sensor-value-row">';
                html += '      <span class="sensor-value">' + formatted.value + '</span>';
                html += '      <span class="unit">°C</span>';
                html += '    </div>';
                html += '    <div class="arrow-slot-bottom">' + formatted.bottom + '</div>';
                html += '  </div>';
                html += '</div>';
            }

            container.innerHTML = html;
        }

        // Változók a frissülés nyomon követésére
        var lastSeenDbDatetime = null;
        var lastChangeTime = Date.now();

        function fetchSensorData() {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "sub/mysqlJsonSelect.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    var warningEl = document.getElementById("staleWarning");

                    if (xhr.status === 200) {
                        try {
                            var data = JSON.parse(xhr.responseText);
                            
                            if (data && data.length > 0) {
                                var latest = data[0];
                                var now = Date.now();
                                
                                renderDashboard(latest, now);

                                // Adatbázis időbélyeg frissülés vizsgálat (10 mp timeout)
                                if (latest.datetime !== lastSeenDbDatetime) {
                                    lastSeenDbDatetime = latest.datetime;
                                    lastChangeTime = now;
                                    warningEl.style.display = "none";
                                } else {
                                    var diffInSeconds = (now - lastChangeTime) / 1000;

                                    if (diffInSeconds > 10) {
                                        warningEl.style.display = "block";
                                    } else {
                                        warningEl.style.display = "none";
                                    }
                                }
                            } else {
                                warningEl.style.display = "block";
                            }
                        } catch (e) {
                            warningEl.style.display = "block";
                        }
                    } else {
                        warningEl.style.display = "block";
                    }
                }
            };

            xhr.send("sql=" + encodeURIComponent("SELECT * FROM `current` ORDER BY datetime DESC LIMIT 1"));
        }

        fetchSensorData();
        setInterval(fetchSensorData, 2000);
    </script>
	<script type="text/javascript">
		function hideAddressBar() {
			if (window.pageYOffset === 0) {
				window.scrollTo(0, 10);
			}
		}

		window.addEventListener("load", function() {
			setTimeout(hideAddressBar, 200);
		}, false);
	</script>
	<script type="text/javascript">
		function simulateUserScroll() {
			if (window.pageYOffset === 0) {
				var touchStart = new Touch({
					identifier: Date.now(),
					target: document.body,
					clientY: 200
				});
				var touchMove = new Touch({
					identifier: Date.now(),
					target: document.body,
					clientY: 50
				});

				document.body.dispatchEvent(new TouchEvent('touchstart', { touches: [touchStart] }));
				document.body.dispatchEvent(new TouchEvent('touchmove', { touches: [touchMove] }));
				document.body.dispatchEvent(new TouchEvent('touchend', { touches: [] }));
			}
		}

		window.addEventListener("load", function() {
			setTimeout(simulateUserScroll, 500);
		}, false);
	</script>
</body>
</html>