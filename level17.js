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
    curr_step = -1;
    act_ans = uname.length;
    next_step();
    sab_bapas_karo();
  } else {
    location.replace("level18.php");
    start = 0;
  }
}
function ShowM() {
  document.getElementById("loader").style.display = "none";
  document.getElementById("main").style.display = "block";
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
  }
}
//  level ke liye script level ke liye script
var curr_step = 0;
var result_a;
var uname;
var act_ans = uname.length;
var temp;
function what_name() {
  temp = document.getElementById("ans").value;
  document.getElementById("ans").value = uname;
  document.getElementById("ans").style.width = 120 + "%";
}
function what_name_2() {
  document.getElementById("ans").value = temp;
  document.getElementById("ans").style.width = 85 + "%";
}

function next_step() {
  document.getElementById("ans").style.color = "rgb(234 255 74)";
  document.getElementById("ans").value = "";
  curr_step++;
  switch (curr_step) {
    case 0:
      act_ans = uname.length;
      document.getElementById("step_6_que").style.display = "none";
      document.getElementById("step_0_que").style.display = "block";
      document.getElementById("step_num_k").innerHTML = curr_step;
      break;
    case 1:
      fnx_step(1);
      document.getElementById("step_0_que").style.display = "none";
      document.getElementById("step_1_que").style.display = "block";
      document.getElementById("step_num_k").innerHTML = curr_step;
      break;
    case 2:
      fnx_step(2);
      document.getElementById("step_1_que").style.display = "none";
      document.getElementById("step_2_que").style.display = "block";
      document.getElementById("step_num_k").innerHTML = curr_step;
      break;
    case 3:
      fnx_step(3);
      document.getElementById("step_2_que").style.display = "none";
      document.getElementById("step_3_que").style.display = "block";
      document.getElementById("step_num_k").innerHTML = curr_step;
      break;
    case 4:
      fnx_step(4);
      document.getElementById("step_3_que").style.display = "none";
      document.getElementById("step_4_que").style.display = "block";
      document.getElementById("step_num_k").innerHTML = curr_step;
      break;
    case 5:
      fnx_step(5);
      document.getElementById("step_4_que").style.display = "none";
      document.getElementById("step_5_que").style.display = "block";
      document.getElementById("step_num_k").innerHTML = curr_step;
      break;
    case 6:
      fnx_step(6);
      document.getElementById("step_5_que").style.display = "none";
      document.getElementById("step_6_que").style.display = "block";
      document.getElementById("step_num_k").innerHTML = curr_step;
      break;

    default:
      document.getElementById("step_0_que").classList.add("gayab");
      document.getElementById("step_1_que").classList.add("gayab");
      document.getElementById("step_2_que").classList.add("gayab");
      document.getElementById("step_3_que").classList.add("gayab");
      document.getElementById("step_4_que").classList.add("gayab");
      document.getElementById("step_5_que").classList.add("gayab");
      document.getElementById("step_6_que").classList.add("gayab");
      document.getElementById("res").classList.add("gayab");
      document.getElementById("step_num").classList.add("gayab");
      document.getElementById("headd").classList.add("gayab");
      document.getElementById("inst").classList.add("gayab");
      document.getElementById("que").classList.add("gayab");
      document.getElementById("warn").classList.add("gayab");
      document.getElementById("butt").classList.add("gayab");
      setTimeout(sab_gayab_karo, 2000);
      curr_step = 0;
      // next_step();

      break;
  }
  window.addEventListener("contextmenu", (e) => e.preventDefault());
  write_b = true;
}
var write_b = true;
function check_res() {
  result_a = document.getElementById("ans").value.trim();
  if (act_ans == result_a && write_b) {
    write_b = false;
    document.getElementById("ans").style.color = "green";
    setTimeout(next_step, 1000);
  }
}
function sab_gayab_karo() {
  document.getElementById("step_0_que").style.display = "none";
  document.getElementById("step_1_que").style.display = "none";
  document.getElementById("step_2_que").style.display = "none";
  document.getElementById("step_3_que").style.display = "none";
  document.getElementById("step_4_que").style.display = "none";
  document.getElementById("step_5_que").style.display = "none";
  document.getElementById("step_6_que").style.display = "none";
  document.getElementById("res").style.display = "none";
  document.getElementById("step_num").style.display = "none";
  document.getElementById("headd").style.display = "none";
  document.getElementById("inst").style.display = "none";
  document.getElementById("que").style.display = "none";
  document.getElementById("warn").style.display = "none";
  document.getElementById("butt").style.display = "none";
  document.getElementById("finish_butt_id").classList.add("finish_anim");
}
function sab_bapas_karo() {
  document.getElementById("step_0_que").classList.remove("gayab");
  document.getElementById("step_1_que").classList.remove("gayab");
  document.getElementById("step_2_que").classList.remove("gayab");
  document.getElementById("step_3_que").classList.remove("gayab");
  document.getElementById("step_4_que").classList.remove("gayab");
  document.getElementById("step_5_que").classList.remove("gayab");
  document.getElementById("step_6_que").classList.remove("gayab");
  document.getElementById("res").classList.remove("gayab");
  document.getElementById("step_num").classList.remove("gayab");
  document.getElementById("headd").classList.remove("gayab");
  document.getElementById("inst").classList.remove("gayab");
  document.getElementById("que").classList.remove("gayab");
  document.getElementById("warn").classList.remove("gayab");
  document.getElementById("butt").classList.remove("gayab");
  document.getElementById("step_0_que").style.display = "block";
  document.getElementById("step_1_que").style.display = "none";
  document.getElementById("step_2_que").style.display = "none";
  document.getElementById("step_3_que").style.display = "none";
  document.getElementById("step_4_que").style.display = "none";
  document.getElementById("step_5_que").style.display = "none";
  document.getElementById("step_6_que").style.display = "none";
  document.getElementById("res").style.display = "block";
  document.getElementById("step_num").style.display = "block";
  document.getElementById("headd").style.display = "block";
  document.getElementById("inst").style.display = "block";
  document.getElementById("que").style.display = "block";
  document.getElementById("warn").style.display = "block";
  document.getElementById("butt").style.display = "block";
  document.getElementById("finish_butt_id").classList.remove("finish_anim");
}
function fnx_step(x) {
  switch (x) {
    case 1:
      act_ans *= act_ans;
      break;
    case 2:
      act_ans *= 2;
      break;
    case 3:
      let te = "" + act_ans;
      let sum = 0;
      for (i = 0; i < te.length; i++) {
        sum += parseInt(te.charAt(i));
      }
      act_ans = sum;
      break;
    case 4:
      let da = new Date();
      let ssa = da.getDate();
      act_ans = act_ans * ssa;
      break;
    case 5:
      let te1 = "" + act_ans;
      let sum1 = 0;
      for (i = 0; i < te1.length; i++) {
        sum1 += parseInt(te1.charAt(i));
      }
      act_ans = sum1;
      // act_ans = 123;
      break;
    case 6:
      act_ans = act_ans * uname.length;
      break;

    default:
      break;
  }
}

//common wala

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
    // document.getElementById('level-name').setAttribute(left, 400)
    document.getElementById("reload").style.opacity = 0;
    document.getElementById("im").src = "reload.jpg";
    document.getElementById("level-name").classList.add("horizTranslate");
    document.getElementById("wrapper1").classList.add("horizTranslater");
    start = 0;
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
    document.getElementById("main").style.display = "block";
    document.getElementById("mass").style.display = "none";
    document.getElementById("finish").style.display = "none";
    document.getElementById("im").src = "next.jpg";
    document.getElementById("level-name").classList.remove("horizTranslate");
    document.getElementById("wrapper1").classList.remove("horizTranslater");
    document.getElementById("seconds").innerHTML = "0" + 0;
    document.getElementById("tens").innerHTML = "0" + 0;
    document.getElementById("kri").style.display = "none";
    curr_step = -1;
    act_ans = uname.length;
    next_step();
    sab_bapas_karo();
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
