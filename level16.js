function nex() {
    if (win == 0) {
        start = 0;
        for (let i = 0; i < bor.length; i++) {
            bor[i].style.borderStyle = "hidden";
        }
        document.getElementById('div-b').style.display = 'none';
        document.getElementById('div-h').style.display = 'none';
        document.getElementById('main').style.display = 'block';
        document.getElementById('mass').style.display = 'none';
        document.getElementById('finish').style.opacity = 0;
        document.getElementById('im').src = 'next.jpg';
        document.getElementById("level-name").classList.remove("horizTranslate");
        document.getElementById("wrapper1").classList.remove("horizTranslater");
        document.getElementById("w-div").classList.remove("slide-top");
        tens = 0;
        seconds = 0;
        document.getElementById('seconds').innerHTML = "0" + 0;
        document.getElementById('tens').innerHTML = "0" + 0;
    }
    else {
        location.replace("http://localhost/game/ga/level17.php");
        start = 0;
    }
}


function ShowM() {
    document.getElementById('loader').style.display = 'none';
    document.getElementById('main').style.display = 'block';
}
function finish1() {
    if (start == 1) {
        clearInterval(Interval);
        start = 0;
        win = 1;
        document.getElementById('masss').innerText = 'You Won';
        document.getElementById('main').style.display = 'none';
        document.getElementById('mass').style.display = 'block';
        document.getElementById('reload').style.opacity = 100;
        document.getElementById("level-name").classList.add("horizTranslate");
        document.getElementById("wrapper1").classList.add("horizTranslater");
    }
    else { }
}
// level ke liye script  document.getElementById("do").style.background="green";
var com = [1, 13, 34, 56, 78, 89, 4, 46];
var t = 0, u = 0, l = 0, r = 0, d = 0, res = 0;
function up() {
    switch (u) {
        case 0: {
            if (t == 3) {
                document.getElementById("up").style.background = "yellow";
                t++;
                u++;
            }
            else {
                red();
            }

            break;
        }
        case 1: {
            if (t == 6) {
                document.getElementById("up").style.background = "green";
                t++;
                u++;
            }
            else {
                red();
            }

            break;
        }
    }
}
var sh = 1;
function showHint() {
    window.addEventListener("contextmenu", e => e.preventDefault());
    if (sh == 1) {
        sh = 0;
        document.getElementById('div-h').innerHTML = 1 + " => Left";
        setTimeout(() => {
            document.getElementById('div-h').innerHTML = 2 + " => Right";
        }
            , 2500)
        setTimeout(() => {
            document.getElementById('div-h').innerHTML = 3 + " => Left";
        }
            , 4000)
        setTimeout(() => {
            document.getElementById('div-h').innerHTML = 4 + " => Up";
        }
            , 5500)
        setTimeout(() => {
            document.getElementById('div-h').innerHTML = 5 + " => Down";
        }
            , 7000)
        setTimeout(() => {
            document.getElementById('div-h').innerHTML = 6 + " => Right";
        }
            , 8500)
        setTimeout(() => {
            document.getElementById('div-h').innerHTML = 7 + " => Up";
        }
            , 10000)
        setTimeout(() => {
            document.getElementById('div-h').innerHTML = 8 + " => Down";
            sh = 1;
        }
            , 11500)
    }
}
function left() {
    switch (l) {
        case 0: {
            if (t == 0) {
                document.getElementById("le").style.background = "yellow";
                t++;
                l++;
            }
            else {
                red();
            }

            break;
        }
        case 1: {
            if (t == 2) {
                document.getElementById("le").style.background = "green";
                t++;
                l++;
            }
            else {
                red();
            }

            break;
        }
    }
}
function right() {
    switch (r) {
        case 0: {
            if (t == 1) {
                document.getElementById("ri").style.background = "yellow";
                t++;
                r++;
            }
            else {
                red();
            }

            break;
        }
        case 1: {
            if (t == 5) {
                document.getElementById("ri").style.background = "green";
                t++;
                r++;
            }
            else {
                red();
            }

            break;
        }
    }
}
function down() {
    switch (d) {
        case 0: {
            if (t == 4) {
                document.getElementById("do").style.background = "yellow";
                t++;
                d++;
            }
            else {
                red();
            }

            break;
        }
        case 1: {
            if (t == 7) {
                document.getElementById("do").style.background = "green";
                t = 0, u = 0, l = 0, r = 0, d = 0;
                document.getElementById("w-div").classList.add("slide-top");
            }
            else {
                red();
            }

            break;
        }
    }
}

function red() {
    t = 0, u = 0, l = 0, r = 0, d = 0;
    document.getElementById("up").style.background = "red";
    document.getElementById("le").style.background = "red";
    document.getElementById("ri").style.background = "red";
    document.getElementById("do").style.background = "red";
    document.getElementById("w-div").classList.remove("slide-top");
}
function green() {
    t = 0, u = 0, l = 0, r = 0, d = 0;
    document.getElementById("up").style.background = "rgb(153 25 112)";
    document.getElementById("le").style.background = "rgb(153 25 112)";
    document.getElementById("ri").style.background = "rgb(153 25 112)";
    document.getElementById("do").style.background = "rgb(153 25 112)";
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
        document.getElementById("w-div").classList.remove("slide-top");
        document.getElementById('im').src = 'reload.jpg';
        start = 0;
    }
}
function butt1() {
    win = 0;
    start = 1;
    green();
    showHint();
    let bor = document.getElementsByClassName('gover');
    for (let i = 0; i < bor.length; i++) {
        bor[i].style.borderStyle = "solid";
    }
    for (i = 0; i < hin.length; i++) {
        hin[i].style.display = 'block';
    }
    document.getElementById('finish').style.opacity = 1;
    document.getElementById('div-b').style.display = 'block';
    document.getElementById('div-h').style.display = 'block';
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
        document.getElementById('div-b').style.display = 'none';
        document.getElementById('div-h').style.display = 'none';
        document.getElementById('main').style.display = 'block';
        document.getElementById('mass').style.display = 'none';
        document.getElementById('finish').style.opacity = 0;
        document.getElementById('im').src = 'next.jpg';
        document.getElementById("level-name").classList.remove("horizTranslate");
        document.getElementById("wrapper1").classList.remove("horizTranslater");
        document.getElementById("w-div").classList.remove("slide-top");
        document.getElementById('seconds').innerHTML = "0" + 0;
        document.getElementById('tens').innerHTML = "0" + 0;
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

// hint wala hint wala hint wala hint wala hint wala hint wala hint wala hint wala hint wala

var ccuu = document.querySelectorAll('*');
var ccll = ccuu.length;

const classNameToAdd = 'black_white';
function chang() {// Loop through each element and add the class
    ccuu.forEach(element => {
        element.classList.add(classNameToAdd);
    });
}