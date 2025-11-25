function nex() {
    if (win == 0) {
        start = 0;
        for (let i = 0; i < bor.length; i++) {
            bor[i].style.borderStyle = "hidden";
        }
        for (i = 0; i < hin.length; i++) {
            hin[i].style.display = 'none';
        }
        for (let i = 0; i < finb.length; i++) {
            finb[i].style.display = 'none';
        }
        document.getElementById('main').style.display = 'block';
        document.getElementById('mass').style.display = 'none';
        // document.getElementById('finish').style.display = 'none';
        document.getElementById('im').src = 'next.jpg';
        document.getElementById("level-name").classList.remove("horizTranslate");
        document.getElementById("wrapper1").classList.remove("horizTranslater");
        // document.getElementById("div-5").classList.remove("up-down");
        // document.getElementById("div-6").classList.remove("left-right");
        tens = 0;
        seconds = 0;
        document.getElementById('seconds').innerHTML = "0" + 0;
        document.getElementById('tens').innerHTML = "0" + 0;
    }
    else {
        location.replace("http://localhost/game/ga/level14.php");
        start = 0;
    }
}

function ShowM() {
    document.getElementById('loader').style.display = 'none';
    document.getElementById('main').style.display = 'block';
}
function finish1() {
    start = 0;
    win = 1;
    clearInterval(Interval);
    document.getElementById('masss').innerText = 'Smart';
    document.getElementById('main').style.display = 'none';
    document.getElementById('mass').style.display = 'block';
    document.getElementById('reload').style.opacity = 100;
    document.getElementById("level-name").classList.add("horizTranslate");
    document.getElementById("wrapper1").classList.add("horizTranslater");
    // document.getElementById("div-5").classList.remove("up-down");
    // document.getElementById("div-6").classList.remove("left-right");
    // document.getElementById("au").src = "music/au-start.mp3";
    // document.getElementById("au").play();
    for (let i = 0; i < finb.length; i++) {
        finb[i].style.display = 'none';
    }
}
// game ke liye script or funktions
var arrr = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
const compare = 19;
var logi = 0;
var turm = 0;

function finishbu1() {
    turm++;
    logi = logi + arrr[turm];
    document.getElementById('turm').innerHTML = turm;
    if (compare == logi) {
        finish1();
    }
    else { }
}
function finishbu2() {
    turm++;
    document.getElementById('turm').innerHTML = turm;
}

function reset13() {
    logi = 0;
    turm = 0;
    // alert(logi+"."+turm)
    window.addEventListener("contextmenu", e => e.preventDefault());
    document.getElementById('turm').innerHTML = turm;
}

var start = 0;
var s = 0;
var win;
var seconds = 0;
var tens = 0;
var aTens = document.getElementById("tens")
var aSeconds = document.getElementById("seconds")
var buttonStart = document.getElementById('butt');
var Interval;
const bor = document.getElementsByClassName('gover');
const hin = document.getElementsByClassName('hin');
const finb = document.getElementsByClassName('finbu');
function gameOver() {
    if (start == 0) { }
    else {
        clearInterval(Interval);
        document.getElementById('main').style.display = 'none';
        document.getElementById('mass').style.display = 'block';
        document.getElementById('masss').innerText = 'Game Over';
        document.getElementById('reload').style.opacity = 0;
        document.getElementById('im').src = 'reload.jpg';
        document.getElementById("level-name").classList.add("horizTranslate");
        document.getElementById("wrapper1").classList.add("horizTranslater");
        // document.getElementById("div-5").classList.remove("up-down");
        // document.getElementById("div-6").classList.remove("left-right");
        // document.getElementById("au").src = "music/au-start.mp3";
        // document.getElementById("au").play();
        start = 0;
        for (let i = 0; i < finb.length; i++) {
            finb[i].style.display = 'none';
        }
    }
}
function butt1() {
    win = 0;
    start = 1;
    let bor = document.getElementsByClassName('gover');
    for (let i = 0; i < bor.length; i++) {
        bor[i].style.borderStyle = "solid";
    }
    for (i = 0; i < hin.length; i++) {
        hin[i].style.display = 'block';
    }
    for (let i = 0; i < finb.length; i++) {
        finb[i].style.display = 'block';
    }
    // document.getElementById('finish').style.display = 'block';
    // document.getElementById("div-5").classList.add("up-down");
    // document.getElementById("div-6").classList.add("left-right");
    // document.getElementById("au").src = "music/au-start.mp3";
    // document.getElementById("au").play();
    reset13();
}

//massage wala
function pre() {
    alert('pre');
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
            hin[i].style.display = 'none';
        }
        for (let i = 0; i < finb.length; i++) {
            finb[i].style.display = 'none';
        }
        document.getElementById('main').style.display = 'block';
        document.getElementById('mass').style.display = 'none';
        // document.getElementById('finish').style.display = 'none';
        document.getElementById('im').src = 'next.jpg';
        document.getElementById("level-name").classList.remove("horizTranslate");
        document.getElementById("wrapper1").classList.remove("horizTranslater");
        // document.getElementById("div-5").classList.remove("up-down");
        // document.getElementById("div-6").classList.remove("left-right");
        document.getElementById('seconds').innerHTML = "0" + 0;
        document.getElementById('tens').innerHTML = "0" + 0;
        // document.getElementById("au").src = "music/au-start.mp3";
        // document.getElementById("au").play();
    }
    else {

    }
}


window.onload = function () {
    // document.getElementById("au").src = "music/au-start.mp3";
    // document.getElementById("au").play();
    var seconds = 0;
    var tens = 0;
    var appendTens = document.getElementById("tens")
    var appendSeconds = document.getElementById("seconds")
    var buttonStart = document.getElementById('butt');
    // var buttonStop = document.getElementById('button-stop');
    // var buttonReset = document.getElementById('button-reset');
    // var Interval;

    buttonStart.onclick = function () {

        seconds = 0;
        tens = 0;
        clearInterval(Interval);
        Interval = setInterval(startTimer, 10);
    }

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


}