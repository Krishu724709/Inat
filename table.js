var No = 0;
function checkP() {
    var p_1 = document.getElementById('Pname1').value;
    var p_2 = document.getElementById('Pname2').value;
    if (p_1 == p_2) {
        document.getElementById('btn').style.background = 'green';
        document.getElementById('No').value = 1;
        No = 1;
        if (p_1.length < 6) {
            document.getElementById('btn').style.background = 'red';
            document.getElementById('No').value = "";
            No = 2;
        }
        else {
            document.getElementById('btn').style.background = 'green';
            document.getElementById('No').value = 1;
            No = 1;
        }
    }
    else {
        document.getElementById('btn').style.background = 'red';
        document.getElementById('No').value = "";
        No = 0;
    }
}
function checkA() {
    if (No == 0) {
        alert("Your password is not matchAA");
    }
    else if (No == 2) {
        alert("Length of password must contain 6 or more characterAA");
    }
    else { }
}
function Lon() {
    location.assign('login.php');
}