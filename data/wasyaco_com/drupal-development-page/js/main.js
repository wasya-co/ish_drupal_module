$(function () {
  $("#year").text(new Date().getFullYear());

  // Close the mobile menu after choosing an in-page destination.
  $(".navbar-nav .nav-link, .navbar-nav .btn").on("click", function () {
    const nav = document.getElementById("mainNav");
    if (nav && nav.classList.contains("show")) {
      bootstrap.Collapse.getOrCreateInstance(nav).hide();
    }
  });

  // Lightweight demo handler: prepares an email instead of silently discarding form data.
  $("#contactForm").on("submit", function (event) {
    event.preventDefault();
    const form = this;
    if (!form.reportValidity()) return;

    const data = new FormData(form);
    const subject = encodeURIComponent("Drupal project inquiry: " + data.get("project"));
    const body = encodeURIComponent(
      "Name: " + data.get("name") + "\n" +
      "Email: " + data.get("email") + "\n" +
      "Project: " + data.get("project") + "\n\n" +
      data.get("message")
    );

    $(".form-status").text("Opening your email application...");
    // Replace hello@wasya.co with the intended project inbox before publishing.
    window.location.href = "mailto:hello@wasya.co?subject=" + subject + "&body=" + body;
  });
});
