document.addEventListener("DOMContentLoaded", () => {
  const form       = document.getElementById("personalDetails");
  const fullName   = document.getElementById("fullName");
  const phone      = document.getElementById("phone");
  const email      = document.getElementById("email");
  const country    = document.getElementById("country");
  const state      = document.getElementById("state");
  const address    = document.getElementById("address");
  const payment    = document.getElementById("paymentMethod");

  const priceWrapper = document.getElementById("productPrice");
  const currencyEl   = document.getElementById("productCurrency");
  const countryEl    = document.getElementById("country");

//   const JOD_TO_ILS = 4.49;

//   /* =======================
//      PRICE HELPERS
//   ======================= */

//   function getCurrentPriceNumber() {
//     return parseFloat(
//       priceWrapper.textContent.replace(/[^\d.]/g, "")
//     );
//   }

//   function setPrice(value, currency) {
//     priceWrapper.childNodes[0].nodeValue = ` ${value.toFixed(2)} `;
//     currencyEl.textContent = currency;
//   }

//   function savePriceToStorage() {
//     localStorage.setItem(
//       "priceData",
//       JSON.stringify({
//         value: getCurrentPriceNumber(),
//         currency: currencyEl.textContent,
//         country: countryEl.value
//       })
//     );
//   }

//   function restorePriceFromStorage() {
//     const saved = JSON.parse(localStorage.getItem("priceData"));
//     if (!saved) return;

//     setPrice(saved.value, saved.currency);
//     if (saved.country) countryEl.value = saved.country;
//   }

//   function updatePriceByCountry(country) {
//     const currentPrice    = getCurrentPriceNumber();
//     const currentCurrency = currencyEl.textContent;

//     // الأردن → دينار
//     if (country === "jordan") {
//       if (currentCurrency.includes("شيكل")) {
//         setPrice(currentPrice / JOD_TO_ILS, "دينار أردني");
//       } else {
//         setPrice(currentPrice, "دينار أردني");
//       }
//     }

//     // فلسطين → شيكل
//     if (
//       country === "westBank" ||
//       country === "jerusalem" ||
//       country === "occupied"
//     ) {
//       if (!currentCurrency.includes("شيكل")) {
//         setPrice(currentPrice * JOD_TO_ILS, "شيكل ");
//       } else {
//         setPrice(currentPrice, "شيكل ");
//       }
//     }

//     savePriceToStorage();
//   }

//   countryEl.addEventListener("change", () => {
//     updatePriceByCountry(countryEl.value);
//   });

  /* =======================
     DISABLE STATE / ADDRESS
  ======================= */

  [state, address].forEach(el => {
    el.disabled = true;
    el.parentElement.classList.add("disabledTooltip");
  });

  country.addEventListener("change", () => {
    if (country.value) {
      [state, address].forEach(el => {
        el.disabled = false;
        el.parentElement.classList.remove("disabledTooltip");
      });
    } else {
      [state, address].forEach(el => {
        el.disabled = true;
        el.parentElement.classList.add("disabledTooltip");
      });
    }
  });

  /* =======================
     RESTORE FORM DATA
  ======================= */

  restorePriceFromStorage();

  const savedData = JSON.parse(localStorage.getItem("orderData"));
  if (savedData) {
    if (savedData.fullName) fullName.value = savedData.fullName;
    if (savedData.phone) phone.value = savedData.phone;
    if (savedData.email) email.value = savedData.email;

    if (savedData.country) {
      country.value = savedData.country;
      state.disabled = false;
      address.disabled = false;
      updatePriceByCountry(savedData.country);
    }

    if (savedData.state) state.value = savedData.state;
    if (savedData.address) address.value = savedData.address;
    if (savedData.payment) payment.value = savedData.payment;
  }

  /* =======================
     FORM SUBMIT
  ======================= */

//   form.addEventListener("submit", function (e) {
//     e.preventDefault();

//     let allValid = true;
//     form.querySelectorAll("[required]").forEach(input => {
//       if (!input.value.trim()) {
//         input.classList.add("input-error");
//         allValid = false;
//       } else {
//         input.classList.remove("input-error");
//       }
//     });

//     if (!allValid) {
//       Swal.fire({
//         icon: "warning",
//         title: "تنبيه",
//         text: "الرجاء تعبئة جميع الحقول المطلوبة",
//         confirmButtonText: "حسنًا"
//       });
//       return;
//     }

//     localStorage.setItem(
//       "orderData",
//       JSON.stringify({
//         fullName: fullName.value,
//         phone: phone.value,
//         email: email.value,
//         country: country.value,
//         state: state.value,
//         address: address.value,
//         payment: payment.value
//       })
//     );

//     /* =======================
//        PAYMENT LOGIC
//     ======================= */

//     if (payment.value === "click") {
//       const orderNumber = `ORD-${Date.now()}`;
//       const price = getCurrentPriceNumber();
//       const currency = currencyEl.textContent;

//       const phoneNumber = "201097693049";

//       const message = `
// اريد الدفع كليك
// رقم الاوردر: ${orderNumber}
// السعر: ${price} ${currency}
//       `;

//       window.open(
//         `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`,
//         "_blank"
//       );
//     } else {
//       window.location.href = "../pages/orderSuccess.html";
//     }
//   });
});
