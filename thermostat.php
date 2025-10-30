<?php
include_once("sub/db.php");

?>
<!DOCTYPE html>
<html>
<head>
<title>Termosztát</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="ScreenOrientation" content="autoRotate:disabled">
<link rel="stylesheet" href="/css/reset.css">
<link rel="stylesheet" href="/css/thermostat.css?ver=<?php echo rand(0,100);?>">
<script src="js/jquery-3.6.js"></script>
</head>
<body>

<div id="target_temp_container">
	<div id="target_temp">
		<div id="first" class="temp">18</div>
		<div class="temp">18.5</div>
		<div class="temp" >19</div>
		<div class="temp">19.5</div>
		<div class="temp">20</div>
		<div class="temp">20.5</div>
		<div class="temp">21</div>
		<div class="temp">21.5</div>
		<div class="temp active">22</div>
		<div class="temp">22.5</div>
		<div class="temp">23</div>
		<div class="temp">23.5</div>
		<div class="temp">24</div>
		<div class="temp">24.5</div>
		<div class="temp">25</div>
		<div class="temp">25.5</div>
		<div class="temp">26</div>
		<div class="temp">26.5</div>
		<div class="temp">27</div>
		<div class="temp">27.5</div>
		<div class="temp">28</div>
	
	</div>

</div>
<div id="top_cover">
</div>
<div id="target_temp_stripe">
</div>
<div id="bottom_cover">
</div>

<script>

var winHeight = $(window).height();
var ttcH = 0;
var targetTemp = 22;
var center = winHeight / 2;
var itemHeight;

var itemPositions = {};

$(document).ready(function(){
	
	itemPositions = {};
	$(".temp").each(function(i){
		var top = $(this).offset().top;
		var val = parseFloat($(this).text());
		itemPositions[val] = top;
	});
	console.log(itemPositions);
	itemHeight = itemPositions["22"] - itemPositions["21.5"]; 
	console.log(itemHeight);
	
	
	positioning();
	
	
});

$(window).resize(function(){
	positioning();
	console.log("Resized");
});

$("#target_temp_container").scroll(function(){
	var bodyTop = $('#target_temp_container').scrollTop();
	//console.log("BodyTop: " + bodyTop);
	
	var itemTop = $(".temp").first().offset().top;
	var itemCenter = itemTop + (itemHeight/2);
	var itemBottom = itemTop + itemHeight;

	$(".temp").each(function(i){
		
		itemTop = $(this).offset().top - center;
		itemCenter = itemTop + (itemHeight/2);
		itemBottom = itemTop + itemHeight;
		
		//if(itemTop < bodyTop && itemBottom > bodyTop){
		if(itemTop < 0 && itemBottom > 0){
			//console.log(itemTop + " <  0 && " + itemBottom + " > 0");
			$(".temp").removeClass("active");
			$(this).addClass("active");
			
			
			targetTemp = parseFloat($(this).text());
			console.log(targetTemp + " C");
		}
				
	});
	clearTimeout($.data(this, 'scrollTimer'));
    $.data(this, 'scrollTimer', setTimeout(function() {
        itemAdjusting();
    }, 250));
});

$(".temp").click(function(i){
	$(".temp").removeClass("active");
	$(this).addClass("active");
	
	targetTemp = parseFloat($(this).text());
	console.log(targetTemp + " C");
	
	clearTimeout($.data(this, 'scrollTimer'));
    $.data(this, 'scrollTimer', setTimeout(function() {
        itemAdjusting();
    }, 250));
});

function itemAdjusting(){
	//console.log("Itemadj");
	//var itemCenter = $(".active").offset().top - itemHeight/2;
	var item = parseFloat($(".active").text());
	var itemCenter = itemPositions[item] + itemHeight/2;
	//console.log("Itemadj to: " + itemCenter);
    $("#target_temp_container").animate({
		scrollTop: itemCenter
	}, 100);

	
	
}

function positioning(){
	winHeight = $(window).height();
	console.log("WinHeight: " + winHeight);
	center = winHeight / 2;
	console.log("Center: " + center);
	$(".pseudo").remove();
 
	if(!$(".pseudo").length){
		var pseudoItemHeight = center;
		$("#target_temp_container").prepend('<div class="pseudo" style="height:' + pseudoItemHeight + 'px">&nbsp;</div>');
		$("#target_temp_container").append('<div class="pseudo" style="height:' + pseudoItemHeight + 'px">&nbsp;</div>');
	}else{
		$(".pseudo").css("height", pseudoItemHeight);
	}
	itemAdjusting();
}
</script>
 
</body>
</html>
