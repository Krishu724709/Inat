const gridRows = 100;
const gridCols = 100;

window.onload = function () {
  createGrid(gridRows, gridCols);

  var buttonStart = document.getElementById("butt");
  if (buttonStart) {
    buttonStart.onclick = function () {
      seconds = 0;
      tens = 0;
      clearInterval(Interval);
      Interval = setInterval(startTimer, 10);
    };
  }

  var seconds = 0;
  var tens = 0;
  var appendTens = document.getElementById("tens");
  var appendSeconds = document.getElementById("seconds");
  var Interval;

  function startTimer() {
    tens++;
    if (appendTens) {
      if (tens <= 9) {
        appendTens.innerHTML = "0" + tens;
      }
      if (tens > 9) {
        appendTens.innerHTML = tens;
      }
    }
    if (tens > 99) {
      seconds++;
      if (appendSeconds) {
        appendSeconds.innerHTML = "0" + seconds;
      }
      tens = 0;
      if (appendTens) {
        appendTens.innerHTML = "0" + 0;
      }
    }
    if (seconds > 9) {
      if (appendSeconds) {
        appendSeconds.innerHTML = seconds;
      }
    }
  }
};

function createGrid(rows, cols) {
  const gridContainer = document.getElementById("grid-container");

  gridContainer.innerHTML = "";

  gridContainer.style.setProperty("--grid-rows", rows);
  gridContainer.style.setProperty("--grid-cols", cols);
  gridContainer.style.gridTemplateRows = `repeat(${rows}, 1fr)`;
  gridContainer.style.gridTemplateColumns = `repeat(${cols}, 1fr)`;

  for (let row = 0; row < rows; row++) {
    for (let col = 0; col < cols; col++) {
      const cell = document.createElement("div");
      cell.id = `cell-${row}-${col}`;
      cell.className = `grid-cell row-${row} col-${col}`;
      gridContainer.appendChild(cell);
    }
  }
}

function nex() {
  if (win == 0) {
    start = 0;
    tens = 0;
    seconds = 0;
    for (let i = 0; i < bor.length; i++) {
      bor[i].style.borderStyle = "hidden";
    }
    for (i = 0; i < hin.length; i++) {
      hin[i].style.display = "none";
    }
    document.getElementById("main").style.display = "block";
    document.getElementById("mass").style.display = "none";
    document.getElementById("finish").style.display = "none";
    document.getElementById("im").src = "next.jpg";
    document.getElementById("level-name").classList.remove("horizTranslate");
    document.getElementById("wrapper1").classList.remove("horizTranslater");
    document.getElementById("seconds").innerHTML = "0" + 0;
    document.getElementById("tens").innerHTML = "0" + 0;
    document.getElementById("kri").style.display = "none";
    reset();
  } else {
    location.replace("level19.php");
    start = 0;
  }
}

function finish1() {
  if (start == 0) {
  } else {
    start = 0;
    win = 1;
    clearInterval(Interval);
    document.getElementById("masss").innerText = "YOU WON";
    document.getElementById("main").style.display = "none";
    document.getElementById("mass").style.display = "block";
    document.getElementById("reload").style.opacity = 100;
    document.getElementById("level-name").classList.add("horizTranslate");
    document.getElementById("wrapper1").classList.add("horizTranslater");
    reset();
  }
}

function reset() {
  rotate = false;
  turnr = 0;
  ress = false;
  conr = true;
  document.getElementById("finish").classList.remove("op2");
  document.getElementById("finish").classList.add("op0");
  document.getElementById("emo").classList.remove("remo");
  document.getElementById("gradiText1").classList.remove("rno");
  document.getElementById("no").innerText = "no";
}
var rotate = false;
var ress = false;
var turnr = 0;
var conr = true;
function unLock(x) {
  if (start == 1) {
    if (rotate) {
      if (x == 1) {
        document.getElementById("finish").classList.add("op2");
      } else {
        document.getElementById("finish").classList.remove("op2");
      }
    } else {
      gameOver();
    }
  }
}
function rotaten() {
  if (conr) {
    conr = false;
    setTimeout(confal, 2000);
    if (turnr % 2 == 0) {
      document.getElementById("emo").classList.add("remo");
      document.getElementById("gradiText1").classList.add("rno");
      document.getElementById("hint").classList.add("sca0");
      setTimeout(forHint, 1000);
    } else {
      document.getElementById("gradiText1").classList.remove("rno");
      document.getElementById("emo").classList.remove("remo");
      document.getElementById("finish").style.opacity = 0;
      document.getElementById("hint").classList.add("sca0");
      setTimeout(forHint, 1000);
    }
  }
}
function forHint() {
  if (turnr % 2 == 0) {
    document.getElementById("no").innerText = "On";
    document.getElementById("finish").style.opacity = 0.07;
    rotate = true;
  } else {
    document.getElementById("no").innerText = "no";
    rotate = false;
  }
  document.getElementById("hint").classList.remove("sca0");
  if (ress) {
    turnr++;
  }
}
function confal() {
  conr = true;
}

var start = 0;
var s = 0;
var win;
var seconds = 0;
var tens = 0;
var aTens = document.getElementById("tens");
var aSeconds = document.getElementById("seconds");
var buttonStart = document.getElementById("butt");
var Interval;
const bor = document.getElementsByClassName("gover");
const hin = document.getElementsByClassName("hin");
function gameOver() {
  if (start == 0) {
  } else {
    clearInterval(Interval);
    document.getElementById("main").style.display = "none";
    document.getElementById("mass").style.display = "block";
    document.getElementById("masss").innerText = "Game Over";
    document.getElementById("reload").style.opacity = 0;
    document.getElementById("im").src = "reload.jpg";
    document.getElementById("level-name").classList.add("horizTranslate");
    document.getElementById("wrapper1").classList.add("horizTranslater");
    start = 0;
    reset();
  }
}
function butt1() {
  win = 0;
  start = 1;
  let bor = document.getElementsByClassName("gover");
  for (let i = 0; i < bor.length; i++) {
    bor[i].style.borderStyle = "solid";
  }
  for (i = 0; i < hin.length; i++) {
    hin[i].style.display = "block";
  }
  document.getElementById("finish").style.display = "block";
  document.getElementById("kri").style.display = "block";
  reset();
  ress = true;
  document.getElementById("finish").classList.remove("op0");
  document.getElementById("finish").style.opacity = 0;
}

function pre() {
  alert("pre");
}
function rel() {
  if (win == 1) {
    start = 0;
    tens = 0;
    seconds = 0;
    for (let i = 0; i < bor.length; i++) {
      bor[i].style.borderStyle = "hidden";
    }
    for (i = 0; i < hin.length; i++) {
      hin[i].style.display = "none";
    }
    document.getElementById("main").style.display = "block";
    document.getElementById("mass").style.display = "none";
    document.getElementById("finish").style.display = "none";
    document.getElementById("im").src = "next.jpg";
    document.getElementById("level-name").classList.remove("horizTranslate");
    document.getElementById("wrapper1").classList.remove("horizTranslater");
    document.getElementById("seconds").innerHTML = "0" + 0;
    document.getElementById("tens").innerHTML = "0" + 0;
    document.getElementById("kri").style.display = "none";
    reset();
  } else {
  }
}
