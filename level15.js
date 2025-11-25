function nex() {
    if (win == 0) {
        start = 0;
        for (let i = 0; i < bor.length; i++) {
            bor[i].style.borderStyle = "hidden";
        }
        document.getElementById('main').style.display = 'block';
        document.getElementById('mass').style.display = 'none';
        document.getElementById('finish').style.display = 'none';
        document.getElementById('im').src = 'next.jpg';
        document.getElementById("level-name").classList.remove("horizTranslate");
        document.getElementById("wrapper1").classList.remove("horizTranslater");
        tens = 0;
        seconds = 0;
        document.getElementById('seconds').innerHTML = "0" + 0;
        document.getElementById('tens').innerHTML = "0" + 0;
        document.getElementById('bboxx').style.display = 'block';
        document.getElementById('div-12').innerText = "";
        document.getElementById('div-21').innerText = "";
        document.getElementById('div-23').innerText = "";
        document.getElementById('div-32').innerText = "";
    }
    else {
        location.replace("http://localhost/game/ga/level16.php");
        start = 0;
    }
}


function finish1() {
    clearInterval(Interval);
    start = 0;
    win = 1;
    document.getElementById('masss').innerText = 'You Won';
    document.getElementById('main').style.display = 'none';
    document.getElementById('mass').style.display = 'block';
    document.getElementById('reload').style.opacity = 100;
    document.getElementById("level-name").classList.add("horizTranslate");
    document.getElementById("wrapper1").classList.add("horizTranslater");
    document.getElementById('bboxx').style.display = 'none';
    document.getElementById('div-12').innerText = "";
    document.getElementById('div-21').innerText = "";
    document.getElementById('div-23').innerText = "";
    document.getElementById('div-32').innerText = "";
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
function gameOver() {
    if (start == 0) { }
    else {
        clearInterval(Interval);
        document.getElementById('main').style.display = 'none';
        document.getElementById('mass').style.display = 'block';
        document.getElementById('masss').innerText = 'Game Over';
        document.getElementById('reload').style.opacity = 0;
        document.getElementById("level-name").classList.add("horizTranslate");
        document.getElementById("wrapper1").classList.add("horizTranslater");
        document.getElementById('im').src = 'reload.jpg';
        document.getElementById('bboxx').style.display = 'none';
        document.getElementById('div-12').innerText = "";
        document.getElementById('div-21').innerText = "";
        document.getElementById('div-23').innerText = "";
        document.getElementById('div-32').innerText = "";
        start = 0;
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
    document.getElementById('finish').style.display = 'block';
    document.getElementById('div-12').innerText = "U";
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
        document.getElementById('main').style.display = 'block';
        document.getElementById('mass').style.display = 'none';
        document.getElementById('finish').style.display = 'none';
        document.getElementById('im').src = 'next.jpg';
        document.getElementById("level-name").classList.remove("horizTranslate");
        document.getElementById("wrapper1").classList.remove("horizTranslater");
        document.getElementById('seconds').innerHTML = "0" + 0;
        document.getElementById('tens').innerHTML = "0" + 0;
        document.getElementById('bboxx').style.display = 'block';
        document.getElementById('div-12').innerText = "";
        document.getElementById('div-21').innerText = "";
        document.getElementById('div-23').innerText = "";
        document.getElementById('div-32').innerText = "";
    }
    else {

    }
}

window.onload = function () {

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


// level ke liye js

function ShowM() {
    document.getElementById('loader').style.display = 'none';
    document.getElementById('main').style.display = 'block';
    document.getElementById('bboxx').style.display = 'block';

}
function gameOver1(qw) {
    if (start == 1) {
        if (qw == 'U') {
            document.getElementById('div-12').innerText = qw;
            document.getElementById('div-21').innerText = "";
            document.getElementById('div-23').innerText = "";
            document.getElementById('div-32').innerText = "";
        }
        if (qw == 'L') {
            document.getElementById('div-12').innerText = "";
            document.getElementById('div-21').innerText = qw;
            document.getElementById('div-23').innerText = "";
            document.getElementById('div-32').innerText = "";
        }
        if (qw == 'R') {
            document.getElementById('div-12').innerText = "";
            document.getElementById('div-21').innerText = "";
            document.getElementById('div-23').innerText = qw;
            document.getElementById('div-32').innerText = "";
        }
        if (qw == 'D') {
            document.getElementById('div-12').innerText = "";
            document.getElementById('div-21').innerText = "";
            document.getElementById('div-23').innerText = "";
            document.getElementById('div-32').innerText = qw;
        }
        if (qw == 'OK') {
            document.getElementById('div-12').innerText = qw;
            document.getElementById('div-21').innerText = qw;
            document.getElementById('div-23').innerText = qw;
            document.getElementById('div-32').innerText = qw;
        }
    }
    else { }
}

// keyboard functions

window.addEventListener('keydown', (e) => {
    console.log("gsdgdfg");
    var keyName = e.key;
    if (keyName == 'h') {
        alert(keyName + " press");
    }
    else {
    }
})