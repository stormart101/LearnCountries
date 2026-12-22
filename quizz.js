function promqna(){
	document.getElementById("quizz").style.backgroundColor = "blue";
	document.getElementById("quizz").style.color = "yellow";
}
function izlizane(){
	document.getElementById("quizz").style.backgroundColor = "";
	document.getElementById("quizz").style.color = "";
}
function promqna1(){
	document.getElementById("repeat").style.backgroundColor = "blue";
	document.getElementById("repeat").style.color = "yellow";
}
function izlizane1(){
	document.getElementById("repeat").style.backgroundColor = "";
	document.getElementById("repeat").style.color = "";
}

function promqna3(){
	document.getElementById("logout").style.backgroundColor = "blue";
	document.getElementById("logout").style.color = "yellow";
}
function izlizane3(){
	document.getElementById("logout").style.backgroundColor = "";
	document.getElementById("logout").style.color = "";
}

var mouseMoved = false; // Flag to track mouse movement
	
var zoomLevel = 1;
var zoomContainer = document.getElementById("root");
var isDragging = false;
var lastX = 0;
var lastY = 0;
var startX = 0;
var startY = 0;

var zoomLevel;

function handleZoom(event) {
  event.preventDefault();
  var scaleDelta = 0.1;
  var zoomDirection = event.deltaY > 0 ? -1 : 1;
  zoomLevel += zoomDirection * scaleDelta;
  if (zoomLevel < 0.8) {
    zoomLevel = 0.8;
  }
  if (stopStartDrag){
    zoomLevel = 1;
  }
  if (zoomLevel > 1) {
    document.getElementById("root").style.marginTop = '5vh';
  }
  
  zoomContainer.style.transform = "scale(" + zoomLevel + ")";
}
document.addEventListener("wheel", handleZoom);


	var drag = false;
  var stopStartDrag = false;
  let dragSpeed = 0.0521;
  var targ = document.getElementById('root');
	
	function startDrag(e) {
  if (!drag) {
  // determine event object
    if (!e) {
      var e = window;
    }
    var target = e.target || e.srcElement;
    if (target.tagName.toLowerCase() === 'input') {
      return;
    }
    if (e.preventDefault) e.preventDefault();
	// IE uses srcElement, others use target
    if (targ.className != 'dragme') { return };
	// calculate event X, Y coordinates
    offsetX = e.clientX;
    offsetY = e.clientY;
	// assign default values for top and left properties
    if (!targ.style.left) { targ.style.left = '0px' };
    if (!targ.style.top) { targ.style.top = '0px' };
	// calculate integer values for top and left 
    // properties
    coordX = parseInt(targ.style.left);
    coordY = parseInt(targ.style.top);
    drag = true;
  }
  return false;
}

  function dragDiv(e) {
    if (!drag) {return};
     // move div element
    mouseMoved = true;
    targ.style.left=coordX + (e.clientX-offsetX) * dragSpeed + 'vw';
    targ.style.top=coordY + (e.clientY-offsetY) * dragSpeed + 'vw';
    console.log(zoomLevel);
    console.log("X Coordinate:",  targ.style.left);
    console.log("Y Coordinate:",  targ.style.top);
    zoomContainer.style.transform = "scale(" + zoomLevel + ")";
    return false;
  }
  function stopDrag() {
    drag = false;
  }
  window.onload = function() {
//  document.onmousedown = startDrag;
    document.onmousedown = function(event) {
      // Only start drag if drag is not disabled
      if (!stopStartDrag) {
          mouseMoved = false;
          startDrag(event);
      }
    };
    document.onmouseup = stopDrag;
    document.onmousemove=dragDiv;
  }


  function preventClick(){
    var otzad = document.getElementById("darkBackground").classList;
    otzad.add("backgroundNoCountry");
    targ.style.left = '0px'
    targ.style.top = '0px'
    zoomLevel = 1;
    zoomContainer.style.transform = "scale(" + zoomLevel + ")";
    stopStartDrag = true;
    handleZoom(event)
  }

  function afterTwoSeconds(){
    var otzad = document.getElementById("darkBackground").classList;
    otzad.remove("backgroundNoCountry");
    stopStartDrag = false;
  }




//--------------------------------------------------------------------------------------------

let randomNumber = 0;
	let number = 0;
	let points = 0;
	let counter = 0; // count answers
	let questCounter = 0;
	var rapid = false;
	var flag = false; // гарантира че няма да се отговори на въпрос преди да бъде зададен
	let audioElement = null;
	const dontRepeatQuest = [];
	var intervalId 

	//var secondClick = false;
	//var duration = 1000;

	let logoutHide =document.getElementById("logout");
	let correct = document.getElementById("correct");
	let incorrect = document.getElementById("incorrect");

	document.getElementById("repeat").disabled = true;
	document.getElementById("repeat").onmouseover = null;

async function insertData() {
	try {
        // Make an AJAX request to the server-side PHP file
        const response = await fetch('insertData.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `points=${points}`, // Send points to the server
        });

        // Check if the insertion was successful
        if (response.ok) {
            console.log('Data inserted successfully');
        } else {
            console.error('Error inserting data');
        }
    } catch (error) {
        console.error('Error inserting data:', error);
    }
}

	function cherenEkran(){
		// Call the function immediately
		preventClick();
    	// Call the function every 10 milliseconds for 1.5 seconds
    	intervalId = setInterval(preventClick, 10);

    	// Stop calling the function after 1.5 seconds
    	setTimeout(function() {
        	clearInterval(intervalId);
        	afterTwoSeconds();
    	}, 1500);
	}

	function quest() {
		
		if(counter == 0){
			cherenEkran();
		}

		document.getElementById("quizz").style.cursor = "not-allowed";
		document.getElementById("repeat").disabled = false;
		document.getElementById("repeat").onmouseover = promqna1;
		document.getElementById("repeat").onmouseout = izlizane1;
		document.getElementById("repeat").style.cursor = "pointer";
		document.getElementById("quizz").disabled = true;
		document.getElementById("quizz").onmouseover = null;

		logoutHide.classList.add('hide');

		// set flag to be true
		flag = true;
		rapid = false;
        // Generate a new random number between 1 and 150
        randomNumber = Math.floor(Math.random() * 150) + 1;
		// prevent repeating question
		for (let i = 0; i < dontRepeatQuest.length; i++) { 
			if(dontRepeatQuest.length == 10){
				return;
			}
 			if(dontRepeatQuest[i] == randomNumber) {
				quest();
				return;
   			}
		}
        // Play the appropriate audio based on the random number
        audioElement = document.getElementById("myAudio" + randomNumber);
     
            audioElement.play();
        
		dontRepeatQuest[questCounter] = randomNumber;
		questCounter++
		var questNumber = document.getElementById("questNumber");
		
		questNumber.innerHTML = "въпрос " + questCounter + " от 10";
	} 
/*
	function debounce(func, delay) {
    let timeout;
    return function(...args) {
        	clearTimeout(timeout);
       		timeout = setTimeout(() => func.apply(this, args), delay);
    	};
	}
*/
	function answer(){
		// check if the flag is false, or mouseMoved is true or rapid is true
		if(!flag || mouseMoved || rapid){
			return;
		}

	//	rapid = false;
	//	setTimeout(function() {	preventRapidAnswer();}, 4000);
		
		if(counter == 10){
			
			alert("имате " + points + " точки");
			return;
		}
		// Get the number inside the clicked div
		number = parseInt(event.target.innerHTML);
		if(number == randomNumber){
			correct.play();
			points++;
			counter++;
		}
		else{
			incorrect.play();
			counter++;
		}
		if(counter < 10){
			setTimeout(function(){cherenEkran();},10);
			setTimeout(function() {quest();}, 1500);
			setTimeout(function(){afterTwoSeconds();},3000)
		}
		else {
			alert("имате " + points + " точки");
			insertData();
			setTimeout(function() {	begining();}, 10);
		}
	}

	//започване на нова викторина след приключването на предишна
	function begining(){
		logoutHide.classList.remove('hide');
		document.getElementById("quizz").style.cursor = "pointer";
		document.getElementById("repeat").disabled = true;
		document.getElementById("repeat").onmouseover = null;
		document.getElementById("repeat").onmouseout = null;
		document.getElementById("repeat").style.cursor = "not-allowed";
		document.getElementById("quizz").disabled = false;
		document.getElementById("quizz").onmouseover = promqna;
		questNumber.innerHTML = "";
		questCounter = 0;
		flag = false;
		counter = 0;
		points = 0;
		dontRepeatQuest.length = 0;
	}

	function repeatAudio(){
        audioElement.play();
		targ.style.left = '0px'
		targ.style.top = '0px'
	}
/*
	function preventRapidAnswer(){
		rapid = true
	}
*/
  

 