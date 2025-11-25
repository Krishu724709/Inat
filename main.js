var c0 = 0;
var c1 = 0;
var c2 = 0;
var c3 = 0;
var c4 = 0;
var c5 = 0;
function levmap() {
    location.assign('http://localhost/game/ga/levelMap.php');
}
function prof_page() {
    location.assign('http://localhost/game/ga/profile.php');
}
function nop() {
    document.getElementById('c0').style.background = 'black';
    document.getElementById('c1').style.background = 'black';
    document.getElementById('c2').style.background = 'black';
    document.getElementById('c3').style.background = 'black';
    document.getElementById('c4').style.background = 'black';
    document.getElementById('c5').style.background = 'black';
    document.getElementById('loog').innerHTML = "";
}
function incT(x) {
    if (x == '0') {
        c0++;
        nop();
        document.getElementById('c0').style.background = 'red';
        document.getElementById('c1').style.background = 'black';
        document.getElementById('c2').style.background = 'black';
        document.getElementById('c3').style.background = 'black';
        document.getElementById('c4').style.background = 'black';
        document.getElementById('c5').style.background = 'black';
        location.assign('http://localhost/game/ga/level1.php');
    }
    if (x == '1') {
        c1++;
        nop();
        document.getElementById('c0').style.background = 'black';
        document.getElementById('c1').style.background = 'yellow';
        document.getElementById('c2').style.background = 'black';
        document.getElementById('c3').style.background = 'black';
        document.getElementById('c4').style.background = 'black';
        document.getElementById('c5').style.background = 'black';
        document.getElementById('loog').innerHTML = "Enjoy Your Jurney";
    }
    if (x == '2') {
        c2++;
        nop();
        document.getElementById('c0').style.background = 'black';
        document.getElementById('c1').style.background = 'black';
        document.getElementById('c2').style.background = 'purple';
        document.getElementById('c3').style.background = 'black';
        document.getElementById('c4').style.background = 'black';
        document.getElementById('c5').style.background = 'black';
        document.getElementById('loog').innerHTML = "press key H for hint";
    }
    if (x == '3') {
        c3++;
        nop();
        document.getElementById('c0').style.background = 'black';
        document.getElementById('c1').style.background = 'black';
        document.getElementById('c2').style.background = 'black';
        document.getElementById('c3').style.background = 'blue';
        document.getElementById('c4').style.background = 'black';
        document.getElementById('c5').style.background = 'black';
        document.getElementById('loog').innerHTML = "click Finish button to finish level";
    }
    if (x == '4') {
        c4++;
        nop();
        document.getElementById('c0').style.background = 'black';
        document.getElementById('c1').style.background = 'black';
        document.getElementById('c2').style.background = 'black';
        document.getElementById('c3').style.background = 'black';
        document.getElementById('c4').style.background = 'green';
        document.getElementById('c5').style.background = 'black';
        document.getElementById('loog').innerHTML = "move your mouse and find safest way to finish Button";
    }
    if (x == '5') {
        c5++;
        nop();
        document.getElementById('c0').style.background = 'black';
        document.getElementById('c1').style.background = 'black';
        document.getElementById('c2').style.background = 'black';
        document.getElementById('c3').style.background = 'black';
        document.getElementById('c4').style.background = 'black';
        document.getElementById('c5').style.background = 'pink';
        document.getElementById('loog').innerHTML = "click Start button to play level";
    }
}
function dicT(x) {
    if (x == '0') {
        c0--;
        nop();
    }
    if (x == '1') {
        c1--;
        nop();
    }
    if (x == '2') {
        c2--;
        nop();
    }
    if (x == '3') {
        c3--;
        nop();
    }
    if (x == '4') {
        c4--;
        nop();
    }
    if (x == '5') {
        c5--;
        nop();
    }
}

// window.addEventListener("contextmenu", e => e.preventDefault());