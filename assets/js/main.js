document.addEventListener("DOMContentLoaded", function () {
  var burger = document.querySelector(".header__open-menu");
  var menu = document.querySelector(".header__full-menu");
  var closeBtn = document.querySelector(".expand-menu__close");
  var menuSource = document.querySelector(".menu__list");
  var menuTarget = document.querySelector(".expand-menu__menu");

  function fillMobileMenu() {
    if (!menuSource || !menuTarget || menuTarget.querySelector("li")) {
      return;
    }

    menuTarget.innerHTML = menuSource.innerHTML;
    menuTarget.querySelectorAll("li").forEach(function (item) {
      item.classList.remove("hidden");
    });
  }

  function openMobileMenu() {
    fillMobileMenu();

    if (menu) {
      menu.classList.add("opened");
      document.body.classList.add("noscroll");
    }
  }

  function closeMobileMenu() {
    if (menu) {
      menu.classList.remove("opened");
      document.body.classList.remove("noscroll");
    }
  }

  if (burger && menu) {
    burger.addEventListener("click", function () {
      openMobileMenu();
    });
  }

  if (closeBtn && menu) {
    closeBtn.addEventListener("click", closeMobileMenu);
  }

  document.addEventListener("click", function (e) {
    if (
      menu &&
      menu.classList.contains("opened") &&
      !e.target.closest(".header__full-menu") &&
      !e.target.closest(".header__open-menu")
    ) {
      closeMobileMenu();
    }
  });

  if (menuTarget) {
    menuTarget.addEventListener("click", function (e) {
      var parentLink = e.target.closest(".menu-item-has-children > .menu__link");

      if (!parentLink || !menuTarget.contains(parentLink)) {
        return;
      }

      e.preventDefault();
      parentLink.parentElement.classList.toggle("is-open");
    });
  }
});
