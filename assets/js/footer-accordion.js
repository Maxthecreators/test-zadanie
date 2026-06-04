//блок .footer__up
(function () {
  var MOBILE_MQ = window.matchMedia("(max-width: 576px)");
  var footerUp = document.querySelector(".footer__up");

  if (!footerUp) {
    return;
  }

  function slideDown(el) {
    el.style.display = "block";
    el.style.overflow = "hidden";
    el.style.height = "0";
    el.style.transition = "height 0.3s ease";

    requestAnimationFrame(function () {
      el.style.height = el.scrollHeight + "px";
    });

    el.addEventListener(
      "transitionend",
      function onEnd(e) {
        if (e.propertyName !== "height") {
          return;
        }

        el.style.height = "";
        el.style.overflow = "";
        el.style.transition = "";
        el.removeEventListener("transitionend", onEnd);
      },
      { once: true }
    );
  }

  function slideUp(el) {
    el.style.overflow = "hidden";
    el.style.height = el.scrollHeight + "px";
    el.style.transition = "height 0.3s ease";

    requestAnimationFrame(function () {
      el.style.height = "0";
    });

    el.addEventListener(
      "transitionend",
      function onEnd(e) {
        if (e.propertyName !== "height") {
          return;
        }

        el.style.display = "none";
        el.style.height = "";
        el.style.overflow = "";
        el.style.transition = "";
        el.removeEventListener("transitionend", onEnd);
      },
      { once: true }
    );
  }

  function slideToggle(el) {
    if (window.getComputedStyle(el).display === "none") {
      slideDown(el);
    } else {
      slideUp(el);
    }
  }

  function resetFooterLists() {
    footerUp.querySelectorAll(".footer__text-list").forEach(function (list) {
      list.style.display = "";
      list.style.height = "";
      list.style.overflow = "";
      list.style.transition = "";
    });

    footerUp.querySelectorAll(".tab-item-toggle").forEach(function (head) {
      head.classList.remove("tab-item-toggle-active");
    });

    footerUp.querySelectorAll(".footer__line").forEach(function (line) {
      line.classList.remove("js-tab-mobile-item-active");
    });
  }

  footerUp.addEventListener("click", function (e) {
    if (!MOBILE_MQ.matches) {
      return;
    }

    var head = e.target.closest(".tab-item-toggle");

    if (!head || !footerUp.contains(head)) {
      return;
    }

    var list = head.nextElementSibling;

    if (!list || !list.classList.contains("footer__text-list")) {
      return;
    }

    var line = head.parentElement;

    line.classList.toggle("js-tab-mobile-item-active");
    head.classList.toggle("tab-item-toggle-active");
    slideToggle(list);
  });

  MOBILE_MQ.addEventListener("change", function () {
    if (!MOBILE_MQ.matches) {
      resetFooterLists();
    }
  });
})();
