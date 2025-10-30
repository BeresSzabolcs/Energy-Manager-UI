<?php
include "safe/db.php";

?>
<!DOCTYPE html>
<html>
<head>
<title>Összes adat</title>
<link rel="icon" type="image/x-icon" href="/images/favicon/favicon.ico">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no">
<!-- our project just needs Font Awesome Solid + Brands -->
<link href="/fontawesome-free-6.2.1-web/css/fontawesome.css" rel="stylesheet">
<link href="/fontawesome-free-6.2.1-web/css/brands.css" rel="stylesheet">
<link href="/fontawesome-free-6.2.1-web/css/solid.css" rel="stylesheet">
<link rel="stylesheet" href="css/reset.css">
<link rel="stylesheet" href="css/general.css?ver=<?php echo(rand(0, 100))?>">
<link rel="stylesheet" href="css/footer.css?ver=<?php echo(rand(0, 100))?>">
<script type="text/javascript" src="js/jquery-3.6.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<!--
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/hammer.js/2.0.8/hammer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-zoom/2.0.1/chartjs-plugin-zoom.min.js"></script>
-->
</head>
<body>
<?php
//include "navbar.html";
?>
<div id="var_picker">
	<div id="var_picker_head">
	<button id="prevDayBtn"><i class="fa-regular fa-square-caret-left"></i></button>
	<input type="date" id="targetDay" name="targetDay">
	<button id="nextDayBtn"><i class="fa-regular fa-square-caret-right"></i></button>
	<button id="varShow"><i class="fa-regular fa-list"></i> <i class="fa-regular fa-square-caret-down"></i></button>
	</div>
	<div id="var_picker_content">
		<table>
			<tr>
				<td>
					<input type="checkbox" id="current_temp" name="current_temp">
					<label for="current_temp">Szobahőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="target_temp" name="target_temp">
					<label for="target_temp">Cél hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heating_is" name="heating_is">
					<label for="heating_is">Automata fűtés</label>
				</td>
				<td>
					<input type="checkbox" id="gas_boiler" name="gas_boiler">
					<label for="gas_boiler">Gázkazán</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="bypass_valve" name="bypass_valve">
					<label for="bypass_valve">Fűtésszabályzó szelep</label>
				</td>
				<td>
					<input type="checkbox" id="AC_heating" name="AC_heating">
					<label for="AC_heating">Elektromos tartályfűtés engedély</label>
				</td>
				<td>
					<input type="checkbox" id="AC_incoming" name="AC_incoming">
					<label for="AC_incoming">Elektromos tartályfűtés bemenet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_pump" name="heater_pump">
					<label for="heater_pump">Fűtés szivattyú</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="target_outgoing_temp" name="target_outgoing_temp">
					<label for="target_outgoing_temp">Cél kimenő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_outgoing_temp" name="heater_outgoing_temp">
					<label for="heater_outgoing_temp">Fűtés kimenő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_tank_temp" name="heater_tank_temp">
					<label for="heater_tank_temp">Fűtés tartály hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="hot_water_tank_temp" name="hot_water_tank_temp">
					<label for="hot_water_tank_temp">HMV tartály hőmérséklet</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="heater_wood_burning_temp" name="heater_wood_burning_temp">
					<label for="heater_wood_burning_temp">Vegyestüzelésű kazán csőhőmérsélket</label>
				</td>
				<td>
					<input type="checkbox" id="heater_incoming_temp" name="heater_incoming_temp">
					<label for="heater_incoming_temp">Fűtés visszatérő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_pressure" name="heater_pressure">
					<label for="heater_pressure">Fűtés nyomás</label>
				</td>
				<td>
					<input type="checkbox" id="outer_temp" name="outer_temp">
					<label for="outer_temp">Kültéri hőmérő</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="max_outgoing_temp" name="max_outgoing_temp">
					<label for="max_outgoing_temp">Max kimenő hőfok</label>
				</td>
				<td>
					<input type="checkbox" id="collector_is" name="collector_is">
					<label for="collector_is">Kollektor státusz</label>
				</td>
				<td>
					<input type="checkbox" id="collector_pump" name="collector_pump">
					<label for="collector_pump">Kollektor szivattyú</label>
				</td>
				<td>
					<input type="checkbox" id="collector_valve" name="collector_valve">
					<label for="collector_valve">Kollektor keverőszelep</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="collector_head_temp" name="collector_head_temp">
					<label for="collector_head_temp">Kollektor fej hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="collector_incoming_temp" name="collector_incoming_temp">
					<label for="collector_incoming_temp">Kollektor bejövő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="collector_outgoing_temp" name="collector_outgoing_temp">
					<label for="collector_outgoing_temp">Kollektor kimenő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="collector_tank_level" name="collector_tank_level">
					<label for="collector_tank_level">Drain-back tartály vízszint</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="collector_pressure_water" name="collector_pressure_water">
					<label for="collector_pressure_water">Kollektor kimenő víznyomás</label>
				</td>
				<td>
					<input type="checkbox" id="collector_starting_faults" name="collector_starting_faults">
					<label for="collector_starting_faults">Hibás indítások száma</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="water_circulation_is" name="water_circulation_is">
					<label for="water_circulation_is">HMV keringetés státusz</label>
				</td>
				<td>
					<input type="checkbox" id="water_pressure" name="water_pressure">
					<label for="water_pressure">HMV nyomás</label>
				</td>
				<td>
					<input type="checkbox" id="hot_water_incoming_temp" name="hot_water_incoming_temp">
					<label for="hot_water_incoming_temp">HMV visszatérő cső hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="hot_water_outgoing_temp" name="hot_water_outgoing_temp">
					<label for="hot_water_outgoing_temp">HMV kimenő cső hőmérséklet</label>
				</td>
			</tr>
		</table>
	</div>
</div>
<div class="chart_contaier">
	<canvas id="heating_chart"></canvas>
</div>
 
<div class="slidecontainer">
	<span id="slider-tooltip">Érték</span>
	<input type="range" min="1" max="1440" value="0" class="slider" id="fromTimeRange">
</div>
<table id="allData">
	<tr>
		<th colspan="4">Fűtés</th>
	</tr>
	<tr id="current_temp" class="float">
		<td class="name">Jelenlegi hőmérséklet</td>
		<td class="value">2</td>
		<td class="dashboard"></td>
		<td class="description">Aktuális hőmérséklet</td>
	</tr>
	<tr id="target_temp" class="adjustable float" data-value-step="0.1" data-min="18" data-max="24">
		<td class="name">Cél hőmérséklet</td>
		<td class="value">2</td>
		<td class="dashboard">
			<i class="fa-solid fa-circle-minus"></i>
			<i class="fa-solid fa-circle-plus"></i>
		</td>
		<td class="description">A kívánt szobahőmérséklet</td>
	</tr>
	<tr id="heating_is" class="adjustable switch">
		<td class="name">Automata fűtési mód</td>
		<td class="value">0</td>
		<td class="dashboard"></td>
		<td class="description">Az automatikus fűtési mód ki- és bekapcsolása. <i class="fa-solid fa-triangle-exclamation"></i> Kikapcsolt állapotban ellenőrizd a gázkazán mód státuszát. Ha gázkazán módban kapcsolod ki az automata fűtést, a gázkazán aktív marad, de ha a gázkazán státusza inaktív, a gázkazán fűtése sem üzemel tovább.</td>
	</tr>
	<tr id="gas_boiler" class="adjustable switch">
		<td class="name">Gázkazán státusz</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Gázkazán mód ki- és bekapcsolása.<br><i class="fa-solid fa-circle-info"></i> Felhasználó általi kapcsolás esetén az automata fűtési mód kikapcsol. (Ha felülbírálod az automata szabályzást, az nem dolgozik ellened, az automatika leáll. A Fűtésrendszer státusz bekapcsolásával tudod visszaállítani az automata üzemmódot.)</td>
	</tr>
	<tr id="bypass_valve" class="adjustable percent"  data-value-step="1" data-min="0" data-max="100">
		<td class="name">Fűtésszabályzó szelep</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A szelep a fűtésrendszer kimenő ágára keveri a vizet 2 forrásból. 0% állásnál a tartály, 100% állásnál a fűtés visszatérő ágát használja. Automata fűtési mód esetén a rendszer szabályozza a szelepállást. <i class="fa-solid fa-triangle-exclamation"></i> Kézi vezérlés esetén automatikusan kikapcsolja az automata fűtési módot. Huzamosabb Gázkazán fűtési mód használata mellett érdemes a szelepet 100%-ra állítani. A rendszer leáramtalanítása esetén a szelep mechanikusan is állítható a tetjén található nyíláson keresztül, egy 3mm-es imbusz csavarhúzóval. 
		A rendszer áram alá helyezése után a szelep öntesztet végez és átmozgatja magát. Miután az önteszt véget ért, beáll a kívánt pozícióba.</td>
	</tr>
	<tr id="AC_heating" class="adjustable switch">
		<td class="name">Elektromos tartályfűtés engedély</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Elektromos fűtőbetét haszanálatának engedélyezése, amennyiben elérhető a tápfeszültség a bemeneten és a tartály nincs túlhevülve.</td>
	</tr>
	<tr id="AC_incoming" class="">
		<td class="name">Elektromos tartályfűtés bemenet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Elektromos tartályfűtés tápfeszültség bemenetének állapota. Aktív jelzés (1) tápfeszültségnél.</td>
	</tr>
	<tr id="heater_pump" class="adjustable switch">
		<td class="name">Fűtés szivattyú</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Keringetőszivattyú állapot. (0 = áll, 1 = üzemel)</td>
	</tr>
	<tr id="target_outgoing_temp" class="">
		<td class="name">Cél kimenő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A rendszer által kalkulált optimális vízhőfok cél értéke a kimeneten. A fűtés kimenő hőmérsékletét ehhez az értékhez állítja a bypass szelep. (±1°C). Ha a cél kimenő hőmérséklet alacsonyabb, mint a tartály hőmérséklete, a rendszer átvált gázkazán üzemről zöld energia üzemre.</td>
	</tr>
	<tr id="heater_outgoing_temp" class="adjustable float" data-value-step="1">
		<td class="name">Fűtés kimenő hőmérsélket</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A valós kimenő hőmérséklet. Ha maximum szelepállásnál nem tudja már tartani a cél kimenő hőmérsékletet a valós, a szivattyú lekapcsol és átvált a rendszer gázkazán üzemre.</td>
	</tr>
	<tr id="heater_tank_temp" class="">
		<td class="name">Fűtés tartály hőmérsélket</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Fűtés tartály hőmérsélket</td>
	</tr>
	<tr id="hot_water_tank_temp" class="">
		<td class="name">HMV tartály hőmérsélket</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Használati melegvíz tartály hőmérséklete</td>
	</tr>
	<tr id="heater_wood_burning_temp" class="">
		<td class="name">Vegyestüzelésű kazán csőhőmérsélket</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A vegyestüzelésű kazán pillanatnyi hőmérséklete.</td>
	</tr>
	<tr id="heater_incoming_temp" class="">
		<td class="name">Fűtés visszatérő hőmérsélket</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Gázkazán üzemnél mérlegeli a rendszer, hogy a visszatérő ág vagy a tartály melegebb. A szelep ilyenkor mindig a melegebb oldalt tartja nyitva.</td>
	</tr>
	<!--
	<tr id="heater_incoming_temp1" class="">
		<td class="name">Fűtés visszatérő hőmérsélket 1. strang</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description"></td>
	</tr>
	<tr id="heater_incoming_temp2" class="">
		<td class="name">Fűtés visszatérő hőmérsélket 2. strang</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description"></td>
	</tr>
	<tr id="heater_incoming_temp3" class="">
		<td class="name">Fűtés visszatérő hőmérsélket 3. strang</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description"></td>
	</tr>
	-->
	<tr id="heater_pressure" class="">
		<td class="name">Fűtés rendszernyomás</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Ha a nyomás magasabb, mint 2.5 bar, vész üzembe kapcsolja a rendszert. A fűtés szivattyúját bekapcsolja és kinyitja a szelepet 100%-ra, hogy mielőbb visszahűljön a rendszer. Ha a nyomás 0.6 bar alatt van, szintén vész üzembe kapcsol és nem engedi elindulni a szivattyút.</td>
	</tr>
	<tr id="outer_temp" class="">
		<td class="name">Kültéri hőmérő</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A cél kimenő hőfok beállításánál a cél hőfokot a kinti hőmérséklet függvényében emeli meg, ha a kinti hőmérséklet fagypont alá kerül.</td>
	</tr>
	<tr id="max_outgoing_temp" class="adjustable float" data-value-step="1" data-min="50" data-max="90">
		<td class="name">Max kimenő hőfok</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A vészüzemet leszámítva ez a maximum határa a fűtés kimenő hőfokának. Vészüzemben nincs felső korlát.</td>
	</tr>
	<tr>
		<th colspan="4">Kollektor</th>
	</tr>
	<tr id="collector_is" class="adjustable switch">
		<td class="name">Kollektor státusz</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">0 = áll, 1 = üzemel</td>
	</tr>
	<tr id="collector_pump" class="adjustable switch">
		<td class="name">Kollektor szivattyú</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">0 = áll, 1 = üzemel <i class="fa-solid fa-triangle-exclamation"></i> Kézi állításnál a kollektor üzem manuálisra vált.</td>
	</tr>
	<tr id="collector_valve" class="adjustable percent" data-value-step="1" data-min="0" data-max="100">
		<td class="name">Kollektor keverőszelep</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">0% = Fűtés tartály, 100% = HMV tartály.</td>
	</tr>
	<tr id="collector_head_temp" class="">
		<td class="name">Kollektor fej hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A napkollektor hőmérséklete. Ha magasabb a hőmérséklete, mint a tartály hőmérséklete + 40°C, vagy 85°C, bekapcsolja a szivattyút.</td>
	</tr>
	<tr id="collector_incoming_temp" class="">
		<td class="name">Kollektor bejövő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Ha a bejövő hőmérséklet magasabb, mint a kimenő hőmérséklet + 5°C és a HMV tartály < 75°C, akkor az áramlást a HMV tartály felé állítja.<br>Ha a bejövő hőmérséklet alacsonyabb, mint a kimenő hőmérséklet + 3°C, az áramlást a hidegebb tartály felé irányítja, hogy növelje a hőkülönbséget.<br>Ha a bejövő hőmérséklet alacsonyabb, mint a kimenő hőmérséklet + 1°C, leállítja a szivattyút.</td>
	</tr>
	<tr id="collector_outgoing_temp" class="">
		<td class="name">Kollektor kimenő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Ha a bejövő hőmérséklet magasabb, mint a kimenő hőmérséklet + 5°C és a HMV tartály < 75°C, akkor az áramlást a HMV tartály felé állítja.<br>Ha a bejövő hőmérséklet alacsonyabb, mint a kimenő hőmérséklet + 3°C, az áramlást a hidegebb tartály felé irányítja, hogy növelje a hőkülönbséget.<br>Ha a bejövő hőmérséklet alacsonyabb, mint a kimenő hőmérséklet + 1°C, leállítja a szivattyút.</td>
	</tr>
	<tr id="collector_tank_level" class="">
		<td class="name">Drain-back tartály vízszint</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A szivattyú nem indul el addig, amíg a vízszint alacsony. Ha futás közben a vízszint az üres jelzésre kerül, a szivattyút leállítja.</td>
	</tr>
	<tr id="collector_pressure_water" class="">
		<td class="name">Kollektor kimenő víznyomás</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A kimenő vízcső nyomása. Innen látszik, hogy a szivattyú valóban dolgozik.</td>
	</tr>
	<tr id="collector_starting_faults" class="">
		<td class="name">Hibás indítások száma</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Ha nem sikerül az indítás, a szivattyú leáll és újrakezdi a folyamatot. Ha 5 alkalommal sem sikerül elindulnia, a kollektor rendszer lekapcsol.</td>
	</tr>
	<tr>
		<th colspan="4">HMV keringetés</th>
	</tr>
	<tr id="hot_water_tank_temp" class="">
		<td class="name">HMV tartály hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Használati melegvíz tartály hőmérséklete</td>
	</tr>
	<tr id="water_pressure" class="">
		<td class="name">HMV tartály nyomás</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Használati melegvíz tartály nyomás</td>
	</tr>
	<tr id="hot_water_outgoing_temp" class="">
		<td class="name">HMV kimenő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A melegvíz keringetés leáll, ha a kimenő és a visszatérő hőmérséklete azonos.</td>
	</tr>
	<tr id="hot_water_incoming_temp" class="">
		<td class="name">HMV visszatérő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A melegvíz keringetés elindul, ha a visszatérő cső hőmérsékletekisebb, mint a HMV keringetés bekapcsolási hőmérséklet.</td>
	</tr>
	<tr id="min_hot_water_temp" class="adjustable float" data-value-step="1" data-min="0" data-max="90">
		<td class="name">HMV keringetés bekapcsolási hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A melegvíz keringetés elindul, ha a visszatérő cső hőmérséklete kisebb, mint a HMV keringetés bekapcsolási hőmérséklet.</td>
	</tr>
</table>
<br><br>
<footer>
Utolsó frissítés: <span id="lastUpdateTime"></span>
</footer>
<!--
<div class="item float" id="current_temp">
	<div class="item-head">Jelenlegi hőmérséklet</div>
	<div class="item-value">22.1</div>
	<div class="item-footer">
		<div class="minus">-</div>
		<div class="plus">+</div>
	</div>
</div>
<div class="item float" id="target_temp">
	<div class="item-head">Cél hőmérséklet</div>
	<div class="item-value">22.1</div>
	<div class="item-footer">
		<div class="minus">-</div>
		<div class="plus">+</div>
	</div>
</div>
-->
  
  
  
  
  
  
  
<script>
document.addEventListener("visibilitychange", () => {
  if (document.visibilityState === "visible") {
    chartRebuild();
	//console.log("re");
  } else {
    //backgroundMusic.pause();
  }
});

current = "";
varTypes = {"current_temp": {
					"type": "float",
					"adj": "",
					"unit": "°C",
					"yAxis": "y",
					"color": "rgba(255, 191, 0, 1)",
					"bgcolor": "rgba(255, 191, 0, 0.3)"
				},
				"target_temp": {
					"type": "float",
					"adj": "pm",
					"unit": "°C",
					"step": 0.1,
					"setConfirm": 0,
					"max": 25,
					"min": 15,
					"module": "heater",
					"yAxis": 'y',
					"color": "rgba(150, 150, 150, 1)",
					"bgcolor": "rgba(150, 150, 150, 0.3)"
				},
				"heating_is": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "heater",
					"yAxis": 'y1',
					"color": "rgba(255, 255, 0, 1)",
					"bgcolor": "rgba(255, 255, 0, 0.3)"
				},
				"collector_is": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "collector",
					"yAxis": 'y1',
					"color": "rgba(0, 255, 128, 1)",
					"bgcolor": "rgba(0, 255, 128, 0.3)"
				},
				"water_circulation_is": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "water",
					"yAxis": 'y1',
					"color": "rgba(0, 0, 255, 1)",
					"bgcolor": "rgba(0, 0, 255, 0.3)"
				},
				"gas_boiler": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "heater",
					"yAxis": 'y1',
					"color": "rgba(255, 128, 0, 0.1)",
					"bgcolor": "rgba(255, 128, 0, 0.3)"
				},
				"heater_pump": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "heater",
					"yAxis": 'y1',
					"color": "rgba(0, 102, 0, 0.1)",
					"bgcolor": "rgba(0, 102, 0, 0.2)"
				},				
				"collector_pump": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "collector",
					"yAxis": 'y1',
					"color": "rgba(0, 255, 64, 0.1)",
					"bgcolor": "rgba(0, 255, 64, 0.3)"
				},
				"water_pump": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "water",
					"yAxis": 'y1',
					"color": "rgba(0, 64, 255, 0.1)",
					"bgcolor": "rgba(0, 64, 255, 0.3)"
				},
				"AC_incoming": {
					"type": "int",
					"adj": "glim",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(153, 204, 255, 0.1)",
					"bgcolor": "rgba(153, 204, 255, 0.4)"
				},
				"AC_heating": {
					"type": "int",
					"adj": "switch",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(255, 204, 255, 0.3)",
					"bgcolor": "rgba(255, 204, 255, 0.5)"
				},
				"bypass_valve": {
					"type": "int",
					"adj": "percent",
					"min": 0,
					"max": 100,
					"step": 1,
					"unit": "%",
					"setConfirm": 1,
					"module": "heater",
					"yAxis": 'y1',
					"color": "rgba(255, 204, 0, 1)",
					"bgcolor": "rgba(255, 204, 0, 0.3)"
				},
				"collector_valve": {
					"type": "int",
					"adj": "percent",
					"min": 0,
					"max": 100,
					"step": 5,
					"unit": "%",
					"setConfirm": 0,
					"module": "collector",
					"yAxis": 'y1',
					"color": "rgba(102, 255, 102, 1)",
					"bgcolor": "rgba(102, 255, 102, 0.3)"
				},
				"outer_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"heater_pressure": {
					"type": "float",
					"unit": " bar",
					"yAxis": 'y',
					"color": "rgba(102, 153, 0, 1)",
					"bgcolor": "rgba(102, 153, 0, 0.3)"
				},
				"heater_outgoing_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 204, 51, 1)",
					"bgcolor": "rgba(51, 204, 51, 0.3)"
				},
				"heater_incoming_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 153, 255, 1)",
					"bgcolor": "rgba(51, 153, 255, 0.3)"
				},
				"heater_incoming_temp1": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"heater_incoming_temp2": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 102, 255, 1)",
					"bgcolor": "rgba(51, 102, 255, 0.3)"
				},
				"heater_incoming_temp3": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 51, 255, 1)",
					"bgcolor": "rgba(51, 51, 255, 0.3)"
				},
				"heater_tank_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 153, 255, 1)",
					"bgcolor": "rgba(51, 153, 255, 0.3)"
				},
				"heater_wood_burning_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(204, 51, 0, 1)",
					"bgcolor": "rgba(204, 51, 0, 0.3)"
				},
				"hot_water_tank_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(0, 102, 255, 1)",
					"bgcolor": "rgba(0, 102, 255, 0.3)"
				},
				"collector_pressure_air": {
					"type": "float",
					"unit": " bar",
					"yAxis": 'y1',
					"color": "rgba(102, 255, 204, 1)",
					"bgcolor": "rgba(102, 255, 204, 0.3)"
				},
				"collector_pressure_water": {
					"type": "float",
					"unit": " bar",
					"yAxis": 'y',
					"color": "rgba(51, 204, 204, 1)",
					"bgcolor": "rgba(51, 204, 204, 0.3)"
				},
				"collector_outgoing_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(204, 0, 153, 1)",
					"bgcolor": "rgba(204, 0, 153, 0.3)"
				},
				"collector_incoming_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(153, 0, 51, 1)",
					"bgcolor": "rgba(153, 0, 51, 0.3)"
				},
				"collector_head_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(0, 102, 0, 1)",
					"bgcolor": "rgba(0, 102, 0, 0.3)"
				},
				"collector_tank_level": {
					"type": "lvl",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"collector_starting_faults": {
					"type": "int",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"water_pressure": {
					"type": "float",
					"unit": " bar",
					"yAxis": 'y',
					"color": "rgba(255, 102, 102, 1)",
					"bgcolor": "rgba(255, 102, 102, 0.3)"
				},
				"hot_water_outgoing_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(255, 102, 102, 1)",
					"bgcolor": "rgba(255, 102, 102, 0.3)"
				},
				"max_hot_water_temp": {
					"type": "int",
					"adj": "pm",
					"unit": "°C",
					"step": 1,
					"min": 50,
					"max": 90,
					"module": "water",
					"yAxis": 'y',
					"color": "rgba(153, 204, 255, 1)",
					"bgcolor": "rgba(153, 204, 255, 0.3)"
				},
				"min_hot_water_temp": {
					"type": "int",
					"adj": "pm",
					"unit": "°C",
					"step": 1,
					"min": 40,
					"max": 90,
					"module": "water",
					"yAxis": 'y',
					"color": "rgba(153, 204, 255, 1)",
					"bgcolor": "rgba(153, 204, 255, 0.3)"
				},
				"hot_water_incoming_temp": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"max_outgoing_temp": {
					"type": "int",
					"adj": "pm",
					"unit": "°C",
					"step": 1,
					"setConfirm": 0,
					"module": "heater",
					"yAxis": 'y',
					"color": "rgba(153, 255, 204, 1)",
					"bgcolor": "rgba(153, 255, 204, 0.3)"
				},
				"target_outgoing_temp": {
					"type": "float",
					"unit": "°C",
					"step": 1,
					"setConfirm": 1,
					"module": "heater",
					"yAxis": 'y',
					"color": "rgba(153, 204, 0, 1)",
					"bgcolor": "rgba(153, 204, 0, 0.3)"
				},
				"system_error": {
					"type": "int"
				},
				"dT": {
					"type": "float",
					"unit": "°C",
					"yAxis": 'y1'
				},
				"heating_mode": {
					"type": "int"
				},
				"datetime": {
					"type": "datetime"
				}
	}



function getDatas(){
	var request = $.ajax({
	  type: "POST",
	  url: "../sub/mysqlSelect.php",
	  datatype: "json",
	  //processData: false,
	  data: { sql: "SELECT * FROM current" }
	})
	request.done(function( msg ) {
		//console.log( "Msg: " + msg );
		current = JSON.parse(msg);
		//console.log("current: ");
		//console.log(current);
		updateData();
	});
	request.fail(function( jqXHR, textStatus ) {
		console.log( "Request failed: " + textStatus );
	});		
}


var lastUpdateIime; // last python update
var pushDelay = 2000; // button push delay 2s
function updateData(){
	Object.keys(current).forEach(function(k){
		//console.log(k + ': ' + current[k]);
		

		switch(current['collector_tank_level']){
			case 0:
				current['collector_tank_level'] = 'Üres';
				break;
			case -1:
				current['collector_tank_level'] = 'n/a';
				break;
			case 1:
				current['collector_tank_level'] = 'Nagyon alacsony vízszint';
				break;
			case 2:
				current['collector_tank_level'] = 'Alacsony vízszint';
				break;
			case 3:
				current['collector_tank_level'] = 'OK';
				break;
			case 4:
				current['collector_tank_level'] = 'Magas vízszint';
				break;
			case 5:
				current['collector_tank_level'] = 'Nagyon magas vízszint';
				break;
		}

		if('unit' in varTypes[k]){
			if(varTypes[k].type == 'float'){
				$("#" + k + " .value").text(current[k].toFixed(1) + varTypes[k].unit);
			}else{
				$("#" + k + " .value").text(current[k] + varTypes[k].unit);
			}
		}else{
			$("#" + k + " .value").text(current[k]);
		}
		
		var adj;
		if(varTypes[k].adj != "undefined"){
			adj = varTypes[k].adj;
		}else{
			adj = "";
		}
		if(varTypes[k].process != "undefined"){
			process = current[k].process;
		}else{
			process = "";
		}
		if(adj == "pm" || adj == "percent"){
			if(current[k].process == 1){
				current[k].process = 0;
			}else{
				$("#" + k + " .dashboard").html('<a onclick="minus(\'' + k + '\')"><i class="fa-solid fa-circle-minus"></i></a> <a onclick="plus(\'' + k + '\')"><i class="fa-solid fa-circle-plus"></i></a>');
			}
		}
		if(adj == "switch"){
			if(current[k] == '1'){
				$("#" + k + " .dashboard").html('<a onclick="turnOff(\'' + k + '\')" ><i class="fa-solid fa-toggle-on"></i></a>');
			}else{
				$("#" + k + " .dashboard").html('<a onclick="turnOn(\'' + k + '\')"><i class="fa-solid fa-toggle-off"></i></a>');
			}
		}
		if(adj == "glim"){
			if(current[k] == '1'){
				$("#" + k + " .dashboard").html('<i class="on"></i>');
			}else{
				$("#" + k + " .dashboard").html('<i class="off"></i>');
			}
		}
		
		
	});
	
	//console.log(current['datetime'] + " : " + lastUpdateIime);
	//var timestamp = now();
	if(lastUpdateIime == current['datetime']){
		$("footer").css('backgroundColor', "rgba(200, 0, 0, 0.8");
	}else{
		$("footer").css('backgroundColor', "rgba(0, 0, 0, 0.8");
	}
	$("#lastUpdateTime").html(current['datetime']);
	lastUpdateIime = current['datetime'];
}

getDatas();
setInterval(getDatas, 20000);



function turnOn(i){
	//console.log(i);
	//console.log(current[i]);
	var confirmed = 0;
	var m = varTypes[i].module;
	var module_is;
	if(m == "heater"){
		module_is = current["heating_is"];
	}else if(m == "collector"){
		module_is = current["collector_is"];
	}else{
		module_is = current["water_circulation_is"];
	}
	//console.log("module_is: " + module_is + "; setConfirm: " + varTypes[i].setConfirm);
	if(varTypes[i].setConfirm == 1 && module_is == 1){
		var text = "Az érték megváltoztatásával kikapcsolod az automata szabályzást, amit utólag majd kézzel kell visszakapcsolnod.\n\nBiztosan folytatod?";
		if(confirm(text) == true){
			confirmed = 1;
		}else{
			confirmed = 0;
		}
	}else{
		confirmed = 1;
	}
	if(confirmed == 1){
		$("#" + i).addClass("changed");
		current[i] = 1;
		setData(i, 1);
	}
}
function turnOff(i){
	console.log(i);
	var confirmed = 0;
	var m = varTypes[i].module;
	var module_is;
	if(m == "heater"){
		module_is = current["heating_is"];
	}else if(m == "collector"){
		module_is = current["collector_is"];
	}else{
		module_is = current["water_circulation_is"];
	}
	//console.log("module_is: " + module_is + "; setConfirm: " + varTypes[i].setConfirm);
	if(varTypes[i].setConfirm == 1 && module_is == 1){
		var text = "Az érték megváltoztatásával kikapcsolod az automata szabályzást, amit utólag majd kézzel kell visszakapcsolnod.\n\nBiztosan folytatod?";
		if(confirm(text) == true){
			confirmed = 1;
		}else{
			confirmed = 0;
		}
	}else{
		confirmed = 1;
	}
	if(confirmed == 1){
		$("#" + i).addClass("changed");
		current[i] = 0;
		setData(i, 0);
	}
}
function plus(i){
	//console.log(current[i]);
	let confirmed = 0;
	let m = varTypes[i].module;
	let module_is;
	let min = varTypes[i].min;
	let max = varTypes[i].max;
	if(m == "heater"){
		module_is = current["heating_is"];
	}else if(m == "collector"){
		module_is = current["collector_is"];
	}else{
		module_is = current["water_circulation_is"];
	}
	//console.log("module_is: " + module_is + "; setConfirm: " + varTypes[i].setConfirm);
	if(varTypes[i].setConfirm == 1 && module_is == 1){
		var text = "Az érték megváltoztatásával kikapcsolod az automata szabályzást, amit utólag majd kézzel kell visszakapcsolnod.\n\nBiztosan folytatod?";
		if(confirm(text) == true){
			confirmed = 1;
		}else{
			confirmed = 0;
		}
	}else{
		confirmed = 1;
	}
	if(confirmed == 1){
		if(varTypes[i].step != 'undefined' || varTypes[i].step != null){
			var p = varTypes[i].step;
		}else{
			var p = 1;
		}
		if(current[i] < max) current[i] = current[i] + p;
		if(current[i] > max) current[i] = max;
		current[i] = Math.round(current[i] * 10) / 10;
		current[i].progress = 1;
		//console.log(current[i]);
		setData(i, current[i]);
		//updateData();
		$("#" + i).addClass("changed");
	}
}


function minus(i){
	//console.log(current[i]);
	var confirmed = 0;
	var m = varTypes[i].module;
	var module_is;
	let min = varTypes[i].min;
	let max = varTypes[i].max;
	if(m == "heater"){
		module_is = current["heating_is"];
	}else if(m == "collector"){
		module_is = current["collector_is"];
	}else{
		module_is = current["water_circulation_is"];
	}
	//console.log("module_is: " + module_is + "; setConfirm: " + varTypes[i].setConfirm);
	if(varTypes[i].setConfirm == 1 && module_is == 1){
		var text = "Az érték megváltoztatásával kikapcsolod az automata szabályzást, amit utólag majd kézzel kell visszakapcsolnod.\n\nBiztosan folytatod?";
		if(confirm(text) == true){
			confirmed = 1;
		}else{
			confirmed = 0;
		}
	}else{
		confirmed = 1;
	}
	if(confirmed == 1){
		if(varTypes[i].step != 'undefined' || varTypes[i].step != null){
			var p = varTypes[i].step;
		}else{
			var p = 1;
		}
		if(current[i] > min) current[i] = current[i] - p;
		if(current[i] < min) current[i] = min;
		current[i] = Math.round(current[i] * 10) / 10;
		//console.log(i);
		setData(i, current[i]);
		//updateData();
		$("#" + i).addClass("changed");
	}
}
function setData(i, v){
	//console.log(i);
	
	//console.log("UPDATE `commands` SET `" + i + "` = " + v + " WHERE 1");
	var request = $.ajax({
		type: "POST",
		url: "../sub/mysqlUpdate.php",
		datatype: "json",
		//processData: false,
		data: { sql: "UPDATE `commands` SET `" + i + "` = " + v + " WHERE 1" }
		})
	request.done(function( msg ) {
		//if(msg != 'ok') console.log(msg);
		//console.log(msg);
	});
	//request.fail(function( jqXHR, textStatus ) {
	request.fail(function( msg ) {
		console.log( "Request failed: " + msg );
	});	
	updateData();
}
/*
var request = $.ajax({
  type: "POST",
  url: "../sub/mysqlSelect.php",
  datatype: "json",
  //processData: false,
  data: { sql: "SELECT * FROM current" }
})
request.done(function( msg ) {
	console.log( "Msg: " + msg );
	current = JSON.parse(msg);
	console.log(current);
});
request.fail(function( jqXHR, textStatus ) {
	console.log( "Request failed: " + textStatus );
});		
*/
function get_Datetime(){
	let currentdate = new Date(); 
	//console.log(currentdate);
	let datetime = currentdate.getFullYear() + "."
				+ (((currentdate.getMonth()+1) < 10)? "0" + (currentdate.getMonth()+1) : (currentdate.getMonth()+1)) + "."
				+ ((currentdate.getDate() < 10) ? ("0" + currentdate.getDate()) : (currentdate.getDate())) + " "
				+ ((currentdate.getHours() < 10) ? ("0" + currentdate.getHours()) : (currentdate.getHours())) + ":"
				+ ((currentdate.getMinutes() < 10) ? ("0" + currentdate.getMinutes()) : (currentdate.getMinutes())) + ":"
				+ ((currentdate.getSeconds() < 10) ? ("0" + currentdate.getSeconds()) : (currentdate.getSeconds()));
	return datetime;
}
function get_Date(){
	let currentdate  = new Date();
	let d = currentdate.getFullYear() + "-"
				+ (((currentdate.getMonth()+1) < 10)? "0" + (currentdate.getMonth()+1) : (currentdate.getMonth()+1)) + "-"
				+ ((currentdate.getDate() < 10) ? ("0" + currentdate.getDate()) : (currentdate.getDate()));
	return d;
}
$("#prevDayBtn").on("click", function(){
	let baseDate = $("#targetDay").val();
	var d = new Date(baseDate);
	d.setDate(d.getDate() - 1);
	let date = d.getFullYear() + "-"
				+ (((d.getMonth()+1) < 10)? "0" + (d.getMonth()+1) : (d.getMonth()+1)) + "-"
				+ ((d.getDate() < 10) ? ("0" + d.getDate()) : (d.getDate()));
	$("#targetDay").val(date);
	chartRebuild();
});
$("#nextDayBtn").on("click", function(){
	let baseDate = $("#targetDay").val();
	let today = new Date();
	today.setDate(today.getDate() - 1);
	var d = new Date(baseDate);
	if(d < today){
		d.setDate(d.getDate() + 1);
		let date = d.getFullYear() + "-"
					+ (((d.getMonth()+1) < 10)? "0" + (d.getMonth()+1) : (d.getMonth()+1)) + "-"
					+ ((d.getDate() < 10) ? ("0" + d.getDate()) : (d.getDate()));
		$("#targetDay").val(date);
		chartRebuild();
	}
});
//(this.getHours() < 10)?"0":""




$( document ).ready(function() {
	$( "input:checkbox" ).each(function( i ) {
		if($(this).is(':checked')){
			//var label = $("label[for='" + $( this ).attr("id") + "']").text();
			var name = $( this ).attr("id");
			//var type = varTypes[name].type;
			//console.log("var name: " + name + " Label: " + label + " Type: " + type);
		}
	});
	$("#targetDay").val(get_Date());
	$("#targetDay").attr('max', get_Date());
	chartRebuild();
});

$("#varShow").click(function(){
	if($("#var_picker_content").css("display") == "none"){
		$("#varShow").html('<i class="fa-regular fa-list"></i> <i class="fa-regular fa-square-caret-up"></i>');
		$("#var_picker_content").slideDown();
	}else{
		$("#varShow").html('<i class="fa-regular fa-list"></i> <i class="fa-regular fa-square-caret-down"></i>');
		$("#var_picker_content").slideUp();
	}
	//$("#var_picker_content").toggle();
});

// chart


const data = {
	labels: [],
	datasets:[]
	
}


$( window ).resize(function() {
	//let vw = $(window).width();
});

var heatingChart = new Chart("heating_chart", {
  type: "line",
  data: data,
  options: {
	//responsive: true,
    legend: {display: true},
	//aspectRatio: 4,
	maintainAspectRatio: false,
	bezierCurve: true,
	interaction: {
      intersect: false,
    },
	scales: {
		x: {
			display: true,
			type: 'time'
		},
		yAxes: [{
			id: 'y',
			display:true,
			position: 'left',
			type:'linear',
			ticks: {
				beginAtZero: true
			}
		},{
			id: 'y1',
			display:true,
			position: 'right',
			type:'linear',
			ticks: {
				beginAtZero: true
			}
		}],
		y: {
			display:true,
			position: 'left',
			type:'linear'
		},
		y1: {
			display:true,
			position:'right',
			type:'linear'
		}
	}
  }
});


function getChartDatas(name, from, to){
	var label = $("label[for='" + name + "']").text();
	var type = varTypes[name].type;
	//console.log("var name: " + name + " Label: " + label + " Type: " + type);
	var request = $.ajax({
	  type: "POST",
	  url: "../sub/mysqlChartDataSelect.php",
	  datatype: "json",
	  //processData: false,
	  data: { sql: "SELECT `" + name + "`, `datetime` FROM `status` WHERE `datetime` BETWEEN '" + from + "' AND '" + to + "'"}
	})
	request.done(function( msg ) {
		//console.log( "Msg: " + msg );
		var request = JSON.parse(msg);
		//console.log(request);
		if(request != "") addChartData(name, label, request);
	});
	request.fail(function( jqXHR, textStatus ) {
		console.log( "Request failed: " + textStatus );
	});		
}

function getRandomInt(max) {
  return Math.floor(Math.random() * max);
}
function random_rgba() {
    return 'rgba(' + getRandomInt(255) + ',' + getRandomInt(255) + ',' + getRandomInt(255) + ',1.0)';
}

function addChartData(name, label, datas){
	//console.log(datas);
	//console.log(label);
	//let color =  Math.floor(Math.random()*16777215).toString(16);
	
	//let color =  random_rgba();
	//let bgColor = color.replace(",1.0", ",0.3");
	
	let color =  varTypes[name].color;
	let bgColor = varTypes[name].bgcolor;
	//console.log(color);
	//console.log(Object.keys(heatingChart.data.datasets).length);
	let yAxis = varTypes[name].yAxis;
	let fill;
	if(yAxis == 'y1'){
		fill = true;
	}else{
		fill = false;
	}
	
	var newDataset = {
		label: label,
		data: [],
		borderColor: color,
		backgroundColor: bgColor,
		fill: fill,
		tension: 0.4,
		pointRadius: 1,
		pointHoverRadius: 5,
		pointBorderWidth: 1,
		pointHoverBackgroundColor: bgColor,
		pointHoverBorderColor: color,
		pointHoverBorderWidth: 1,
		pointHitRadius: 5,
		yAxisID: yAxis,
		width: 2,
		borderWidth: 2,
	};
	//console.log(datas);
	if(Object.keys(heatingChart.data.datasets).length == 0){
		data.labels = [];
		for(let n = 0; n < Object.keys(datas).length; n++){
			var time = datas[n].datetime.split(" ");
			var hhmmss = time[1].split(":");
			data.labels.push(hhmmss[0] + ":" + hhmmss[1]);
			//data.labels.push(datas[n].datetime);
		}
	}
	
	for(let n = 0; n < Object.keys(datas).length; n++){
		newDataset.data.push(datas[n][name]);
	}
	//console.log(data.labels);
	heatingChart.data.datasets.push(newDataset);
	heatingChart.update();
    
}
/*
getChartDatas('heater_tank_temp', '2023-03-14 00:00:00', '2023-03-14 23:59:59');
//getChartDatas('collector_head_temp', '2023-03-11 00:00:00', '2023-03-11 23:59:59');
getChartDatas('collector_incoming_temp', '2023-03-13 00:00:00', '2023-03-13 23:59:59');
*/
$("#targetDay").on("change", function(){
	chartRebuild();
});
function chartRebuild(){
	heatingChart.data.datasets = [];
	heatingChart.data.labels = [];
	let targetDay = $("#targetDay").val();
	//console.log(targetDay);
	//console.log(heatingChart.data.datasets);
	
	$("#var_picker_content input:checkbox").each(function(index){
		if($(this).is(':checked')){
			let name = $(this).attr('id');
			//console.log(targetDay + '00:00:00' + targetDay + '23:59:59');
			getChartDatas(name, targetDay + ' 00:00:00', targetDay + ' 23:59:59');
		}
	});
	//console.log(heatingChart.data.datasets);
}
$("#var_picker_content input:checkbox").on("change", function(i){
	let name = $(this).attr('id');
	if($(this).is(':checked')){
		addDataset(name);
		setChartCookie(name, 1, 365);
	}else{
		removeDataset(name);
		setChartCookie(name, 0, 365);
	}
});
function addDataset(name){
	let targetDay = $("#targetDay").val();
	getChartDatas(name, targetDay + ' 00:00:00', targetDay + ' 23:59:59');
}
function removeDataset(id){
	let name = $("label[for=" + id + "]").text();
	let i;
	//console.log("Name: " + name);
	for(let n = 0; n < Object.keys(heatingChart.data.datasets).length; n++){
		if(heatingChart.data.datasets[n].label == name){
			//console.log(heatingChart.data.datasets[n].label);
			i = n;
		}
	}
	//console.log(heatingChart.data.datasets);
	heatingChart.data.datasets.splice(i, 1);
	//console.log(heatingChart.data.datasets);
	heatingChart.update();
}

var maxTime;
function addRowToChart(){
	let baseDate = $("#targetDay").val();
	let today = new Date();
	//today.setDate(today.getDate() - 1);
	var d = new Date(baseDate);
	if(d.getDate() == today.getDate()){
		var time = current.datetime.split(" ");
		var hhmmss = time[1].split(":");
		heatingChart.data.labels.push(hhmmss[0] + ":" + hhmmss[1]);
		$("#var_picker_content input:checkbox").each(function(index){
			if($(this).is(':checked')){
				let id = $(this).attr('id');
				let name = $("label[for=" + id + "]").text();
				for(let n = 0; n < Object.keys(heatingChart.data.datasets).length; n++){
					if(heatingChart.data.datasets[n].label == name){
						heatingChart.data.datasets[n].data.push(current[id]);

						heatingChart.data.datasets[n].data.push(current[id]);
						//console.log(heatingChart.data.datasets[n].data);
						heatingChart.update();
					}
				}
			}
		});
	}
	
	if($("#targetDay").attr('max') < get_Date()){
		$("#targetDay").attr('max', get_Date());
		$("#targetDay").val(get_Date());
		chartRebuild();
	}
}
setInterval(addRowToChart, 600000);


$("#fromTimeRange").on("input change", function(e){
	let val = $(this).val();
	console.log("Slider: " + val);
	let baseDate = $("#targetDay").val();
	let today = new Date();
	var bd = new Date(baseDate);
	let maxTime = "23:59";
	if(bd.getDate() == today.getDate()){
		
	}else{
		
	}
	
});

var sliderTooltip = document.getElementById('slider-tooltip');
window.onmousemove = function (e) {
    var x = e.clientX,
        y = e.clientY;
    sliderTooltip.style.top = (y - 20) + 'px';
    sliderTooltip.style.left = (x) + 'px';
};




function setChartCookie(cname, cvalue, exdays) {
  const d = new Date();
  d.setTime(d.getTime() + (exdays*24*60*60*1000));
  let expires = "expires="+ d.toUTCString();
  document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
  console.log(cname + "=" + cvalue + ";" + expires + ";path=/");
}
function getCookie(cname) {
  let name = cname + "=";
  let decodedCookie = decodeURIComponent(document.cookie);
  let ca = decodedCookie.split(';');
  for(let i = 0; i <ca.length; i++) {
    let c = ca[i];
    while (c.charAt(0) == ' ') {
      c = c.substring(1);
    }
    if (c.indexOf(name) == 0) {
      return c.substring(name.length, c.length);
    }
  }
  return "";
}
function checkChartCookies() {
	$( "input:checkbox" ).each(function( i ) {
		let id = $(this).attr("id");
		let val = getCookie(id);
		console.log(id + " = " + val);
		if(val == 1 || val == '1') {
			this.setAttribute("checked", "checked");
		}
	});
}
checkChartCookies();

</script>

</body>
</html>
