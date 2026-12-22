<?php
	session_start();
	require_once('dbconfig/config.php');

	if (!isset($_SESSION['username'])) {
		header("Location: index.html");
		exit;
	}

	if(isset($_POST['logout'])) {
		session_destroy();
		header( "Location: index.html");
		exit;
	 }
	
?>
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<link rel="stylesheet" type="text/css" href="style-index.css" media="screen"/>
	<title>Learn Geography</title>
</head>

<body>

<form action="quizz.php" method="post">
 <div class="bord">
	<div id = "questNumber"></div>
	<input class = "logout-button" id = "logout" type="submit" name="logout" value="начална страница" onmouseover="promqna3()" onmouseout="izlizane3()">
	<input class = "quizz-button" id = "quizz" type="button" name="quizz" value="започни" onclick="quest()" onmouseover="promqna()" onmouseout="izlizane()">
	<input class = "repeat-button" id = "repeat" type="button" name="repeat" value="повтори" onclick="repeatAudio()" onmouseover="promqna1()" onmouseout="izlizane1()">
	<a href = "history.php" target="_blank" class = "history"><?php echo $_SESSION['username']; ?> </a>
</div>

<div id="root" class = "dragme">
<div class = "avstraliq" onclick = "answer()">1 </div>
<audio id = "myAudio1">
	<source src="quizz/avstraliq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "avstriq" onclick = "answer()">2 </div>
<audio id = "myAudio2">
	<source src="quizz/avstriq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "azerbaidjan" onclick = "answer()">3 </div>
<audio id = "myAudio3">
	<source src="quizz/azerbaidjan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "albaniq" onclick = "answer()">4 </div>
<audio id = "myAudio4">
	<source src="quizz/albaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "aljir" onclick = "answer()">5 </div>
<audio id = "myAudio5">
	<source src="quizz/aljir.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "angola" onclick = "answer()">6 </div>
<audio id = "myAudio6">
	<source src="quizz/angola.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "arjentina" onclick = "answer()">7 </div>
<audio id = "myAudio7">
	<source src="quizz/arjentina.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "armeniq" onclick = "answer()">8 </div>
<audio id = "myAudio8">
	<source src="quizz/armeniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "afganistan" onclick = "answer()">9 </div>
<audio id = "myAudio9">
	<source src="quizz/afganistan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "bangladesh" onclick = "answer()">10 </div>
<audio id = "myAudio10">
	<source src="quizz/bangladesh.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "belarus" onclick = "answer()">11 </div>
<audio id = "myAudio11">
	<source src="quizz/belarus.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "belgiq" onclick = "answer()">12 </div>
<audio id = "myAudio12">
	<source src="quizz/belgiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "benin" onclick = "answer()">13 </div>
<audio id = "myAudio13">
	<source src="quizz/benin.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "boliviq" onclick = "answer()">14 </div>
<audio id = "myAudio14">
	<source src="quizz/boliviq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "bosnaIhercegovina" onclick = "answer()">15 </div>
<audio id = "myAudio15">
	<source src="quizz/bosna i hercegovina.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "botsvana" onclick = "answer()">16 </div>
<audio id = "myAudio16">
	<source src="quizz/botsvana.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "braziliq" onclick = "answer()">17 </div>
<audio id = "myAudio17">
	<source src="quizz/braziliq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "burkinaFaso" onclick = "answer()">18 </div>
<audio id = "myAudio18">
	<source src="quizz/burkina faso.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "burundi" onclick = "answer()">19 </div>
<audio id = "myAudio19">
	<source src="quizz/burundi.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "bulgariq" onclick = "answer()">20 </div>
<audio id = "myAudio20">
	<source src="quizz/bulgariq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>


<div class = "velikobritaniq" onclick = "answer()">21 </div>
<audio id = "myAudio21">
	<source src="quizz/velikobritaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "venecuela" onclick = "answer()">22 </div>
<audio id = "myAudio22">
	<source src="quizz/venecuela.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "vietnam" onclick = "answer()">23 </div>
<audio id = "myAudio23">
	<source src="quizz/vietnam.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "gabon" onclick = "answer()">24 </div>
<audio id = "myAudio24">
	<source src="quizz/gabon.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "gana" onclick = "answer()">25 </div>
<audio id = "myAudio25">
	<source src="quizz/gana.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "gviana" onclick = "answer()">26 </div>
<audio id = "myAudio26">
	<source src="quizz/gviana.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "gvatemala" onclick = "answer()">27 </div>
<audio id = "myAudio27">
	<source src="quizz/gvatemala.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "gvineq" onclick = "answer()">28 </div>
<audio id = "myAudio28">
	<source src="quizz/gvineq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "germaniq" onclick = "answer()">29 </div>
<audio id = "myAudio29">
	<source src="quizz/germaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "grenlandiq" onclick = "answer()">30 </div>
<audio id = "myAudio30">
	<source src="quizz/grenlandiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "gruziq" onclick = "answer()">31 </div>
<audio id = "myAudio31">
	<source src="quizz/gruziq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "garciq" onclick = "answer()">32 </div>
<audio id = "myAudio32">
	<source src="quizz/garciq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "daniq" onclick = "answer()">33 </div>
<audio id = "myAudio33">
	<source src="quizz/daniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "djibuti" onclick = "answer()">34 </div>
<audio id = "myAudio34">
	<source src="quizz/djibuti.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "dominikana" onclick = "answer()">35 </div>
<audio id = "myAudio35">
	<source src="quizz/dominikana.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "egipet" onclick = "answer()">36 </div>
<audio id = "myAudio36">
	<source src="quizz/egipet.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "ekvador" onclick = "answer()">37 </div>
<audio id = "myAudio37">
	<source src="quizz/ekvador.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "ekvatorialnaGvineq" onclick = "answer()">38 </div>
<audio id = "myAudio38">
	<source src="quizz/ekvatorialna gvineq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "eritreq" onclick = "answer()">39 </div>
<audio id = "myAudio39">
	<source src="quizz/eritreq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "estoniq" onclick = "answer()">40 </div>
<audio id = "myAudio40">
	<source src="quizz/estoniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "etiopiq" onclick = "answer()">41 </div>
<audio id = "myAudio41">
	<source src="quizz/etiopiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "zair" onclick = "answer()">42 </div>
<audio id = "myAudio42">
	<source src="quizz/zair.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "zambiq" onclick = "answer()">43 </div>
<audio id = "myAudio43">
	<source src="quizz/zambiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "zapadnaSahara" onclick = "answer()">44 </div>
<audio id = "myAudio44">
	<source src="quizz/zapadna sahara.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "zimbabve" onclick = "answer()">45 </div>
<audio id = "myAudio45">
	<source src="quizz/zimbabve.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "zapadnaNovaGvineq" onclick = "answer()">46 </div>
<audio id = "myAudio46">
	<source src="quizz/zapadna nova gvineq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "indiq" onclick = "answer()">47 </div>
<audio id = "myAudio47">
	<source src="quizz/indiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "indoneziq" onclick = "answer()">48 </div>
<audio id = "myAudio48">
	<source src="quizz/indoneziq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "indoneziq1" onclick = "answer()">48 </div>
<audio id = "myAudio48">
	<source src="quizz/indoneziq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "indoneziq2" onclick = "answer()">48 </div>
<audio id = "myAudio48">
	<source src="quizz/indoneziq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "indoneziq3" onclick = "answer()">48 </div>
<audio id = "myAudio48">
	<source src="quizz/indoneziq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "irak" onclick = "answer()">49 </div>
<audio id = "myAudio49">
	<source src="quizz/irak.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "iran" onclick = "answer()">50 </div>
<audio id = "myAudio50">
	<source src="quizz/iran.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "irlandiq" onclick = "answer()">51 </div>
<audio id = "myAudio51">
	<source src="quizz/irlandiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "islandiq" onclick = "answer()">52 </div>
<audio id = "myAudio52">
	<source src="quizz/islandiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "ispaniq" onclick = "answer()">53 </div>
<audio id = "myAudio53">
	<source src="quizz/ispaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "italiq" onclick = "answer()">54 </div>
<audio id = "myAudio54">
	<source src="quizz/italiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "iemen" onclick = "answer()">55 </div>
<audio id = "myAudio55">
	<source src="quizz/iemen.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "iordaniq" onclick = "answer()">56 </div>
<audio id = "myAudio56">
	<source src="quizz/iordaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kazahstan" onclick = "answer()">57 </div>
<audio id = "myAudio57">
	<source src="quizz/kazahstan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kamerun" onclick = "answer()">58 </div>
<audio id = "myAudio58">
	<source src="quizz/kamerun.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kanada" onclick = "answer()">59 </div>
<audio id = "myAudio59">
	<source src="quizz/kanada.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "keniq" onclick = "answer()">60 </div>
<audio id = "myAudio60">
	<source src="quizz/keniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kirgizstan" onclick = "answer()">61 </div>
<audio id = "myAudio61">
	<source src="quizz/kirgizstan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kitai" onclick = "answer()">62 </div>
<audio id = "myAudio62">
	<source src="quizz/kitai.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kolumbiq" onclick = "answer()">63 </div>
<audio id = "myAudio63">
	<source src="quizz/kolumbiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kongo" onclick = "answer()">64 </div>
<audio id = "myAudio64">
	<source src="quizz/kongo.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kosovo" onclick = "answer()">65 </div>
<audio id = "myAudio65">
	<source src="quizz/kosovo.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kostaRika" onclick = "answer()">66 </div>
<audio id = "myAudio66">
	<source src="quizz/kosta rika.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kotIvoar" onclick = "answer()">67 </div>
<audio id = "myAudio67">
	<source src="quizz/kot ivoar.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kuba" onclick = "answer()">68 </div>
<audio id = "myAudio68">
	<source src="quizz/kuba.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "kuveit" onclick = "answer()">69 </div>
<audio id = "myAudio69">
	<source src="quizz/kuveit.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "laos" onclick = "answer()">70 </div>
<audio id = "myAudio70">
	<source src="quizz/laos.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "latviq" onclick = "answer()">71 </div>
<audio id = "myAudio71">
	<source src="quizz/latviq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "lesoto" onclick = "answer()">72 </div>
<audio id = "myAudio72">
	<source src="quizz/lesoto.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "liberiq" onclick = "answer()">73 </div>
<audio id = "myAudio73">
	<source src="quizz/liberiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "libiq" onclick = "answer()">74 </div>
<audio id = "myAudio74">
	<source src="quizz/libiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "litva" onclick = "answer()">75 </div>
<audio id = "myAudio75">
	<source src="quizz/litva.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "mavritaniq" onclick = "answer()">76 </div>
<audio id = "myAudio76">
	<source src="quizz/mavritaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "madagaskar" onclick = "answer()">77 </div>
<audio id = "myAudio77">
	<source src="quizz/madagaskar.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "makedoniq" onclick = "answer()">78 </div>
<audio id = "myAudio78">
	<source src="quizz/makedoniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "malavi" onclick = "answer()">79 </div>
<audio id = "myAudio79">
	<source src="quizz/malavi.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "malaiziq" onclick = "answer()">80 </div>
<audio id = "myAudio80">
	<source src="quizz/malaiziq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "malaiziq1" onclick = "answer()">80 </div>
<audio id = "myAudio80">
	<source src="quizz/malaiziq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "mali" onclick = "answer()">81 </div>
<audio id = "myAudio81">
	<source src="quizz/mali.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "maroko" onclick = "answer()">82 </div>
<audio id = "myAudio82">
	<source src="quizz/maroko.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "meksiko" onclick = "answer()">83 </div>
<audio id = "myAudio83">
	<source src="quizz/meksiko.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "mozambik" onclick = "answer()">84 </div>
<audio id = "myAudio84">
	<source src="quizz/mozambik.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "moldova" onclick = "answer()">85 </div>
<audio id = "myAudio85">
	<source src="quizz/moldova.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "mongoliq" onclick = "answer()">86 </div>
<audio id = "myAudio86">
	<source src="quizz/mongoliq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "mianmar" onclick = "answer()">87 </div>
<audio id = "myAudio87">
	<source src="quizz/mianmar.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "namibiq" onclick = "answer()">88 </div>
<audio id = "myAudio88">
	<source src="quizz/namibiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "nepal" onclick = "answer()">89 </div>
<audio id = "myAudio89">
	<source src="quizz/nepal.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "niderlandiq" onclick = "answer()">90 </div>
<audio id = "myAudio90">
	<source src="quizz/niderlandiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "niger" onclick = "answer()">91 </div>
<audio id = "myAudio91">
	<source src="quizz/niger.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "nigeriq" onclick = "answer()">92 </div>
<audio id = "myAudio92">
	<source src="quizz/nigeriq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "nikaragua" onclick = "answer()">93 </div>
<audio id = "myAudio93">
	<source src="quizz/nikaragua.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "novaZelandiq" onclick = "answer()">94 </div>
<audio id = "myAudio94">
	<source src="quizz/nova zelandiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "novaZelandiq1" onclick = "answer()">94 </div>
<audio id = "myAudio94">
	<source src="quizz/nova zelandiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "norvegiq" onclick = "answer()">95 </div>
<audio id = "myAudio95">
	<source src="quizz/norvegiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "obedineniArabskiEmirstva" onclick = "answer()">96 </div>
<audio id = "myAudio96">
	<source src="quizz/obedineni arabski emirstva.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "oman" onclick = "answer()">97 </div>
<audio id = "myAudio97">
	<source src="quizz/oman.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "pakistan" onclick = "answer()">98 </div>
<audio id = "myAudio98">
	<source src="quizz/pakistan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "panama" onclick = "answer()">99 </div>
<audio id = "myAudio99">
	<source src="quizz/panama.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "papua" onclick = "answer()">100 </div>
<audio id = "myAudio100">
	<source src="quizz/papua.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "paragvai" onclick = "answer()">101 </div>
<audio id = "myAudio101">
	<source src="quizz/paragvai.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "peru" onclick = "answer()">102 </div>
<audio id = "myAudio102">
	<source src="quizz/peru.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "polsha" onclick = "answer()">103 </div>
<audio id = "myAudio103">
	<source src="quizz/polsha.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "portugaliq" onclick = "answer()">104 </div>
<audio id = "myAudio104">
	<source src="quizz/portugaliq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "ruanda" onclick = "answer()">105 </div>
<audio id = "myAudio105">
	<source src="quizz/ruanda.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "rumaniq" onclick = "answer()">106 </div>
<audio id = "myAudio106">
	<source src="quizz/rumaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "rusiq" onclick = "answer()">107 </div>
<audio id = "myAudio107">
	<source src="quizz/rusiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "sauditskaArabiq" onclick = "answer()">108 </div>
<audio id = "myAudio108">
	<source src="quizz/sauditska arabiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "sasht" onclick = "answer()">109 </div>
<audio id = "myAudio109">
	<source src="quizz/sasht.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "sasht1" onclick = "answer()">109 </div>
<audio id = "myAudio109">
	<source src="quizz/sasht.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "svazilend" onclick = "answer()">110 </div>
<audio id = "myAudio110">
	<source src="quizz/svazilend.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "severnaKoreq" onclick = "answer()">111 </div>
<audio id = "myAudio111">
	<source src="quizz/severna koreq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "senegal" onclick = "answer()">112 </div>
<audio id = "myAudio112">
	<source src="quizz/senegal.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "sieraLeone" onclick = "answer()">113 </div>
<audio id = "myAudio113">
	<source src="quizz/siera leone.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "siriq" onclick = "answer()">114 </div>
<audio id = "myAudio114">
	<source src="quizz/siriq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "slovakiq" onclick = "answer()">115 </div>
<audio id = "myAudio115">
	<source src="quizz/slovakiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "sloveniq" onclick = "answer()">116 </div>
<audio id = "myAudio116">
	<source src="quizz/sloveniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "somaniq" onclick = "answer()">117 </div>
<audio id = "myAudio117">
	<source src="quizz/somaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "sudan" onclick = "answer()">118 </div>
<audio id = "myAudio118">
	<source src="quizz/sudan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "surinam" onclick = "answer()">119 </div>
<audio id = "myAudio119">
	<source src="quizz/surinam.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "surbiq" onclick = "answer()">120 </div>
<audio id = "myAudio120">
	<source src="quizz/surbiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "tadjikistan" onclick = "answer()">121 </div>
<audio id = "myAudio121">
	<source src="quizz/tadjikistan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "tailand" onclick = "answer()">122 </div>
<audio id = "myAudio122">
	<source src="quizz/tailand.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "tanzaniq" onclick = "answer()">123 </div>
<audio id = "myAudio123">
	<source src="quizz/tanzaniq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "togo" onclick = "answer()">124 </div>
<audio id = "myAudio124">
	<source src="quizz/togo.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "tunis" onclick = "answer()">125 </div>
<audio id = "myAudio125">
	<source src="quizz/tunis.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "turkmenistan" onclick = "answer()">126  </div>
<audio id = "myAudio126">
	<source src="quizz/turkmenistan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "turciq" onclick = "answer()">127  </div>
<audio id = "myAudio127">
	<source src="quizz/turciq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "uganda" onclick = "answer()">128  </div>
<audio id = "myAudio128">
	<source src="quizz/uganda.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "uzbekistan" onclick = "answer()">129  </div>
<audio id = "myAudio129">
	<source src="quizz/uzbekistan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "ukraina" onclick = "answer()">130  </div>
<audio id = "myAudio130">
	<source src="quizz/ukraina.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "ungariq" onclick = "answer()">131  </div>
<audio id = "myAudio131">
	<source src="quizz/ungariq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "urugvai" onclick = "answer()">132  </div>
<audio id = "myAudio132">
	<source src="quizz/urugvai.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "filipini" onclick = "answer()">133  </div>
<audio id = "myAudio133">
	<source src="quizz/filipini.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "filipini1" onclick = "answer()">133  </div>
<audio id = "myAudio133">
	<source src="quizz/filipini.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "finlandiq" onclick = "answer()">134  </div>
<audio id = "myAudio134">
	<source src="quizz/finlandiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "franciq" onclick = "answer()">135  </div>
<audio id = "myAudio135">
	<source src="quizz/franciq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "haiti" onclick = "answer()">136  </div>
<audio id = "myAudio136">
	<source src="quizz/haiti.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "honduras" onclick = "answer()">137  </div>
<audio id = "myAudio137">
	<source src="quizz/honduras.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "hurvatiq" onclick = "answer()">138  </div>
<audio id = "myAudio138">
	<source src="quizz/hurvatiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "centralnoAfrikanskaRepublika" onclick = "answer()">139  </div>
<audio id = "myAudio139">
	<source src="quizz/centralno afrikanska republika.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "chad" onclick = "answer()">140  </div>
<audio id = "myAudio140">
	<source src="quizz/chad.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "chernaGora" onclick = "answer()">141  </div>
<audio id = "myAudio141">
	<source src="quizz/cherna gora.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "chehiq" onclick = "answer()">142  </div>
<audio id = "myAudio142">
	<source src="quizz/chehiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "chili" onclick = "answer()">143  </div>
<audio id = "myAudio143">
	<source src="quizz/chili.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "shveicariq" onclick = "answer()">144  </div>
<audio id = "myAudio144">
	<source src="quizz/shveicariq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "shveciq" onclick = "answer()">145  </div>
<audio id = "myAudio145">
	<source src="quizz/shveciq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "shriLanka" onclick = "answer()">146  </div>
<audio id = "myAudio146">
	<source src="quizz/shri lanka.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "ioar" onclick = "answer()">147  </div>
<audio id = "myAudio147">
	<source src="quizz/ioar.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "iojnaKoreq" onclick = "answer()">148  </div>
<audio id = "myAudio148">
	<source src="quizz/iojna koreq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "iojenSudan" onclick = "answer()">149  </div>
<audio id = "myAudio149">
	<source src="quizz/iojen sudan.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<div class = "qponiq" onclick = "answer()">150  </div>
<audio id = "myAudio150">
	<source src="quizz/qponiq.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<audio id = "correct">
	<source src="answers/pravilno.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

<audio id = "incorrect">
	<source src="answers/ne pravilno.mp3" type="audio/mpeg">
	Your browser does not support HTML5 video.
</audio>

 <img src="Blank_World_Map_2022.png" alt = "slow PC" class = "dragme">
   
</div> 

</form>
<!--	krai na id root	-->

<div id = "darkBackground"></div>

<script src = "quizz.js" charset="utf-8"></script>

</body>
</html>