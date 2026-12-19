$(function () {
  $("#year").text(new Date().getFullYear())

  // Gallery category filter. Buttons and cards use matching data-category values.
  $(".filter-btn").on("click", function () {
    const filter = $(this).data("filter")
    $(".filter-btn").removeClass("active").attr("aria-pressed", "false")
    $(this).addClass("active").attr("aria-pressed", "true")
    $(".gallery-item").each(function () {
      const visible = filter === "all" || $(this).data("category") === filter
      $(this).toggleClass("is-hidden", !visible)
    })
  })

  $(".filter-btn").attr("aria-pressed", function () {
    return $(this).hasClass("active") ? "true" : "false"
  })
})