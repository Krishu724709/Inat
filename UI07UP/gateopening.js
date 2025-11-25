// const tt;
var isGAteOpened = false; // naam dekh le yaar
var x = 0;
// xx.innerText = 23434;
window.onclick = function () {
  //   alert("clicked");
  //   xx.innerText = ++x;
  clickedOnScreen();
};

window.oncontextmenu = function () {
  // clickedOnScreen();
  setTimeout(() => {
    // location.href = "temp.html";
    gateOpenAnimation(true);
  }, 1);
  return false;
};
var selector = 0;
var clickedArray = [1, 3, 5, 7, 9, 11, 13, 15, 17];
// var clickedArray = [1, 1, 1, 1, 1, 1, 1, 1, 1];

function clickedOnScreen() {
  var ele1 = document.getElementById("rowBox1");
  var ele2 = document.getElementById("rowBox2");
  var ele3 = document.getElementById("rowBox3");
  var ele4 = document.getElementById("rowBox4");
  var ele5 = document.getElementById("rowBox5");
  var ele6 = document.getElementById("rowBox6");
  var ele7 = document.getElementById("rowBox7");
  var ele8 = document.getElementById("rowBox8");
  var ele9 = document.getElementById("rowBox9");
  switch (selector) {
    case 0:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele1);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 1:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele2);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 2:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele3);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 3:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele4);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 4:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele5);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 5:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele6);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 6:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele7);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 7:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele8);
      } else {
        bhammSound();
        selector++;
      }
      break;
    case 8:
      if (clickedArray[selector]-- != 0) {
        showBorder(ele9);
      } else {
        bhammSound();
        selector++;
      }
      break;
    default:
      // alert("done");
      new Audio("music/firstOpening.mp3").play();

      setTimeout(() => {
        // location.href = "temp.html";
        gateOpenAnimation(false);
      }, 500);

      break;
  }
  // alert("showBorder ");
  //   document.getElementById("temp").innerText = ++x;
}
function bhammSound() {
  let bhamm = new Audio("music/bhamm.mp3");
  bhamm.volume = 1;
  bhamm.play();
}
function showBorder(ele) {
  // document.getElementById("temp").innerHTML =
  //   selector * 2 +
  //   1 -
  //   clickedArray[selector] +
  //   "\t=>\t" +
  //   (selector * 2 + 1 - clickedArray[selector]) * (1 / (selector * 2 + 1));
  // alert("showBorder ");
  let ting = new Audio("music/ting.mp3");
  ting.volume =
    (selector * 2 + 1 - clickedArray[selector]) * (1 / (selector * 2 + 1));
  ting.play();
  ele.style.opacity =
    (selector * 2 + 1 - clickedArray[selector]) * (1 / (selector * 2 + 1));
}

function sleep(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}
async function gateOpenAnimation(x) {
  const tt = document.querySelectorAll(".rowBox");
  // const zz = tt.querySelectorAll(".colBox1, .colBox2");
  // tt.forEach((e) => {
  if (x) {
    for (let i = tt.length - 1; i >= 0; i--) {
      tt[i].childNodes[1].style.transform = "translate(-100%, 0px)";
      tt[i].childNodes[3].style.transform = "translate(100%, 0px)";
      new Audio("music/echo.mp3").play();
      await sleep(200 - (9 - i) * (9 - i) * 2);
    }
    // alert("Gate Opened");
    isGAteOpened = true;
    await sleep(2000);
    location.href = "level20.html";
  } else {
    // new Audio("music/firstOpening.mp3").play();
    if (isGAteOpened) return;
    for (let i = 0; i < tt.length; i++) {
      tt[i].childNodes[1].style.transform = "translate(-30%, 0px)";
      tt[i].childNodes[3].style.transform = "translate(30%, 0px)";
      // await sleep(100);
    }
  }
}
