$(function () {
  $("#year").text(new Date().getFullYear())

  // Close the mobile navigation after following an in-page link.
  $(".navbar-nav .nav-link, .navbar-nav .btn").on("click", function () {
    const nav = document.getElementById("mainNav")
    if (nav && nav.classList.contains("show")) bootstrap.Collapse.getOrCreateInstance(nav).hide()
  })

  // Subtle navigation treatment once the page moves beyond the hero.
  const updateNav = () => $(".site-nav").toggleClass("nav-scrolled", window.scrollY > 24)
  updateNav()
  $(window).on("scroll", updateNav)
})
