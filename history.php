<?php
session_start();
require_once('dbconfig/config.php');
// pyrvo vkluchvame template engine-a v koda
require_once('./modules/template.php');

// zadavame pytia do direktoriata s HTML shabloni
$path = './templates/';

// syzdawame instakcia na klasa
$tpl = new Template($path);

// Check if the username is set in the session
if (!isset($_SESSION['username'])) {
    die('Username not set in session.');
}

// zadavame hosta, potrebitelsko ime i parolata
$host = '127.0.0.1';
$user = 'root';
$password = null;
$db_name = 'kproject';
// vyvedete korektnite danni v zavisimost ot rabotnoto miasto kydeto ste sednali

// vryzvame se kym SUBD
$DBH = new mysqli($host, $user, $password, $db_name);
if ($DBH->connect_errno) {
	// ako vyznikne greshka izvejdame syobshtenieto koeto vryshta mysql
	print $DBH->connect_error;
	exit;
}

$DBH->query("SET NAMES utf8");
//$DBH->query("SET NAMES utf8mb4");
// tuk pishem zaiavkata

/*
$zaqvka = 'SELECT students.FN, students.firstName, students.lastName, courses.name
FROM students
JOIN courses ON students.courseId = courses.id
WHERE courses.id = ?';
*/
$zaqvka = 'SELECT score, maxScore, date FROM results WHERE userName = ? ORDER BY date DESC';

	
			
$result = null;
if ($stmt = $DBH->prepare($zaqvka)) {
	if (!$stmt->bind_param('s', $_SESSION['username'])) {
		print $DBH->error;
		printf("Binding parameters failed: %s\n", $stmt->error);
		exit; 
	}		
			
	// Изпълнява се заявката.
	if (!$stmt->execute()) {
		// Ако заявката не може да се изпълни се извежда 
		// съобщение за грешка и се прекратява 
		// изпълнението на програмата.
		print $DBH->error;
		exit; 
	}

	if (!$result = $stmt->get_result()) {
		print $DBH->error;
		exit; 
	}
}


// tuk izvlichame vseki zapis ot rezultata 
// prehvyrliame dannite kym modula za upravlenie na potrebitelskia i-face
// toi zamestva etiketite v _table_row.html s korektnata informacia
// i wryshta obrabotelia HTML kod na reda
// tozi kod go syhraniavame vyv vremenna promenliva, narechena $temp 
$temp = '';
while ($row = $result->fetch_assoc()) {
	// zamenia etiketyt ime s konkretnoto ime na speciualnost
	$tpl->set('score', $row['score']);
	// zamenia etiketyt broi s konkretnia broi studenti, obuchavashti se v tazi specialnost
	$tpl->set('maxScore', $row['maxScore']);
	$tpl->set('date', $row['date']);
	// obrabotva i izvlicha obrabotenia HTML kod za tekushtia red
	$temp = $temp . $tpl->fetch('_table_row.html');
}

// tuk veche redovete sa izgenerirani i sega triabva
// mnojestvoto redove da go vmyknem v HTML koda na _main_template.html
$tpl->set('rezultat', $temp);
// s gornia red kazvame che etiketyt "specialnosti" v _main_template.html
// triabva da se zameni s generirania HTML kod za specialnostite

$result->free();
$DBH->close();

// izvlichame sydyrjanieto na _main_template.html 
// i zameniame etiketa specialnosti
// s generiranite redove v tablicata

print $tpl->fetch('_main_template.html');

// i tova e :)

?>