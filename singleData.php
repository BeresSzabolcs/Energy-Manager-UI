<?php
include "safe/db.php";

?>
<!DOCTYPE html>
<html>
<head>
<title>Single data</title>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.3.0/chart.min.js"></script>-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-adapter-moment/1.0.1/chartjs-adapter-moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/hammer.js/2.0.8/hammer.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-zoom/2.0.1/chartjs-plugin-zoom.min.js"></script>

</head>
<body>
<?php
//include "navbar.html";
?>
<div id="var_picker">
	<div id="var_picker_head">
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
					<input type="checkbox" id="AC_incoming" name="AC_incoming">
					<label for="AC_incoming">Elektromos tartályfűtés bemenet</label>
				</td>
				<td>
					<input type="checkbox" id="AC_heating" name="AC_heating">
					<label for="AC_heating">Elektromos tartályfűtés engedély</label>
				</td>
				<td>
					<input type="checkbox" id="AC_remote" name="AC_remote">
					<label for="AC_remote">Elektromos tartályfűtés kimenet</label>
				</td>
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="heater_pump" name="heater_pump">
					<label for="heater_pump">Fűtés szivattyú</label>
				</td>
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
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="hot_water_tank_temp" name="hot_water_tank_temp">
					<label for="hot_water_tank_temp">HMV tartály hőmérséklet</label>
				</td>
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
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="outer_temp" name="outer_temp">
					<label for="outer_temp">Kültéri hőmérő</label>
				</td>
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
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="collector_valve" name="collector_valve">
					<label for="collector_valve">Kollektor keverőszelep</label>
				</td>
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
			</tr>
			<tr>
				<td>
					<input type="checkbox" id="collector_tank_level" name="collector_tank_level">
					<label for="collector_tank_level">Drain-back tartály vízszint</label>
				</td>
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
</body>

 
<script>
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
 
</script>