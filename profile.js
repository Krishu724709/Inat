// location.reload();
var selected_cur;
function scrollHorizontally(e) {
  e = window.event || e;
  var delta = Math.max(-1, Math.min(1, e.wheelDelta || -e.detail));
  var scrollSpeed = 30; // Janky jank <<<<<<<<<<<<<<
  document.documentElement.scrollLeft -= delta * scrollSpeed;
  document.body.scrollLeft -= delta * scrollSpeed;
  //e.preventDefault();
}
// automatic animation loop yaha hai
shadow_animation();
// automatic animation loop yaha hai
if (window.addEventListener) {
  window.addEventListener("mousewheel", scrollHorizontally, false);
  window.addEventListener("DOMMouseScroll", scrollHorizontally, false);
} else {
  window.attachEvent("onmousewheel", scrollHorizontally);
}
const facee1 = document.getElementsByClassName("face1");

function open_cur_options() {
  document.getElementById("top").style.display = "none";
  document.getElementById("lname").style.display = "none";
  document.getElementById("pop_up").style.display = "block";
}

function close_cur_options() {
  document.getElementById("top").style.display = "block";
  document.getElementById("lname").style.display = "block";
  document.getElementById("pop_up").style.display = "none";
}
function chenge_cursor(c) {
  document.getElementById("c1").value = c;
  selected_cur = c;
  document.getElementById("f1").submit();
}

function redToinat() {
  location.assign("http://localhost/game/ga/inat.php");
}
function redTorevi() {
  location.assign("http://localhost/game/ga/review.php");
}
function redTolevel(x) {
  switch (x) {
    case 1:
      window.open("http://localhost/game/ga/level1.php", "_blank");
      break;
    case 2:
      window.open("http://localhost/game/ga/level2.php", "_blank");
      break;
    case 3:
      window.open("http://localhost/game/ga/level3.php", "_blank");
      break;
    case 4:
      window.open("http://localhost/game/ga/level4.php", "_blank");
      break;
    case 5:
      window.open("http://localhost/game/ga/level5.php", "_blank");
      break;
    case 6:
      window.open("http://localhost/game/ga/level6.php", "_blank");
      break;
    case 7:
      window.open("http://localhost/game/ga/level7.php", "_blank");
      break;
    case 8:
      window.open("http://localhost/game/ga/level8.php", "_blank");
      break;
    case 9:
      window.open("http://localhost/game/ga/level9.php", "_blank");
      break;
    case 10:
      window.open("http://localhost/game/ga/level10.php", "_blank");
      break;
    case 11:
      window.open("http://localhost/game/ga/level11.php", "_blank");
      break;
    case 12:
      window.open("http://localhost/game/ga/level12.php", "_blank");
      break;
    case 13:
      window.open("http://localhost/game/ga/level13.php", "_blank");
      break;
    case 14:
      window.open("http://localhost/game/ga/level14.php", "_blank");
      break;
    case 15:
      window.open("http://localhost/game/ga/level15.php", "_blank");
      break;
    case 16:
      window.open("http://localhost/game/ga/level16.php", "_blank");
      break;
    case 17:
      window.open("http://localhost/game/ga/level17.php", "_blank");
      break;
    case 18:
      window.open("http://localhost/game/ga/level18.php", "_blank");
      break;
    default:
      location.reload();
  }
  // window.open("http://localhost/game/ga/review.php",'_blank');
}

let x = 1;
let y = false;
function mouseEn() {
  if (y) return;
  setTimeout(back_anim, 0);
  setTimeout(back_anim, 200);
  setTimeout(back_anim, 400);
  setTimeout(back_anim, 600);
  setTimeout(back_anim, 1200);
}

function back_anim() {
  const cir1 = document.getElementById("ci1");
  const cir2 = document.getElementById("ci2");
  const cir3 = document.getElementById("ci3");
  const cir4 = document.getElementById("ci4");
  switch (x) {
    case 1:
      cir1.classList.remove("cir1");
      cir1.classList.add("cir1x");
      x++;
      y = true;
      break;
    case 2:
      cir2.classList.remove("cir2");
      cir2.classList.add("cir2x");
      x++;
      break;
    case 3:
      cir3.classList.remove("cir3");
      cir3.classList.add("cir3x");
      x++;
      break;
    case 4:
      cir4.classList.remove("cir4");
      cir4.classList.add("cir4x");
      x++;
      break;
    default:
      cir1.classList.remove("cir1x");
      cir2.classList.remove("cir2x");
      cir3.classList.remove("cir3x");
      cir4.classList.remove("cir4x");
      cir1.classList.add("cir1");
      cir2.classList.add("cir2");
      cir3.classList.add("cir3");
      cir4.classList.add("cir4");
      x = 1;
      y = false;
      break;
  }
}

var shadow_count = 0;
// const usname = document.getElementById("user_name_text");
function shadow_animation() {
  setTimeout(shadow_anim1, 700);
  // setTimeout(shadow_anim, 1000);
}
function shadow_anim1() {
  const usname = document.getElementById("user_name_text");
  let x1 = Math.floor(Math.random() * 30) - 15;
  let x2 = Math.floor(Math.random() * 30) - 15;
  let x3 = Math.floor(Math.random() * 10) + 1;
  let y1 = Math.floor(Math.random() * 255);
  let y2 = Math.floor(Math.random() * 255);
  let y3 = Math.floor(Math.random() * 255);
  let border_string =
    "" +
    x1 +
    "px " +
    x2 +
    "px " +
    x3 +
    "px rgb(" +
    y1 +
    "," +
    y2 +
    "," +
    y3 +
    ")";
  // alert(border_string);
  usname.style.textShadow = border_string;
  shadow_animation();
}

// function shadow_anim() {
//   const usname = document.getElementById("user_name_text");
//   switch (shadow_count) {
//     case 0:
//       usname.classList.remove("shadow_text_2");
//       usname.classList.add("shadow_text_1");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 1:
//       usname.classList.remove("shadow_text_2");
//       usname.classList.add("shadow_text_3");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 2:
//       usname.classList.remove("shadow_text_3");
//       usname.classList.add("shadow_text_4");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 3:
//       usname.classList.remove("shadow_text_4");
//       usname.classList.add("shadow_text_5");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 4:
//       usname.classList.remove("shadow_text_5");
//       usname.classList.add("shadow_text_6");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 5:
//       usname.classList.remove("shadow_text_6");
//       usname.classList.add("shadow_text_7");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 6:
//       usname.classList.remove("shadow_text_7");
//       usname.classList.add("shadow_text_8");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 7:
//       usname.classList.remove("shadow_text_8");
//       usname.classList.add("shadow_text_9");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 8:
//       usname.classList.remove("shadow_text_9");
//       usname.classList.add("shadow_text_10");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 9:
//       usname.classList.remove("shadow_text_10");
//       usname.classList.add("shadow_text_11");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 10:
//       usname.classList.remove("shadow_text_11");
//       usname.classList.add("shadow_text_12");
//       shadow_count++;
//       shadow_animation();
//       break;
//     case 11:
//       usname.classList.remove("shadow_text_12");
//       usname.classList.add("shadow_text_1");
//       shadow_count = 0;
//       shadow_animation();
//       break;
//     default:
//       usname.classList.add("shadow_text_1");
//       shadow_count = 0;
//       shadow_animation();
//       break;
//   }
// }

function edit_mode() {
  alert("Please enter");
}
