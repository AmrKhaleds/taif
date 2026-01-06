
document.addEventListener("DOMContentLoaded", () => {
  const priceEl = document.getElementById("productPrice");
  const currencyEl = document.getElementById("productCurrency");

  if (!priceEl || !currencyEl) return;

  const saved = JSON.parse(localStorage.getItem("priceData"));
  if (!saved) return;

  priceEl.firstChild.nodeValue = ` ${saved.value} `;
  currencyEl.textContent = saved.currency;
});


const menu = document.querySelector("#menu");
const dropdown = document.querySelector("#navigation_dropdown");
const menuDropDownHolder = document.querySelector("#menuDropDownHolder");
const menuDropDown = document.querySelector("#menuDropDown");
const arrow = document.querySelector("#arrowDownUp");
menu.addEventListener("click", () => {
  menu.style.pointerEvents = "none";
  menu.style.opacity = "0.75";

  setTimeout(() => {
    menu.style.pointerEvents = "all";
  menu.style.opacity = "1";

  }, 700);

  if (dropdown.classList.contains("show_dropdown")) {
    dropdown.style.overflow = "hidden";
    setTimeout(() => {
      dropdown.classList.remove("show_dropdown");
    }, 100);
  } else {
    dropdown.classList.add("show_dropdown");
    setTimeout(() => {
      dropdown.style.overflow = "visible";
    }, 700);
  }
});

menuDropDownHolder.addEventListener("click", () => {
  if (menuDropDown.classList.contains("show_dropdown")) {
    menuDropDown.style.overflow = "hidden";
    arrow.classList.remove("arrowDownUp");

    setTimeout(() => {
      menuDropDown.classList.remove("show_dropdown");
    }, 100);
  } else {
    menuDropDown.classList.add("show_dropdown");
    arrow.classList.add("arrowDownUp");
    setTimeout(() => {
      menuDropDown.style.overflow = "visible";
    }, 500);
  }
});

  // ✅ Function to check all Swiper wrappers
function checkSwiperWrappers() {
  const swipers = document.querySelectorAll(".swiper");

  swipers.forEach(swiperEl => {
    const swiperInstance = swiperEl.swiper; // get Swiper instance
    if (!swiperInstance) return;

    const slides = swiperInstance.slides; // all slides including clones
    const realSlides = swiperInstance.slides.filter(slide => !slide.classList.contains("swiper-slide-duplicate"));
    const slidesPerView = swiperInstance.params.slidesPerView || 1;

    const wrapper = swiperEl.querySelector(".swiper-wrapper");
    if (!wrapper) return;

    if (realSlides.length <= slidesPerView) {
      wrapper.style.justifyContent = "center";
      swiperEl.classList.add("no-slide");
    } else {
      wrapper.style.justifyContent = "";
      swiperEl.classList.remove("no-slide");
    }
  });
}

// ✅ Run after all Swipers are initialized
window.addEventListener("load", () => {
  checkSwiperWrappers();
});

// ✅ Update on resize (responsive breakpoints)
window.addEventListener("resize", () => {
  checkSwiperWrappers();
});
