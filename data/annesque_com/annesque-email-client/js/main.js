document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("signupForm")
  const email = document.getElementById("emailAddress")
  const message = document.getElementById("formMessage")

  form.addEventListener("submit", event => {
    event.preventDefault()
    if (!email.checkValidity()) {
      email.reportValidity()
      return
    }

    message.textContent = "Thanks — you're on the early-access list (demo)."
    form.reset()
  })

  document.querySelectorAll('#mainNav a[href^="#"]').forEach(link => {
    link.addEventListener("click", () => {
      const nav = document.getElementById("mainNav")
      if (nav.classList.contains("show")) bootstrap.Collapse.getOrCreateInstance(nav).hide()
    })
  })
})
