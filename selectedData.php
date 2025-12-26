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
<link rel="stylesheet" href="css/sidebar.css?ver=<?php echo(rand(0, 100))?>"">
<script type="text/javascript" src="js/jquery-3.6.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.3.0/chart.min.js"></script>-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-adapter-moment/1.0.1/chartjs-adapter-moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/hammer.js/2.0.8/hammer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-zoom/2.0.1/chartjs-plugin-zoom.min.js"></script>

</head>
<body>
<?php
//include "navbar.html";
include "sub/sidebar.html";
?>



<div id="var_picker">
	<div id="var_picker_head">
		<div id="calendar">
			<button id="prevDayBtn"><i class="fa-regular fa-square-caret-left"></i></button>
			<input type="date" id="targetDay" name="targetDay">
			<button id="nextDayBtn"><i class="fa-regular fa-square-caret-right"></i></button>
		</div>
		<div class="slidecontainer">
			
			<input type="range" min="0" max="24" value="12" class="timeSlide" id="timeRange">
			<label for="timeRange"></label>
		</div>
		<button id="varShow"><i class="fa-regular fa-list"></i> <i class="fa-regular fa-square-caret-down"></i></button>
	</div>
	<div id="var_picker_content">
		<table>
			<tr>
				<td>
					<input type="checkbox" id="current_temp_cbx" name="current_temp">
					<label for="current_temp">Szobahőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="target_temp_cbx" name="target_temp">
					<label for="target_temp">Cél hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heating_is_cbx" name="heating_is">
					<label for="heating_is">Automata fűtés</label>
				</td>
				<td>
					<input type="checkbox" id="gas_boiler_cbx" name="gas_boiler">
					<label for="gas_boiler">Gázkazán</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="bypass_valve_cbx" name="bypass_valve">
					<label for="bypass_valve">Fűtésszabályzó szelep</label>
				</td>
				<td>
					<input type="checkbox" id="AC_incoming_cbx" name="AC_incoming">
					<label for="AC_incoming">Elektromos tartályfűtés bemenet</label>
				</td>
				<td>
					<input type="checkbox" id="AC_heating_cbx" name="AC_heating">
					<label for="AC_heating">Elektromos tartályfűtés engedély</label>
				</td>
				<td>
					<input type="checkbox" id="AC_remote_cbx" name="AC_remote">
					<label for="AC_remote">Elektromos tartályfűtés kimenet</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="heater_pump_cbx" name="heater_pump">
					<label for="heater_pump">Fűtés szivattyú</label>
				</td>
				<td>
					<input type="checkbox" id="target_outgoing_temp_cbx" name="target_outgoing_temp">
					<label for="target_outgoing_temp">Cél kimenő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_outgoing_temp_cbx" name="heater_outgoing_temp">
					<label for="heater_outgoing_temp">Fűtés kimenő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_tank_temp_cbx" name="heater_tank_temp">
					<label for="heater_tank_temp">Fűtés tartály hőmérséklet</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="hot_water_tank_temp_cbx" name="hot_water_tank_temp">
					<label for="hot_water_tank_temp">HMV tartály hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_wood_burning_temp_cbx" name="heater_wood_burning_temp">
					<label for="heater_wood_burning_temp">Vegyestüzelésű kazán csőhőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_incoming_temp_cbx" name="heater_incoming_temp">
					<label for="heater_incoming_temp">Fűtés visszatérő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="heater_pressure_cbx" name="heater_pressure">
					<label for="heater_pressure">Fűtés nyomás</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="outer_temp_cbx" name="outer_temp">
					<label for="outer_temp">Kültéri hőmérő</label>
				</td>
				<td>
					<input type="checkbox" id="max_outgoing_temp_cbx" name="max_outgoing_temp">
					<label for="max_outgoing_temp">Max kimenő hőfok</label>
				</td>
				<td>
					<input type="checkbox" id="collector_is_cbx" name="collector_is">
					<label for="collector_is">Kollektor státusz</label>
				</td>
				<td>
					<input type="checkbox" id="collector_pump_cbx" name="collector_pump">
					<label for="collector_pump">Kollektor szivattyú</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="collector_head_temp_cbx" name="collector_head_temp">
					<label for="collector_head_temp">Kollektor fej hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="collector_incoming_temp_cbx" name="collector_incoming_temp">
					<label for="collector_incoming_temp">Kollektor bejövő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="collector_outgoing_temp_cbx" name="collector_outgoing_temp">
					<label for="collector_outgoing_temp">Kollektor kimenő hőmérséklet</label>
				</td>
				<td>
					<input type="checkbox" id="collector_pressure_water_cbx" name="collector_pressure_water">
					<label for="collector_pressure_water">Kollektor kimenő víznyomás</label>
				</td>
			</tr>
			<tr>
				
				<td>
					<input type="checkbox" id="collector_starting_faults_cbx" name="collector_starting_faults">
					<label for="collector_starting_faults">Hibás indítások száma</label>
				</td>
				<td>
					<input type="checkbox" id="water_pump_cbx" name="water_pump">
					<label for="water_pump">HMV szivattyú</label>
				</td>
				<td>
					<input type="checkbox" id="water_pressure_cbx" name="water_pressure">
					<label for="water_pressure">HMV nyomás</label>
				</td>
				<td>
					<input type="checkbox" id="hot_water_outgoing_temp_cbx" name="hot_water_outgoing_temp">
					<label for="hot_water_outgoing_temp">HMV kimenő cső hőmérséklet</label>
				</td>
				
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="hot_water_incoming_temp_cbx" name="hot_water_incoming_temp">
					<label for="hot_water_incoming_temp">HMV visszatérő cső hőmérséklet</label>
				</td>
				
			</tr>
		</table>
	</div>
</div>
<div class="chart_contaier">
	<canvas id="heating_chart" style="height:65VH;"></canvas>
</div>
<div id="chartTextBox"></div>
<div id="powerConsumptionContainer">
	<div id="powerConsumption"></div>
</div>
<!--<button onClick="location.reload()">reload</button>-->
<table id="selectedData">
<tr>
<!--
	<li id="current_temp">
		<div class="name">Név</div>
		<div class="value">22.6</div>
		<div class="dashboard">zgg</div>
	</li>
-->
</tr>
</table>

<textarea class="chatBox">Itt tudunk beszélgetni is. Nem menti el, csak bele tudsz írni.</textarea>
<!--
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
		<td class="description">Az automatikus fűtési mód ki- és bekapcsolása. <i class="fa-solid fa-triangle-exclamation"></i> <strong>Kikapcsolt állapotban ellenőrizd a gázkazán mód státuszát!</strong> Kikapoláskor a rendszer automatikusan visszaállítja a gázkazán módot. Erre azért van szükség, mert ha az automata fűtési rendszer meghibásodik (pl. egy nem kritikus érzékelő hibája miatt), akkor automatikusan lekapcsolja magát az automata fűtési rendszer. Visszaadja a vezérlést a gázkazánnak, hogy ne maradjon a ház fűtés nélkül. Az eljárás veszélytelen, hiszen a gázkazánnak is van önálló hibakezelése. Ha a kikapcsolás nyomásvesztés miatt történik, azt a gázkazán is felismeri és nem fog elindulni. <strong>Vészüzem esetén</strong> (pl. túlhevült tartály, hiányzó hőmérőadat egy fontos érzékelőtől, stb.) <strong>a rendszer minden eleme aktív marad kikapcsolt állapotban is!</strong> Adathiány esetén a rendszer a legrosszabb forgatókönyvet veszi alapul és az szerint cselekszik. (Pl. ha nem látja a fűtés tartály érzékelőjét, úgy veszi, hogy a tartály 100°C felett van. Ezért a keverőszelepet teljesen kinyitja és bekapcsolja a szivattyút, hogy minden hőt elvezessen a tartályból. Kritikus hiba esetén a gázkazánnak sem adja vissza a vezérlés lehetőségét. Javítás és karbantartás kizárólag leáramtalanított állapotban történjen!</td>
	</tr>
	<tr id="gas_boiler" class="adjustable switch">
		<td class="name">Gázkazán státusz</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Gázkazán mód ki- és bekapcsolása.<br><i class="fa-solid fa-circle-info"></i> Felhasználó általi kapcsolás esetén az automata fűtési mód kikapcsol. (Ha felülbírálod az automata szabályzást, az nem dolgozik ellened, az automatika leáll. Az "Automata fűtési mód" bekapcsolásával tudod visszaállítani az automata üzemmódot.)</td>
	</tr>
	<tr id="bypass_valve" class="adjustable percent"  data-value-step="1" data-min="0" data-max="100">
		<td class="name">Fűtésszabályzó szelep</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A szelep a fűtésrendszer kimenő ágára keveri a vizet 2 forrásból. 0% állásnál a tartály, 100% állásnál a fűtés visszatérő ágát használja. Automata fűtési mód esetén a rendszer szabályozza a szelepállást. <i class="fa-solid fa-triangle-exclamation"></i> Kézi vezérlés esetén automatikusan kikapcsolja az automata fűtési módot. Huzamosabb Gázkazán fűtési mód használata mellett érdemes a szelepet 100%-ra állítani. A rendszer leáramtalanítása esetén a szelep mechanikusan is állítható a tetjén található nyíláson keresztül, egy 3mm-es imbusz csavarhúzóval. 
		A rendszer áram alá helyezése után a szelep öntesztet végez és átmozgatja magát. Miután az önteszt véget ért, beáll a kívánt pozícióba.</td>
	</tr>
	<tr id="AC_incoming" class="">
		<td class="name">Elektromos tartályfűtés bemenet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Elektromos tartályfűtés tápfeszültség bemenetének állapota. Aktív jelzés (1) tápfeszültségnél.</td>
	</tr>
	<tr id="AC_heating" class="adjustable switch">
		<td class="name">Elektromos tartályfűtés engedély</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Elektromos fűtőbetét haszanálatának engedélyezése.</td>
	</tr>
	<tr id="AC_remote" class="">
		<td class="name">Elektromos tartályfűtés</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Elektromos tartályfűtés kimenetének az állapota. Aktív a kimenet (1), amennyiben az AC bemenet is aktív, az elektromos tartályfűtés engedélyezett, a tartály hőmérséklete 80°C alatt van és a vegyestüzelésű kazán csőhőmérséklete alacsonyabb, mint a tartály hőmérséklete. Az elektromos fűtés 78°C-os fűtőtartály hőmérséklet felett már nem kapcsol be és 80°C-os tartály hőmérsékletnél mindenképp kikapcsol.</td>
	</tr>
	<tr id="heater_pump" class="adjustable switch">
		<td class="name">Fűtés szivattyú</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Keringetőszivattyú állapot. (0 = áll, 1 = üzemel)</td>
	</tr>
	<tr id="target_outgoing_temp" class="adjustable float">
		<td class="name">Cél kimenő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A rendszer által kalkulált optimális vízhőfok cél értéke a kimeneten. A fűtés kimenő hőmérsékletét ehhez az értékhez állítja a bypass szelep. (±1°C). Ha a cél kimenő hőmérséklet alacsonyabb, mint a tartály hőmérséklete, a rendszer átvált gázkazán üzemről zöld energia üzemre.</td>
	</tr>
	<tr id="heater_outgoing_temp" class="adjustable float" data-value-step="1">
		<td class="name">Fűtés kimenő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A valós kimenő hőmérséklet. Ha maximum szelepállásnál nem tudja már tartani a cél kimenő hőmérsékletet a valós, a szivattyú lekapcsol és átvált a rendszer gázkazán üzemre.</td>
	</tr>
	<tr id="dT" class="float">
		<td class="name">ΔT</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A hőmérsékletváltozás különbsége. A rendszer negyedóránként ellenőrzi a szobahőmérséklet változását és ez alapján (is) dönt a fűtés kimenő hőmérsékletének változásáról.</td>
	</tr>

	<tr id="heater_tank_temp" class="">
		<td class="name">Fűtés tartály hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Fűtés tartály hőmérséklet</td>
	</tr>

	<tr id="hot_water_tank_temp" class="">
		<td class="name">HMV tartály hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Használati melegvíz tartály hőmérséklete</td>
	</tr>
	<tr id="heater_wood_burning_temp" class="" style="">
		<td class="name">Vegyestüzelésű kazán csőhőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A vegyestüzelésű kazán pillanatnyi hőmérséklete.</td>
	</tr>
	<tr id="heater_incoming_temp" class="">
		<td class="name">Fűtés visszatérő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Gázkazán üzemnél mérlegeli a rendszer, hogy a visszatérő ág vagy a tartály melegebb. A szelep ilyenkor mindig a melegebb oldalt tartja nyitva.</td>
	</tr>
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
	<tr id="max_outgoing_temp" class="adjustable float" data-value-step="1" data-min="40" data-max="90">
		<td class="name">Max kimenő hőfok</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A vészüzemet leszámítva ez a maximum határa a fűtés kimenő hőfokának. Vészüzemben nincs felső korlát.</td>
	</tr>
	
	
	<tr id="AC_heating_element" class="adjustable int">
		<td class="name">Fűtőbetét mérete</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A melegítendő tartály fűtőbetétének mérete.</td>
	</tr>
	
	
	<tr>
		<th colspan="4">Kollektor</th>
	</tr>
	<tr id="collector_is" class="adjustable switch">
		<td class="name">Kollektor státusz</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Automata üzemmód kapcsolója. 0 = Inaktív, 1 = Aktív. Az átkapcsolása nincs közvetlen hatással a szivattyú működésére, azaz nem indítja el és nem állítja le az átlakpcsolás a szivattyút. Bekapcsolt állapotban a rendszer a rendelkezésre álló adatok alapján vezérli a szivattyút és a szelepet. Kikapcsolt állapotban kizárólag kézi állítással működnek a perifériák.</td>
	</tr>
	<tr id="collector_pump" class="adjustable switch">
		<td class="name">Kollektor szivattyú</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">0 = áll, 1 = üzemel <i class="fa-solid fa-triangle-exclamation"></i> Kézi állításnál a kollektor üzem manuálisra vált. (Az automatika felülbírálásával az átadja nekünk az irányítást.)</td>
	</tr>
	<tr id="collector_valve" class="adjustable percent" data-value-step="1" data-min="0" data-max="100">
		<td class="name">Kollektor keverőszelep</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">0% = Fűtés tartály, 100% = HMV tartály. A felhasználó általi szelepmozgatás nincs közvetlen hatással az automata üzemmódra. A rendszer felül tudja bírálni a beállításainkat, amíg az automata üzemmód aktív.</td>
	</tr>
	<tr id="collector_head_temp" class="">
		<td class="name">Kollektor fej hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A napkollektor hőmérséklete. Ha magasabb, mint a melegebb tartály hőmérséklete + 50°C, vagy a fej hőmérséklete > 90°C, elindítja a keringetést.</td>
	</tr>
	<tr id="collector_incoming_temp" class="">
		<td class="name">Kollektor bejövő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Ha a bejövő hőmérséklet > mint a kimenő hőmérséklet + 4°C és a HMV tartály < 75°C, akkor az áramlást a HMV tartály felé állítja a rendszer.<br>Ha a bejövő hőmérséklet < mint a kimenő hőmérséklet + 3°C, az áramlást a hidegebb tartály felé irányítja, hogy növelje a ki- és beáramló víz hőkülönbségét.<br>Ha a bejövő hőmérséklet < mint a kimenő hőmérséklet + 1°C és a szelep már a hidegebb tartályra van állítva, akkor leállítja a szivattyút.</td>
	</tr>
	<tr id="collector_outgoing_temp" class="">
		<td class="name">Kollektor kimenő hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Ha a bejövő hőmérséklet > mint a kimenő hőmérséklet + 4°C és a HMV tartály < 75°C, akkor az áramlást a HMV tartály felé állítja a rendszer.<br>Ha a bejövő hőmérséklet < mint a kimenő hőmérséklet + 3°C, az áramlást a hidegebb tartály felé irányítja, hogy növelje a ki- és beáramló víz hőkülönbségét.<br>Ha a bejövő hőmérséklet < mint a kimenő hőmérséklet + 1°C és a szelep már a hidegebb tartályra van állítva, akkor leállítja a szivattyút.</td>
	</tr>
	<tr id="collector_tank_level" class="">
		<td class="name">Drain-back tartály vízszint</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A vízszint mutatja a rendszer töltöttségi állapotát, ha a szivattyú nem dolgozik legalább egy órája. Ha futás közben a vízszint az üres jelzésre kerül (0) és ott is marad 1 percen át, a szivattyút leállítja.</td>
	</tr>
	<tr id="collector_pressure_water" class="">
		<td class="name">Kollektor kimenő víznyomás</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A kimenő vízcső nyomása. A szivattyú üzemben 0.2-0.8 bar nyomás közötti nyomáson működik. Amennyiben a nyomás üzem közben leesik, a rendszer nem dolgozik üzemszerűen, ezért a szivattyút leállítja. Ennek a következő okai lehetnek: 1: levegős a rendszer, levegő szorult a szivattyúházba. 2: szivattyú meghibásodása. 3: alacsony vízmennyiség.</td>
	</tr>
	<tr id="collector_starting_faults" class="">
		<td class="name">Hibás indítások száma</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Ha nem sikerül az indítás, a szivattyú leáll és újrakezdi a folyamatot. Ha 15 alkalommal sem sikerül elindulnia, a kollektor rendszer lekapcsol.</td>
	</tr>
	<tr>
		<th colspan="4">HMV keringetés</th>
	</tr>
	<tr id="water_circulation_is" class="">
		<td class="name">HMV keringetés státusz</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Használati melegvíz keringetés. 0 = áll, 1 = üzemel. (A keringetés elindul, ha a HMV tartály melegebb, mint a HMV keringetés bekapcsolási hőmérséklete. A keringetés leáll, ha a HMV visszatérő cső hőmérséklete magasabb, mint a HMV kimenő cső hőmérséklete - 2 fok, illetve ha a kimenő cső hőmérséklete magasabb, mint 50 fok.</td>
	</tr>
	<tr id="water_pump" class="adjustable switch">
		<td class="name">HMV szivattyú</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">0 = áll, 1 = üzemel</td>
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
		<td class="description">A visszatérő melegvíz cső hőmérséklete.</td>
	</tr>
	<tr id="min_hot_water_temp" class="adjustable float" data-value-step="1" data-min="35" data-max="50">
		<td class="name">HMV keringetés bekapcsolási hőmérséklet</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">A melegvíz keringetés elindul, ha a visszatérő cső hőmérséklete kisebb, mint a HMV keringetés bekapcsolási hőmérséklet.</td>
	</tr>
	<tr>
		<th colspan="4">Hibakonzol</th>
	</tr>
	<tr id="system_error" class="">
		<td class="name">Hibakód</td>
		<td class="value">0</td>
		<td class="dashboard">
		</td>
		<td class="description">Nincs hibakód</td>
	</tr>
	<tr>
		<th colspan="4">Napi naplóadatok</th>
	</tr>
	<tr id="log" class="log">
		<td colspan="4" class="value">
			<button id="log_btn" name="log_btn" onclick="startLog()">Adatok betöltése</button>
			<div id="log_box"></div>
			<button id="loadMoreLogsBtn" style="display: none; width:100%; margin-top: 0px; padding: 10px 20px; background-color: rgb(29, 80, 175); color: #FFF; font-weight: 400; border: 1px #121212 solid; border-radius: 0px; cursor: pointer;">Régebbi logok betöltése</button>
		</td>
	</tr>
</table>
-->


<footer>
<span id="lastUpdateTime"></span>
</footer>
<div id="alert_message">
	
</div>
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
var alarmSound = new Audio('/sounds/alarm.mp3');
var enableSound = true;

function interpolateColor(value) {
    // Határértékek
    const minVal = 20;
    const maxVal = 80;
	let opacity = 0.8;
    // Kék (#0000FF) és vörös (#FF0000) RGB komponensei
    const blue = { r: 0, g: 0, b: 255 }; // Kék
    const red = { r: 255, g: 0, b: 0 };  // Vörös

    // Ha a bemeneti érték a minimum alatt van, adjuk vissza a kéket
    if (value <= minVal) return "rgba(255, 0, 255, 1)";

    // Ha a bemeneti érték a maximum felett van, adjuk vissza a vöröset
    if (value >= maxVal) return "rgba(255, 0, 0, 1)";

    // Interpoláció kiszámítása
    let ratio = (value - minVal) / (maxVal - minVal);
	
	// Alpha érték kiszámítása
	opacity = ratio;
	if(opacity < 0.8) opacity = 0.8;
	if(opacity > 1) opacity = 1;
	
    // Színkomponensek kiszámítása
    let r = Math.round(blue.r + ratio * (red.r - blue.r));
    let g = Math.round(blue.g + ratio * (red.g - blue.g));
    let b = Math.round(blue.b + ratio * (red.b - blue.b));

    // Visszatér a szín hexadecimális formátumban
    return `rgba(${r}, ${g}, ${b}, ${opacity})`;
}


function alarmSoundSwitch(){
	if(enableSound){
		enableSound = false;
		$(".alarm-sound").html('<i class=\"fa fa-bell\"></i>');
		alarmSound.pause();
		$("#allData").removeClass("alert");
	}else{
		enableSound = true;
		$(".alarm-sound").html('<i class=\"fa fa-bell-slash\"></i>');
		alarmSound.play();
		$("#allData").addClass("alert");
	}			
}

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
					"name": "Jelenlegi hőmérséklet",
					"type": "float",
					"adj": "",
					"unit": "°C",
					"yAxis": "y",
					"color": "rgba(255, 191, 0, 1)",
					"bgcolor": "rgba(255, 191, 0, 0.3)"
				},
				"target_temp": {
					"name": "Célhőmérséklet",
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
					"name": "Automata fűtési mód",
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
					"name": "Kollektor státusz",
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
					"name": "HMV keringetés státusz",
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
					"name": "Gázkazán státusz",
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
					"name": "Fűtés szivattyú",
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "heater",
					"yAxis": 'y1',
					"color": "rgba(0, 152, 0, 0.1)",
					"bgcolor": "rgba(0, 152, 0, 0.15)"
				},				
				"collector_pump": {
					"name": "Kollektor szivattyú",
					"type": "int",
					"adj": "switch",
					"unit": "",
					"setConfirm": 1,
					"module": "collector",
					"yAxis": 'y1',
					"color": "rgba(29, 80, 200, 0.4)",
					"bgcolor": "rgba(29, 80, 200, 0.2)"
				},
				"water_pump": {
					"name": "HMV szivattyú",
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
					"name": "Elektromos tartályfűtés bemenet",
					"type": "int",
					"adj": "greenGlim",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(153, 204, 255, 0.1)",
					"bgcolor": "rgba(153, 204, 255, 0.4)"
				},
				"AC_heating": {
					"name": "Elektromos tartályfűtés",
					"type": "int",
					"adj": "switch",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(255, 165, 0, 0.3)",
					"bgcolor": "rgba(255, 165, 0, 0.5)"
				},
				"AC_heating_element": {
					"name": "Fűtőbetét mérete",
					"type": "int",
					"adj": "pm",
					"unit": " W",
					"step": 100,
					"setConfirm": 0,
					"max": 30000,
					"min": 0
				},
				"AC_remote": {
					"name": "Elektromos tartályfűtés engedély",
					"type": "int",
					"adj": "yellowGlim",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(255, 180, 0, 0.9)",
					"bgcolor": "rgba(255, 180, 0, 0.5)"
				},
				"bypass_valve": {
					"name": "Fűtésszabályzó szelep",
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
					"name": "Kollektor keverőszelep",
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
					"bgcolor": "rgba(5, 71, 193, 0.3)"
				},
				"outer_temp": {
					"name": "Külső hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"heater_pressure": {
					"name": "Fűtés nyomás",
					"type": "float",
					"unit": " bar",
					"yAxis": 'y',
					"color": "rgba(102, 153, 0, 1)",
					"bgcolor": "rgba(102, 153, 0, 0.3)"
				},
				"heater_outgoing_temp": {
					"name": "Fűtés kimenő hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 204, 51, 1)",
					"bgcolor": "rgba(51, 204, 51, 0.3)"
				},
				"heater_incoming_temp": {
					"name": "Fűtés visszatérő hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 153, 255, 1)",
					"bgcolor": "rgba(51, 153, 255, 0.3)"
				},
				"heater_tank_temp": {
					"name": "Fűtéstartály hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(51, 153, 255, 1)",
					"bgcolor": "rgba(51, 153, 255, 0.3)",
					"trcolor": "resp"
					
				},
				"heater_wood_burning_temp": {
					"name": "Vegyestüzelésű kazán csőhőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(204, 51, 0, 1)",
					"bgcolor": "rgba(204, 51, 0, 0.3)",
					"trcolor": "resp"
				},
				"hot_water_tank_temp": {
					"name": "HMV tartály hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(0, 88, 255, 1)",
					"bgcolor": "rgba(0, 88, 255, 0.3)",
					"trcolor": "resp"
				},
				"collector_pressure_air": {
					"name": "Kollektor levegő nyomás",
					"type": "float",
					"unit": " bar",
					"yAxis": 'y1',
					"color": "rgba(102, 255, 204, 1)",
					"bgcolor": "rgba(102, 255, 204, 0.3)"
				},
				"collector_pressure_water": {
					"name": "Kollektor víznyomás",
					"type": "highResolutionFloat",
					"unit": " bar",
					"yAxis": 'y',
					"color": "rgba(51, 204, 204, 1)",
					"bgcolor": "rgba(51, 204, 204, 0.3)"
				},
				"collector_outgoing_temp": {
					"name": "Kollektor kimenő hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(204, 0, 153, 1)",
					"bgcolor": "rgba(204, 0, 153, 0.3)"
				},
				"collector_incoming_temp": {
					"name": "Kollektor bejövő hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(153, 0, 51, 1)",
					"bgcolor": "rgba(153, 0, 51, 0.3)"
				},
				"collector_head_temp": {
					"name": "Kollektorfej hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(0, 102, 0, 1)",
					"bgcolor": "rgba(0, 102, 0, 0.3)",
					"trcolor": "resp"
				},
				"collector_tank_level": {
					"name": "Drain-back tartály vízszint",
					"type": "lvl",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"collector_starting_faults": {
					"name": "Kollektorszivattyú hibás indítások száma",
					"type": "int",
					"unit": "",
					"yAxis": 'y1',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"water_pressure": {
					"name": "HMV nyomás",
					"type": "float",
					"unit": " bar",
					"yAxis": 'y',
					"color": "rgba(255, 102, 102, 1)",
					"bgcolor": "rgba(255, 102, 102, 0.3)"
				},
				"hot_water_outgoing_temp": {
					"name": "HMV kimenő hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(255, 102, 102, 1)",
					"bgcolor": "rgba(255, 102, 102, 0.3)"
				},
				"max_hot_water_temp": {
					"name": "Max HMV kimenő hőmérséklet",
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
					"name": "Min HMV kimenő hőmérséklet",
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
					"name": "HMV visszatérő hőmérséklet",
					"type": "float",
					"unit": "°C",
					"yAxis": 'y',
					"color": "rgba(102, 153, 255, 1)",
					"bgcolor": "rgba(102, 153, 255, 0.3)"
				},
				"max_outgoing_temp": {
					"name": "Fűtés Max kimenő hőmérséklet",
					"type": "int",
					"adj": "pm",
					"unit": "°C",
					"step": 1,
					"min": 40,
					"max": 70,
					"setConfirm": 0,
					"module": "heater",
					"yAxis": 'y',
					"color": "rgba(153, 255, 204, 1)",
					"bgcolor": "rgba(153, 255, 204, 0.3)"
				},
				"target_outgoing_temp": {
					"name": "Cél kimenő hőmérséklet",
					"type": "float",
					"adj": "pm",
					"unit": "°C",
					"step": 1,
					"min": 20,
					"max": 'max_outgoing_temp',
					"setConfirm": 0,
					"module": "heater",
					"yAxis": 'y',
					"color": "rgba(153, 204, 0, 1)",
					"bgcolor": "rgba(153, 204, 0, 0.3)"
				},
				"system_error": {
					"name": "Rendszerhiba",
					"type": "int"
				},
				"dT": {
					"name": "dT",
					"type": "highResolutionFloat",
					"unit": "°C",
					"yAxis": 'y1'
				},
				"heating_mode": {
					"name": "Fűtési mód",
					"type": "int",
					"unit": ""
				},
				"datetime": {
					"name": "Utolsó frissítés",
					"type": "datetime",
					"unit": ""
				},
				"system_error_symptom": {
					"name": "Hibajelzés oka",
					"type": "text",
					"unit": ""
				}
	}

/*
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
}*/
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
		if(!current){
			current = JSON.parse(msg);
		}else{
			let newCurrent = JSON.parse(msg);
			//console.log(newCurrent);
			
			Object.keys(newCurrent).forEach(function(k){
				
				let isChanged = $("#" + k).hasClass("changed");
				if(isChanged){
					if(current[k] == newCurrent[k]){
						$("#" + k).removeClass("changed");
					}else{
						setData(k, current[k]);
					}
				}else{
					current[k] = newCurrent[k];
				}
				
			});
		}
		//console.log(current);
		updateData();
	});
	request.fail(function( jqXHR, textStatus ) {
		console.log( "Request failed: " + textStatus );
	});		
}
/*
let logData;
function getLogs(){
	//$("#allData").addClass("alert");
	//console.log("getLogs start");
	let targetDay = $("#targetDay").val();
	let logs = {};
	var request = $.ajax({
	  type: "POST",
	  url: "../sub/mysqlLogSelect.php",
	  datatype: "text",
	  //processData: false,
	  data: { sql: "SELECT * FROM `logs` WHERE `datetime` > '" + targetDay + " 00:00:00' AND `datetime` < '" + targetDay + " 23:59:59' ORDER BY `id` DESC" }
	})
	request.done(function( msg ) {
		//console.log( "Msg: " + msg );
		//logs = JSON.parse(msg);
		
		//document.getElementById("log_box").style.height = "800px";
		$("#log_box").html(msg);
		//startLogTimer();
		
	})
	request.fail(function( jqXHR, textStatus ) {
		console.log( "Request failed: " + textStatus );
	});		
}
*/

// Globális változók a logok kezeléséhez
let currentLogOffset = 0;
const LOGS_PER_LOAD = 200; // Ennyi logot töltünk be egyszerre (állítsd be az igényeid szerint)
let isLoadingLogs = false; // Megakadályozza a többszörös kattintást
let latestLogId = 0; // A legutoljára betöltött log ID-je az automatikus frissítéshez
let logUpdateInterval = null; // Ide tároljuk az intervallum ID-jét, hogy leállíthassuk

/**
 * Segédfüggvény a mai dátum YYYY-MM-DD formátumban való lekéréséhez.
 */
function getTodayDateString() {
    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

/**
 * Logok betöltése az adatbázisból.
 * @param {string} mode - 'initial_load', 'load_more', vagy 'update'.
 * @param {boolean} append - Ha igaz, hozzáfűzi a meglévő logokhoz, egyébként felülírja.
 */
function fetchLogs(mode, append = false) {
    if (isLoadingLogs && (mode === 'initial_load' || mode === 'load_more')) {
        return; // Ne indítsunk új betöltést, ha már folyamatban van (csak manuális módoknál)
    }
    isLoadingLogs = true;
    if (mode === 'initial_load' || mode === 'load_more') {
        $("#log_btn").prop('disabled', true).text('Betöltés...');
        $("#loadMoreLogsBtn").prop('disabled', true).text('Betöltés...');
    }

    let targetDay = $("#targetDay").val();
    if (!targetDay) {
        targetDay = getTodayDateString();
        $("#targetDay").val(targetDay);
    }

    let postData = {
        sql_mode: mode,
        targetDay: targetDay,
        limit: LOGS_PER_LOAD,
        offset: currentLogOffset,
        sinceId: latestLogId // Fontos az 'update' módhoz
    };

    var request = $.ajax({
        type: "POST",
        url: "../sub/mysqlLogLoad.php",
        dataType: "json", // Most már JSON-t várunk vissza!
        data: postData
    });

    request.done(function(response) {
        //console.log("Received response from PHP:", response);

        if (response.success) {
            const logs = response.logs;

            if (mode === 'initial_load') {
                $("#log_box").empty(); // Töröljük a placeholder üzenetet
                $("#log_box").append("<table class='log-table'><thead><tr><th>Időpont</th><th>Log üzenet</th></tr></thead><tbody></tbody></table>");
                // Reseteljük az offsetet és az ID-t az inicializáláshoz
                currentLogOffset = 0;
                latestLogId = 0;
            }

            if (logs.length > 0) {
                let htmlToInsert = "";
                logs.forEach(log => {
                    htmlToInsert += `<tr><td>${log.datetime}:</td><td>${log.log}</td></tr>`;
                    // Frissítjük a legújabb ID-t, ha az "update" módban vagyunk, vagy az első betöltésnél
                    if (mode === 'update' || mode === 'initial_load') {
                        if (log.id > latestLogId) {
                            latestLogId = log.id;
                        }
                    }
                });

                if (mode === 'update') {
                    // Új logokat a lista elejére szúrjuk be
                    $("#log_box table tbody").prepend(htmlToInsert);
                } else {
                    // Kezdeti betöltésnél vagy "Tölts be többet" gombnál a lista végére
                    $("#log_box table tbody").append(htmlToInsert);
                }

                // Ha az initial_load vagy load_more módban kevesebb logot kaptunk, mint a limit, akkor nincs több
                if ((mode === 'initial_load' || mode === 'load_more') && logs.length < LOGS_PER_LOAD) {
                    $("#loadMoreLogsBtn").hide();
                } else if (mode === 'initial_load' || mode === 'load_more') {
                    $("#loadMoreLogsBtn").show();
                }

                // Frissítjük az eltolást a következő "Tölts be többet" híváshoz
                if (mode === 'initial_load' || mode === 'load_more') {
                    currentLogOffset += logs.length; // A ténylegesen betöltött logok számával növeljük
                }
                
                // Indítsuk el az automatikus frissítést az első sikeres betöltés után
                if (mode === 'initial_load' && logUpdateInterval === null) {
                    startLogUpdates();
                }

            } else if (mode === 'initial_load') {
                // Ha nincs log az első betöltésnél
                $("#log_box").html("<p style='text-align: center; color: #888;'>Nincsenek log bejegyzések erre a napra.</p>");
                $("#loadMoreLogsBtn").hide();
            } else if (mode === 'load_more') {
                $("#loadMoreLogsBtn").hide(); // Nincs több régebbi log
            }
            // 'update' módban, ha nincs új log, akkor nem csinálunk semmit, csak várunk a következő intervallumra.

        } else {
            console.error("PHP hiba:", response.error || response.message);
            $("#log_box").html(`<p style='color: red; text-align: center;'>Hiba a logok betöltésekor: ${response.error || response.message}</p>`);
            $("#loadMoreLogsBtn").hide();
        }

        isLoadingLogs = false;
        $("#log_btn").prop('disabled', false).text('Adatok betöltése');
        $("#loadMoreLogsBtn").prop('disabled', false).text('Régebbi logok betöltése');
    });

    request.fail(function(jqXHR, textStatus, errorThrown) {
        console.error("Request failed:", textStatus, errorThrown);
        $("#log_box").html(`<p style='color: red; text-align: center;'>Hálózati hiba a logok betöltésekor: ${textStatus}</p>`);
        $("#loadMoreLogsBtn").hide();
        isLoadingLogs = false;
        $("#log_btn").prop('disabled', false).text('Adatok betöltése');
        $("#loadMoreLogsBtn").prop('disabled', false).text('Régebbi logok betöltése');
    });
}

/**
 * Elindítja az automatikus log frissítést.
 */
function startLogUpdates() {
    if (logUpdateInterval === null) {
        logUpdateInterval = setInterval(() => {
            console.log("Fetching new logs...");
            fetchLogs('update', true); // Automatikusan frissít, hozzáfűzve az újakat
        }, 5000); // Frissítés 5 másodpercenként (állítsd be az igényeid szerint)
    }
}

/**
 * Leállítja az automatikus log frissítést.
 */
function stopLogUpdates() {
    if (logUpdateInterval !== null) {
        clearInterval(logUpdateInterval);
        logUpdateInterval = null;
        console.log("Log frissítés leállítva.");
    }
}

// --- Eseménykezelők ---

// Amikor a napválasztó (targetDay) megváltozik
$("#targetDay").on("change", function() {
    stopLogUpdates(); // Állítsuk le a frissítést, ha dátumot váltunk
    currentLogOffset = 0; // Visszaállítjuk az eltolást az első oldalra
    latestLogId = 0; // Visszaállítjuk a legújabb ID-t
    $("#log_box").html("<p id='logPlaceholder' style='text-align: center; color: #888;'>Kattints az 'Adatok betöltése' gombra a logok megtekintéséhez.</p>");
    $("#loadMoreLogsBtn").hide();
    $("#log_btn").show().prop('disabled', false).text('Adatok betöltése'); // Mutatjuk a kezdeti betöltő gombot
});

// Amikor az "Adatok betöltése" gombra kattintunk
$("#log_btn").on("click", function() {
    stopLogUpdates(); // Biztos, ami biztos, állítsuk le a régi intervallumot
    currentLogOffset = 0; // Reseteljük az eltolást
    latestLogId = 0; // Reseteljük a legújabb ID-t
    fetchLogs('initial_load', false); // Betöltjük az első adag logot
});

// Amikor a "Régebbi logok betöltése" gombra kattintunk
$("#loadMoreLogsBtn").on("click", function() {
    fetchLogs('load_more', true); // Hozzáfűzzük a régebbi logokat
});

// Oldal betöltésekor
$(document).ready(function() {
    // Biztosítjuk, hogy a dátumválasztó alapértelmezett értéke be legyen állítva
    if (!$("#targetDay").val()) {
        $("#targetDay").val(getTodayDateString());
    }
    // Az oldal betöltésekor a log doboz üres, a "Betöltés" gomb látható.
    // Nincs automatikus fetchLogs hívás itt.
});

function startLog(){

	$("#log_box").html('<div style="text-align:center;">Betöltés folyamatban...</div>').css({
		'display': 'block',
		'height': '800px'
	});
	$("#log_btn").css('display', 'none');
	$("#loadMoreLogsBtn").css('display', 'block');
	//logData = true;
	//getLogs();
	//loadLogs(false); // Kezdeti logok betöltése
}
function closeLog(){

	$("#log_box").html('').css({
		'display': 'none'
	});
	$("#log_btn").css('display', 'block');
	//logData = false;
}

function isMoreThanOneMinuteDifference(datetimeStr1, datetimeStr2) {
	//console.log("moreThanOneMinute");
    // 1. Stringek Date objektummá alakítása
    const date1 = new Date(datetimeStr1);
    const date2 = new Date(datetimeStr2);

    // Ellenőrizzük, hogy érvényes Date objektumokat kaptunk-e
    if (isNaN(date1.getTime()) || isNaN(date2.getTime())) {
        console.error("Hiba: Érvénytelen időpont formátumot adtál meg. Kérlek, használd a 'YYYY-MM-DD HH:MM:SS' formátumot.");
        return false; // Vagy dobj hibát, a program logikájától függően
    }

    // 2. Időpontok lekérése millimásodpercben
    const timeInMs1 = date1.getTime();
    const timeInMs2 = date2.getTime();

    // 3. Különbség számítása és összehasonlítás
    const differenceInMs = Math.abs(timeInMs1 - timeInMs2); // Abszolút érték, mert a sorrend mindegy
    const oneMinuteInMs = 60 * 1000; // 60 másodperc * 1000 millimásodperc/másodperc

    return differenceInMs > oneMinuteInMs;
}


let historicalData = [];

/**
 * Hozzáadja az új szenzoradatokat a historicalData tömbhöz.
 * @param {object} current - A legfrissebb szenzoradatokat tartalmazó objektum.
 */
function pushHistoricalData(current) {
    if (!current || !current.datetime) {
        return;
    }

    const newData = Object.assign({}, current);

    const readableDateString = newData.datetime.replace(/-/g, '/');
    const newTimestamp = new Date(readableDateString);

    if (!isNaN(newTimestamp)) {
        newData.timestamp = newTimestamp;
        historicalData.push(newData);
        
        // Ellenőrizzük a puffer méretét és a korát
        if (historicalData.length > 1) {
            const oldestTimestamp = historicalData[0].timestamp;
            const diffInSeconds = (newTimestamp.getTime() - oldestTimestamp.getTime()) / 1000;
            
            // Ha a puffer régebbi, mint 15 perc (900 másodperc), akkor a legrégebbi adatokat eltávolítjuk
            if (diffInSeconds > 900) {
                historicalData.shift();
            }
        }
    } else {
        console.error("Hiba a dátum feldolgozásakor: " + newData.datetime);
    }
    
    // A trendnyilak frissítése, ha van elég adat
    if (historicalData.length >= 2) {
        updateTrendArrows(current);
    }
}

/**
 * Kiszámítja egy változó átlagát egy megadott időtartamra visszamenőleg.
 * @param {string} variable - A vizsgált változó neve.
 * @param {number} durationInSeconds - Az időtartam másodpercben.
 * @returns {number|null} Az átlagolt érték, vagy null, ha hiba történt.
 */
function getAverageForDuration(variable, durationInSeconds) {
    if (historicalData.length < 2) {
        return null;
    }

    const latestTimestamp = historicalData[historicalData.length - 1].timestamp;
    let sum = 0;
    let count = 0;

    for (let i = historicalData.length - 1; i >= 0; i--) {
        const dataPoint = historicalData[i];
        const diffInSeconds = (latestTimestamp.getTime() - dataPoint.timestamp.getTime()) / 1000;

        if (diffInSeconds <= durationInSeconds) {
            const value = dataPoint[variable];
            if (value !== undefined && !isNaN(value)) {
                sum += parseFloat(value);
                count++;
            }
        } else {
            // A ciklust leállítjuk, amint túllépünk az időkorláton
            break;
        }
    }

    if (count > 0) {
        return sum / count;
    }

    return null;
}

/**
 * Frissíti a trendjelző nyilakat a historicalData tömb és a konfiguráció alapján.
 * @param {object} current - A legfrissebb szenzoradatokat tartalmazó objektum.
 */
function updateTrendArrows(current) {
    if (historicalData.length < 2) {
        return;
    }

    // A trend beállításai, beleértve az időtartamot és a toleranciát
    const trendConfig = {
		//"dT": { duration: 900, tolerance: 0 },
        "current_temp": { duration: 60, tolerance: 0.1 },
        "outer_temp": { duration: 60, tolerance: 0.1 },
        "heater_outgoing_temp": { duration: 60, tolerance: 0.1 },
        "heater_incoming_temp": { duration: 60, tolerance: 0.1 },
        "heater_tank_temp": { duration: 60, tolerance: 0.1 },
        "heater_wood_burning_temp": { duration: 60, tolerance: 0.1 },
        "hot_water_tank_temp": { duration: 60, tolerance: 0.1 },
        "collector_incoming_temp": { duration: 60, tolerance: 0.1 },
        "collector_outgoing_temp": { duration: 60, tolerance: 0.1 },
        "collector_head_temp": { duration: 60, tolerance: 0.1 },
        "hot_water_outgoing_temp": { duration: 60, tolerance: 0.1 },
        "hot_water_incoming_temp": { duration: 60, tolerance: 0.1 },
        "heater_pressure": { duration: 60, tolerance: 0 },
        "water_pressure": { duration: 60, tolerance: 0 },
        "collector_pressure_water": { duration: 60, tolerance: 0 }
    };

    for (const variable in trendConfig) {
        if (current.hasOwnProperty(variable)) {
            const latestValue = parseFloat(current[variable]);
            const config = trendConfig[variable];
            const averageOldValue = getAverageForDuration(variable, config.duration);

            if (averageOldValue !== null && !isNaN(latestValue)) {
                const $dashboardElement = $("#" + variable + " .dashboard");
                let newArrowHTML = '';
                const difference = latestValue - averageOldValue;

                if (Math.abs(difference) <= config.tolerance) {
                    newArrowHTML = '<span style="font-weight:600; font-size:1.5em; color:#121212;">=</span>';
                } else if (difference > 0) {
                    newArrowHTML = '<i class="fa-solid fa-arrow-up" style="color:#121212"></i>';
                } else {
                    newArrowHTML = '<i class="fa-solid fa-arrow-down" style="color:#121212"></i>';
                }

                $dashboardElement.html(newArrowHTML);
            }
        }
    }
}

function getCurrentTimestamp() {
  const now = new Date();
  
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, '0'); // Hónapok 0-tól indulnak, ezért kell a +1
  const day = String(now.getDate()).padStart(2, '0');
  
  const hours = String(now.getHours()).padStart(2, '0');
  const minutes = String(now.getMinutes()).padStart(2, '0');
  const seconds = String(now.getSeconds()).padStart(2, '0');
  
  return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}

var lastUpdate; // last python update
var pushDelay = 2000; // button push delay 2s
var updateCounter = 0;

/*

let isChanged = $("#" + k).hasClass('changed');
		//console.log("isChanged: " + isChanged);
		if(!isChanged){

		}else{
			//let oldVal = $("#" + k + " .value").text(current[k] + varTypes[k].unit);
			let oldVal = $("#" + k + " .value").text();
			let newVal = current[k] + varTypes[k].unit;
			if(oldVal == newVal){
				$("#" + k).removeClass('changed');
			}
		}
*/
function updateData(){
	// A pufferelés és a trendnyíl logika meghívása a függvény elején
    pushHistoricalData(current);
	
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
	
		if(varTypes[k] !== undefined && varTypes[k] !== null){
			if(varTypes[k].unit !== undefined && varTypes[k].unit !== null){
				if(varTypes[k].type == 'float'){
					$("#" + k + " .value").text(current[k].toFixed(1) + varTypes[k].unit);
					
				}else if(varTypes[k].type == 'highResolutionFloat'){
					$("#" + k + " .value").text(current[k].toFixed(2) + varTypes[k].unit);
				}else{
					$("#" + k + " .value").text(current[k] + varTypes[k].unit);
				}
				if(varTypes[k].trcolor == 'resp'){
					let trcolor = interpolateColor(current[k]);
					//$("#" + k + " td").attr('style', `background: ${trcolor} !important;`);
					$("#" + k + " td").css('background', trcolor);
					
					//$("#" + k + " .value").css("text-shadow", "0px 0px 2px #000, 0px 0px 4px #000");
					$("#" + k + " .value").css("color", trcolor);
					
					//$("#" + k + " .value").attr('style', `text-shadow: 0px 0px 2px #000, 0px 0px 4px #000; color: ${trcolor}`);
					setTimeout(() => {
						adjustFontSize(k);
					}, 0);
					//$("#" + k + " .value").attr('style', `color: ${trcolor};`);
					//text-shadow: 1px 4px 6px #def, 0 0 0 #000, 1px 4px 6px #def;
					//console.log("$(\"#" + k + "\").attr('style', `background: " + trcolor + ";`);");
				}
			}else{
				
				$("#" + k + " .value").text(current[k]);
			}
			
			$("#" + k + " .value").css("text-shadow", "0px 0px 1px #000, 0px 0px 2px #000");
			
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
			if(adj == "greenGlim"){
				if(current[k] == '1'){
					$("#" + k + " .dashboard").html('<i class="greenOn"></i>');
				}else{
					$("#" + k + " .dashboard").html('<i class="off"></i>');
				}
			}
			if(adj == "yellowGlim"){
				if(current[k] == '1'){
					$("#" + k + " .dashboard").html('<i class="yellowOn"></i>');
				}else{
					$("#" + k + " .dashboard").html('<i class="off"></i>');
				}
			}
			if(adj == "redGlim"){
				if(current[k] == '1'){
					$("#" + k + " .dashboard").html('<i class="redOn"></i>');
				}else{
					$("#" + k + " .dashboard").html('<i class="off"></i>');
				}
			}
		}

	});
	
	switch(current['system_error']){
		case 0:
			current['system_error_symptom'] = 'Nincs hibakód';
			break;
		case 1:
			current['system_error_symptom'] = 'Teljes leállás. Több egyidejű hiba történt';
			break;
		case 2:
			current['system_error_symptom'] = 'Fűtés kimenő hőmérő hiba';
			break;
		case 3:
			current['system_error_symptom'] = 'Fűtéstartály hőmérő hiba';
			break;
		case 4:
			current['system_error_symptom'] = 'Szobahőmérő hiba';
			break;
		case 5:
			current['system_error_symptom'] = 'Fűtés nyomás hiba';
			break;
		case 6:
			current['system_error_symptom'] = 'Fűtéstartály túlhevült';
			break;
		case 7:
			current['system_error_symptom'] = 'Kollektor bejövő cső hőmérő hiba';
			break;
		case 8:
			current['system_error_symptom'] = 'Kollektor víznyomás hiba';
			break;
		case 9:
			current['system_error_symptom'] = 'Drain-back tartály üres, kollektor víznyomás alacsony.';
			break;
		case 10:
			current['system_error_symptom'] = 'Fűtéstartály hőmérő hiba';
			break;
		case 11:
			current['system_error_symptom'] = 'Melegvíztartály (HMV) hőmérő hiba';
			break;
		case 12:
			current['system_error_symptom'] = 'Melegvíztartály túlhevült';
			break;
		case 13:
			current['system_error_symptom'] = 'CAN-BUS kommunikáció hiba';
			break;
		case 14:
			current['system_error_symptom'] = 'Melegvíztartály (HMV) hőmérő hiba';
			break;
		case 15:
			current['system_error_symptom'] = 'Rendszer túlmelegedés';
			break;
		case 16:
			current['system_error_symptom'] = 'Fagyveszély';
			break;
		case 17:
			current['system_error_symptom'] = 'Vegyestüzelésű kazán túlmelegedés! Vond meg a kazántól az oxigént!';
	}
	if(current['system_error'] != 0 && current['system_error'] != null){
		$("#allData").addClass("alert");
		if(enableSound){
			alarmSound.play();
			$("#alert_message").html(current['system_error_symptom'] + " <a class=\"alarm-sound\" onClick=\"alarmSoundSwitch()\"><i class=\"fa fa-bell-slash\"></i></a>").fadeIn();
		}else{
			alarmSound.pause();
			$("#alert_message").html(current['system_error_symptom'] + " <a class=\"alarm-sound\" onClick=\"alarmSoundSwitch()\"><i class=\"fa fa-bell\"></i></a>").fadeIn();
		}
	}else{
		if($("#alert_message").is(":visible")){
			alarmSound.pause();
			$("#allData").removeClass("alert");
			$("#alert_message").css("background", "rgba(0,200,0,1)").html("A hiba elhárult").fadeOut()};
	}
	$("#system_error .description").text(current['system_error_symptom']);
	//console.log(current['datetime'] + " : " + lastUpdate);
	//var timestamp = now();
	//console.log("Last update time: " + lastUpdate);
	//console.log("current[datetime]: " + current['datetime']);
	if(lastUpdate == 'undefined' || lastUpdate == null){
		$("footer").css({
			'backgroundColor': 'rgba(29, 80, 175, 1',
			'color': '#FAFAFA',
			'textAlign' : 'left',
			'padding' : '3px',
			'font-size' : '0.75em',
			'-webkit-box-shadow' : '0px -2px 3px 0px rgba(0,0,0,0.75)',
			'-moz-box-shadow' : '0px -2px 3px 0px rgba(0,0,0,0.75)',
			'box-shadow' : '0px -2px 3px 0px rgba(0,0,0,0.75)'
		});
		$("#lastUpdateTime").html("Adatok betöltése folyamatban...");
	}else if(isMoreThanOneMinuteDifference(lastUpdate, current['datetime'])){
		$("footer").css({
			'backgroundColor' : 'rgba(200, 0, 0, 1)',
			'color' : '#FAFAFA',
			'textAlign' : 'center',
			'padding' : '6px',
			'font-size' : '0.9em',
			'-webkit-box-shadow' : '0px -2px 6px 0px rgba(0,0,0,0.75)',
			'-moz-box-shadow' : '0px -2px 6px 0px rgba(0,0,0,0.75)',
			'box-shadow' : '0px -2px 6px 0px rgba(0,0,0,0.75)'
		});
		$("#lastUpdateTime").html("Elavult adatok. Utolsó frissítés: " + current['datetime']);
	}else{
		$("footer").css({
			'backgroundColor' : 'rgba(29, 80, 175, 1)',
			'color' : '#FAFAFA',
			'textAlign' : 'left',
			'padding' : '3px',
			'font-size' : '0.75em',
			'-webkit-box-shadow' : '0px -2px 3px 0px rgba(0,0,0,0.75)',
			'-moz-box-shadow' : '0px -2px 3px 0px rgba(0,0,0,0.75)',
			'box-shadow' : '0px -2px 3px 0px rgba(0,0,0,0.75)'
		});
		$("#lastUpdateTime").html("Utolsó frissítés: " + current['datetime']);
	}
	
	lastUpdate = getCurrentTimestamp();
	updateCounter++;
	//if(logData) getLogs(); 
	//if(isLoadingLogs) loadLogs(); 
}

getDatas();
let getDataInterval = setInterval(getDatas, 1200);
let startGetDataDelay;
function startGetData(){
	//clearInterval(getDataInterval);
	getDataInterval = setInterval(getDatas, 1200);
}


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
	//console.log(i);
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
	//console.log(i);
	//console.log(current[i]);
	let confirmed = 0;
	let m = varTypes[i].module;
	let module_is;
	let min = varTypes[i].min;
	let max = varTypes[i].max;
	if(isNaN(max)){
		max = current[max];
	}
	//console.log("max: " + max);
	//console.log("min: " + min);
	//console.log(current[i]);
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
	//console.log("confirmed: " + confirmed);
	if(confirmed == 1){
		if(varTypes[i].step != 'undefined' || varTypes[i].step != null){
			var p = varTypes[i].step;
		}else{
			var p = 1;
		}
		if(current[i] < max) current[i] = current[i] + p;
		if(current[i] > max) current[i] = max;
		current[i] = Math.round(current[i] * 10) / 10;
		current[i].process = 1;
		//console.log(i);
		//console.log(current[i]);
		setData(i, current[i]);
		updateData();
		$("#" + i).addClass("changed");
	}
}


function minus(i){
	//console.log(current[i]);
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
		//console.log(current[i]); 
		setData(i, current[i]);
		updateData();
		$("#" + i).addClass("changed");
	}
}

// A debounce időzítő tárolására
let debounceTimer;

function setData(i, v) {
  // Törli az előzőleg beállított időzítőt, ha létezik
  clearTimeout(debounceTimer);

  // Beállít egy új időzítőt. A kérés csak 300 ms múlva fog lefutni.
  debounceTimer = setTimeout(() => {
    // Itt van a te eredeti kódod, ami elküldi a kérést
    clearInterval(getDataInterval);
    clearTimeout(startGetDataDelay);
    
    var request = $.ajax({
      type: "POST",
      url: "../sub/mysqlUpdate.php",
      datatype: "json",
      data: { sql: "UPDATE `commands` SET `" + i + "` = " + v + " WHERE 1" }
    });
    
    request.done(function(msg) {
      // Itt van a sikeres kérés kezelése
    });
    
    request.fail(function(msg) {
      console.log("Request failed: " + msg);
    });	
    
    updateData();
    startGetDataDelay = setTimeout(startGetData, pushDelay);
  }, 800); // 300 ms a késleltetés. Ezt az értéket a Te igényeid szerint módosíthatod.
}
/*
// A debounce időzítő tárolására az adatkiküldés késleltetéséhez, hogy ne küldjön ki minden parancsot azonnal, ha úgyis felülírjuk őket.
let debounceTimer;

function setData(i, v){
	//console.log(i);
	clearInterval(getDataInterval);
	clearTimeout(startGetDataDelay);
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
	startGetDataDelay = setTimeout(startGetData, pushDelay);

}
*/
/*

function setData(i, v) {

    var request = $.ajax({
      type: "POST",
      url: "../sub/mysqlUpdate.php",
      datatype: "json",
      data: { sql: "UPDATE `commands` SET `" + i + "` = " + v + " WHERE 1" }
    });
    
    request.done(function(msg) {
      // Itt van a sikeres kérés kezelése
    });
    
    request.fail(function(msg) {
      console.log("Request failed: " + msg);
    });	
    
    updateData();

}
*/
function timeConvert(n) {
var num = n;
var hours = (num / 60);
var rhours = Math.floor(hours);
var minutes = (hours - rhours) * 60;
var rminutes = Math.round(minutes);
return rhours + ":" + rminutes;
}

function getACPowerConsumption(){
	let baseDate = $("#targetDay").val();
	
	let heaterElement = parseInt($("#ACHeatingElement").val());
	var request = $.ajax({
		type: "POST",
		url: "../sub/kwhCounter.php",
		datatype: "json",
		data: { sql: "SELECT `AC_heating_element` FROM `status` WHERE `datetime` > '" + baseDate + " 00:00:00' AND `datetime` < '" + baseDate + " 23:59:59' AND `AC_remote` = 1;" }
		})
	request.done(function( msg ) {
		//console.log(msg)
		let val = parseFloat(msg);
		if(val > 0){
			$("#powerConsumption").text("Fűtőbetét működése összesen: " + val + " kWh");
			$("#powerConsumptionContainer").css('display', 'block');
		}else{
			$("#powerConsumptionContainer").css('display', 'none');
		}
	});
	request.fail(function( msg ) {
		console.log( "Request failed: " + msg );
	});	
	updateData();
}
setInterval(getACPowerConsumption, 600000);

$("#powerConsumptionBtn").on('click', function(){
	getACPowerConsumption();
});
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

function get_numberOfToday(){
	let currentdate  = new Date();
	d = (currentdate.getDate() < 10) ? ("0" + currentdate.getDate()) : (currentdate.getDate());
	return d;
}

var lastDay = 0;
var currentDay = 0;
function checkToday(){
	currentDay = get_numberOfToday();
	if(lastDay == 0) lastDay = currentDay;
	if(lastDay != currentDay){
		$("#targetDay").attr('max', get_Date());
		$("#targetDay").val(get_Date());
		chartRebuild();
		let datetime = get_Datetime();
		console.log("checkToday active: " + datetime);
	}
	/*if(lastDay != currentDay){
		location.reload();
	}*/
	//console.log("Last day: " + lastDay + " Current day: " + currentDay);
	/*
	if($("#targetDay").attr('max') < get_Date()){
		$("#targetDay").attr('max', get_Date());
		$("#targetDay").val(get_Date());
		chartRebuild();
	}
	*/
}
setInterval(checkToday, 60000);


$("#prevDayBtn").on("click", function(){
	let baseDate = $("#targetDay").val();
	var d = new Date(baseDate);
	d.setDate(d.getDate() - 1);
	let date = d.getFullYear() + "-"
				+ (((d.getMonth()+1) < 10)? "0" + (d.getMonth()+1) : (d.getMonth()+1)) + "-"
				+ ((d.getDate() < 10) ? ("0" + d.getDate()) : (d.getDate()));
	$("#targetDay").val(date);
	chartRebuild();
	getACPowerConsumption();
	closeLog();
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
		getACPowerConsumption();
	}
	closeLog();
});

/**
 * Beállítja a betűméretet úgy, hogy a .value tartalom elférjen a cellában.
 * @param {string} cellId A TD elem ID-ja (pl. 'temp_1').
 */
function adjustFontSize(cellId) {
    const tdElement = document.getElementById(cellId);
    if (!tdElement) return;

    // 1. A cella, ami a konténer.
    const containerWidth = tdElement.clientWidth -
                           (parseFloat(getComputedStyle(tdElement).paddingLeft) || 0) -
                           (parseFloat(getComputedStyle(tdElement).paddingRight) || 0);

    // 2. Az átméretezni kívánt szelektorok listája.
    const selectors = ['.value', '.name'];

    selectors.forEach(selector => {
        const textElement = tdElement.querySelector(selector);
        if (!textElement) return;

        // 3. Alapméret beállítása a méréshez
        textElement.style.fontSize = ''; // Töröljük a korábbi inline beállítást
        const initialFontSize = parseFloat(getComputedStyle(textElement).fontSize);
        
        // 4. Mérés
        // Fontos: Mérés előtt be kell állítani a white-space: nowrap; -ot, 
        // hogy a scrollWidth a teljes hosszt mérje.
        const originalWhiteSpace = textElement.style.whiteSpace;
        textElement.style.whiteSpace = 'nowrap';
        const textWidth = textElement.scrollWidth;
        textElement.style.whiteSpace = originalWhiteSpace; // Visszaállítjuk az eredeti értéket

        // 5. Skálázás
        if (textWidth > containerWidth && containerWidth > 0) {
            const scaleFactor = containerWidth / textWidth;
            // Állítsa be az új betűméretet: az eredeti méret szorozva a skálázási faktorral.
            const newSize = initialFontSize * scaleFactor * 0.9; // 0.95: kis ráhagyás
            
            textElement.style.fontSize = newSize + 'px';
        } else {
            // Ha elfér, hagyja meg az alapméretet
            textElement.style.fontSize = initialFontSize + 'px';
        }
    });

    // Megjegyzés: Javasolt a korábban javasolt 'transform: scale' metódust használni 
    // a 'font-size' állítása helyett a villódzás és a performancia javítása érdekében.
}


function addSelectedData(name){

	$("#selectedData").append('<td id="' + name + '" style="background: ' + varTypes[name].bgcolor + '; border:1px ' + varTypes[name].color + ' solid;"><div class="name">' + varTypes[name].name + '</div><div class="value"></div><div class="dashboard"></div></td>');	
	setTimeout(() => {
		adjustFontSize(name);
		//adjustAllCellsFontSize(name);
	}, 0);
}
function removeSelectedData(name){
	$("#" + name).remove();
}


$( document ).ready(function() {
	initializeSinceTime();
	
	$( "input:checkbox" ).each(function( i ) {
		var name = $( this ).attr('name');
		if($(this).is(':checked')){

			addSelectedData(name);
			
		}else{
			removeSelectedData(name);
		}
	});
	$("#targetDay").val(get_Date());
	$("#targetDay").attr('max', get_Date()+1);
	//chartRebuild();
	getChartSinceTime();
	getACPowerConsumption();
});

$("#timeRange").on("change", function(){
	getChartSinceTime();
});

let sinceTime;

function initializeSinceTime(){
	const d = new Date();
	let hour = d.getHours();
	hour = hour - 4;
	if(hour < 0) hour = 0;
	$("#timeRange").val(hour);
	//$(".slidecontainer label").text(hour);
}

function getChartSinceTime(){
	sinceTime = parseInt($("#timeRange").val());
	
	const d = new Date();
	let hour = d.getHours();
	//sinceTime = hour - sinceTime;
	if(sinceTime < 1) sinceTime = 1;
	sinceTime = String(sinceTime).padStart(2, '0');
	console.log(sinceTime);
	$(".slidecontainer label").text("Idővonal kezdete: " + sinceTime + " óra");
	chartRebuild();
}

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

var vw = $(window).width();
$( window ).resize(function() {
	/*
	console.log('vw = ' + vw);
	heatingChart.canvas.parentNode.style.height = '500px';
	heatingChart.canvas.parentNode.style.width = vw + 'px';
	heatingChart.resize();
	heatingChart.resize(vw, 500);
	*/
	//vw = $(window).width();
	//heatingChart.resize(vw, 500);
	//chartRebuild();
});

  
var heatingChart = new Chart("heating_chart", {
	type: 'line',
	data: data,
	/*
	scales: {
		
		x: {
			type: 'time',
			time: {
				parser: 'HH:mm:ss',
				unit: 'minute',
				format: "HH:mm",
				displayFormats: {
					day: 'HH:mm',
					hour: 'HH:mm',
					minute: 'HH:mm',
					//second: 'HH:mm:ss'
				},
				minUnit: 'minute'
				//stepSize: "30",
			}
		}
	},
	*/
	options: {
		bezierCurve: true,
		interaction: {
		  intersect: false,
		},
		responsive: true,
		legend: {display: true},
		maintainAspectRatio: false,
		scales:{
			y: {
				id: 'y',
				type:'linear',
				position: 'left',
				ticks: {
					beginAtZero: true
				}
			},
			y1: {
				id: 'y1',
				type:'linear',
				position: 'right',
				ticks: {
					beginAtZero: true
				},
				min: 0,
				max: 1
			}
		},
		/*
		parsing: {
			xAxisKey: 'x',
			yAxisKeys: 'y', 'y1'
			//yAxisKey: 'y1'
		},
		*/
		plugins: {
			zoom: {
				pan: {
					enabled: true,
					mode: 'x',
				},
				zoom: {
					wheel: {
						enabled: true,
						modifierKey: 'ctrl'
					},
					pinch: {
						enabled: true
					},
				mode: 'x',
				}
			},
			tooltip: {
				intersect: true
			}
		}
    }
});



function getChartDatas(name, from, to){
	var label = $("label[for='" + name + "']").text();
	var type = varTypes[name].type;
	let datetime = get_Datetime();
	var request = $.ajax({
	  type: "POST",
	  url: "../sub/mysqlChartDataSelect.php",
	  datatype: "json",
	  data: { sql: "SELECT `" + name + "`, `datetime` FROM `status` WHERE `datetime` BETWEEN '" + from + "' AND '" + to + "'"}
	})
	request.done(function( msg ) {
		//console.log(msg);
		if(msg == "" || msg == null){
			
			//console.log("Nincs megjeleníthető adat: "  + datetime);
			$("#chartTextBox").html("Nincs megjeleníthető adat").css('display', 'block');
		}else{
			if($("#chartTextBox").css('display') !== 'none') $("#chartTextBox").css('display', 'none');
			//console.log("Van megjeleníthető adat: "  + datetime);
			var request = JSON.parse(msg);
			if(request != "") addChartData(name, label, request);
		}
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
	let color =  varTypes[name].color;
	let bgColor = varTypes[name].bgcolor;
	let yAxis = varTypes[name].yAxis;
	let type = 'line';
	let borderWidth = 2;
	if(yAxis == 'undefined') yAxis = 'y';
	let fill, tension;
	if(yAxis == 'y1'){
		fill = true;
		tension = 0;
		type = 'bar';
		borderWidth = 0;
	}else{
		fill = false;
		tension = 0.4;
		type = 'line';
		borderWidth = 2;
	}
	var newDataset = {
		label: label,
		data: [],
		type: type,
		borderColor: color,
		backgroundColor: bgColor,
		fill: fill,
		tension: tension,
		pointRadius: 1,
		pointHoverRadius: 5,
		pointBorderWidth: 1,
		pointHoverBackgroundColor: bgColor,
		pointHoverBorderColor: color,
		pointHoverBorderWidth: 1,
		pointHitRadius: 5,
		yAxisID: yAxis,
		width: 2,
		borderWidth: borderWidth,
		barPercentage: 1.25
	};
	if(Object.keys(heatingChart.data.datasets).length == 0){
		data.labels = [];
		for(let n = 0; n < Object.keys(datas).length; n++){
			var time = datas[n].datetime.split(" ");
			var hhmmss = time[1].split(":");
			heatingChart.data.labels.push(hhmmss[0] + ":" + hhmmss[1]);
		}
	}
	
	for(let n = 0; n < Object.keys(datas).length; n++){
		var time = datas[n].datetime.split(" ");
		var hhmmss = time[1].split(":");
		let str = datas[n].datetime;
		datas[n].datetime = str.replace(" ", " ");
		newDataset.data.push({'x': hhmmss[0] + ":" + hhmmss[1], 'y': datas[n][name]});
	}
	heatingChart.data.datasets.push(newDataset);
	heatingChart.update('none');
}
/*
getChartDatas('heater_tank_temp', '2023-03-14 00:00:00', '2023-03-14 23:59:59');
//getChartDatas('collector_head_temp', '2023-03-11 00:00:00', '2023-03-11 23:59:59');
getChartDatas('collector_incoming_temp', '2023-03-13 00:00:00', '2023-03-13 23:59:59');
*/
$("#targetDay").on("change", function(){
	event.preventDefault();
	chartRebuild();
	closeLog();
});



function chartRebuild(){
	//console.log("chartrebuild started");
	//console.log((heatingChart.data.datasets).length);
	
	heatingChart.data.labels = [];
	heatingChart.data.datasets.forEach((dataset) =>{
		dataset.data = [];
	});
	heatingChart.update();
	while((heatingChart.data.datasets).length > 0){
		heatingChart.data.labels.pop();
		heatingChart.data.datasets.pop();
		heatingChart.update('none');
		
		//console.log((heatingChart.data.datasets).length);
	}
	
	//console.log(heatingChart.data.datasets);
	
	let targetDay = $("#targetDay").val();
	
	$("#var_picker_content input:checkbox").each(function(index){
		let name = $(this).attr('name');
		if($(this).is(':checked')){
			getChartDatas(name, targetDay + ' ' + sinceTime + ':00:00', targetDay + ' 23:59:59');
			
		}
	});
}

$("#var_picker_content input:checkbox").on("change", function(i){
	let name = $(this).attr('name');
	if($(this).is(':checked')){
		addDataset(name);
		setChartCookie(name, 1, 365);
		if($("#" + name, "#selectedData").length === 0){
			addSelectedData(name);
		}
	}else{
		removeDataset(name);
		setChartCookie(name, 0, 365);
		removeSelectedData(name);
	}
	
});
function addDataset(name){
	let targetDay = $("#targetDay").val();
	getChartDatas(name, targetDay + ' ' + sinceTime + ':00:00', targetDay + ' 23:59:59');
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
	console.log(heatingChart);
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
		//console.log(time);
		heatingChart.data.labels.push(hhmmss[0] + ":" + hhmmss[1]);
		$("#var_picker_content input:checkbox").each(function(index){
			if($(this).is(':checked')){
				let id = $(this).attr('name');
				let name = $("label[for=" + id + "]").text();
				let yAxis = varTypes[id].yAxis;
				let timestamp = current.datetime;
				timestamp = timestamp.replace(" ", " ");
				//console.log("yAxis: " + yAxis);
				for(let n = 0; n < Object.keys(heatingChart.data.datasets).length; n++){
					if(heatingChart.data.datasets[n].label == name){
						//heatingChart.data.datasets[n].data.push(current[id]);
						heatingChart.data.datasets[n].data.push({'x': hhmmss[0] + ":" + hhmmss[1], 'y': current[id]});
						//console.log(heatingChart.data.datasets[n].data);
						heatingChart.update();
					}
				}
			}
		});
	}
	//newDataset.data.push({'x': datas[n].datetime, [yAxis]: datas[n][name]});
	
}
//setInterval(addRowToChart, 600000);
setInterval(addRowToChart, 600000);


function setChartCookie(cname, cvalue, exdays) {
  const d = new Date();
  d.setTime(d.getTime() + (exdays*24*60*60*1000));
  let expires = "expires="+ d.toUTCString();
  document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
  //console.log(cname + "=" + cvalue + ";" + expires + ";path=/");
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
	let n = 0;
	$( "input:checkbox" ).each(function( i ) {
		let name = $(this).attr("name");
		let val = getCookie(name);
		//console.log(id + " = " + val);
		if(val == 1 || val == '1') {
			this.setAttribute("checked", "checked");
			n++;
		}
	});
	if(n == 0){
		$("input:checkbox[name='heater_tank_temp']").attr("checked", "checked");
		$("input:checkbox[name='hot_water_tank_temp']").attr("checked", "checked");
		$("input:checkbox[name='current_temp']").attr("checked", "checked");
		$("input:checkbox[name='heater_outgoing_temp']").attr("checked", "checked");
		$("input:checkbox[name='target_outgoing_temp']").attr("checked", "checked");
		$("input:checkbox[name='heater_wood_burning_temp']").attr("checked", "checked");
		$("input:checkbox[name='heater_pump']").attr("checked", "checked");
	}
}
checkChartCookies();

</script>
<script src="js/sidebar.js"></script>
</body>
</html>
