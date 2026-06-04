/**
 * Анимация кругов рейтинга БК (.js-circle) — как на bukmekery-online.ru
 * Плагин: jquery-circle-progress (kottenator)
 */
jQuery(document).ready(function () {
  jQuery(".js-circle").each(function (i, item) {
    var cSize = 40;

    if (jQuery(item).data("size")) {
      cSize = jQuery(item).data("size");
    }

    jQuery(item).circleProgress({
      value: jQuery(item).data("value"),
      startAngle: -Math.PI / 2,
      size: cSize,
      thickness: 1,
      fill: { color: jQuery(item).data("color") },
      emptyFill: "#EBEEF1",
    });
  });
});
