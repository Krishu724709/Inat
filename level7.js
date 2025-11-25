

function nex() {
    if (win == 0) {
        start = 0;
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
        tens = 0;
        seconds = 0;
        document.getElementById('seconds').innerHTML = "0" + 0;
        document.getElementById('tens').innerHTML = "0" + 0;
    }
    else {
        location.replace("http://localhost/game/ga/level8.php");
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
}