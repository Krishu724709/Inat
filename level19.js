function nex() {
  if (win == 0) {
    start = 0;
    for (let i = 0; i < bor.length; i++) {
      bor[i].style.borderStyle = "hidden";
    }
    for (i = 0; i < arro.length; i++) {
      arro[i].style.background = "#acff2f11";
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
    tens = 0;
    seconds = 0;
    document.getElementById("seconds").innerHTML = "0" + 0;
    document.getElementById("tens").innerHTML = "0" + 0;
  } else {
    location.replace("http://localhost/game/ga/cong.php");
    start = 0;
  }
}

function ShowM() {
  document.getElementById("loader").style.display = "none";
  document.getElementById("main").style.display = "block";
}

// level ke liye script level ke liye script level ke liye script level ke liye script level ke liye script level ke liye script level ke liye script level ke liye script level ke liye script

document.addEventListener("DOMContentLoaded", () => {
  document.querySelector("body").addEventListener("mousemove", rotation);

  function rotation() {
    let arw = document.querySelectorAll(".arrow");

    arw.forEach(function (arw) {
      let x = arw.getBoundingClientRect().left + arw.clientWidth / 2;
      let y = arw.getBoundingClientRect().top + arw.clientHeight / 2;
      let radian = Math.atan2(event.pageX - x, event.pageY - y);
      let rot = radian * (-180 / Math.PI) - 1 + 270;

      arw.style.transform = "rotate(" + rot + "deg)";
    });
  }
});

function finish1() {
  clearInterval(Interval);
  start = 0;
  win = 1;
  document.getElementById("masss").innerText = "You Won";
  document.getElementById("main").style.display = "none";
  document.getElementById("mass").style.display = "block";
  document.getElementById("reload").style.opacity = 100;
  document.getElementById("level-name").classList.add("horizTranslate");
  document.getElementById("wrapper1").classList.add("horizTranslater");

  for (i = 0; i < arro.length; i++) {
    arro[i].style.background = "#acff2f11";
  }
  document.getElementById("main").style.cursor = "auto";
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
const arro = document.getElementsByClassName("arrow");
// const body = document.getElementsByTagName("BODY")[0];
// const main2 = document.getElementById("main");
function gameOver() {
  if (start == 0) {
  } else {
    clearInterval(Interval);
    document.getElementById("main").style.display = "none";
    document.getElementById("mass").style.display = "block";
    document.getElementById("masss").innerText = "Game Over";
    document.getElementById("reload").style.opacity = 0;
    document.getElementById("level-name").classList.add("horizTranslate");
    document.getElementById("wrapper1").classList.add("horizTranslater");
    document.getElementById("im").src = "reload.jpg";
    start = 0;

    for (i = 0; i < arro.length; i++) {
      arro[i].style.background = "#acff2f11";
    }
    document.getElementById("main").style.cursor = "auto";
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
  for (i = 0; i < arro.length; i++) {
    arro[i].style.background = "#adff2f";
  }
  document.getElementById("finish").style.display = "block";
  // body.style.cursor = "none";
  // main2.style.cursor = "none";
  document.getElementById("main").style.cursor = "none";
}

//massage wala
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

    for (i = 0; i < arro.length; i++) {
      arro[i].style.background = "#acff2f11";
    }
    document.getElementById("main").style.display = "block";
    document.getElementById("mass").style.display = "none";
    document.getElementById("finish").style.display = "none";
    document.getElementById("im").src = "next.jpg";
    document.getElementById("level-name").classList.remove("horizTranslate");
    document.getElementById("wrapper1").classList.remove("horizTranslater");
    document.getElementById("seconds").innerHTML = "0" + 0;
    document.getElementById("tens").innerHTML = "0" + 0;
  } else {
  }
}

window.onload = function () {
  var seconds = 0;
  var tens = 0;
  var appendTens = document.getElementById("tens");
  var appendSeconds = document.getElementById("seconds");
  var buttonStart = document.getElementById("butt");
  // var buttonStop = document.getElementById('button-stop');
  // var buttonReset = document.getElementById('button-reset');
  // var Interval;

  buttonStart.onclick = function () {
    seconds = 0;
    tens = 0;
    clearInterval(Interval);
    Interval = setInterval(startTimer, 10);
  };

  function startTimer() {
    tens++;

    if (tens <= 9) {
      appendTens.innerHTML = "0" + tens;
    }

    if (tens > 9) {
      appendTens.innerHTML = tens;
    }

    if (tens > 99) {
      console.log("seconds");
      seconds++;
      appendSeconds.innerHTML = "0" + seconds;
      tens = 0;
      appendTens.innerHTML = "0" + 0;
    }

    if (seconds > 9) {
      appendSeconds.innerHTML = seconds;
    }
  }
};
