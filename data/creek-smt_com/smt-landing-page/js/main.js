document.addEventListener("DOMContentLoaded", () => {
  const year = document.getElementById("year")
  if (year) year.textContent = new Date().getFullYear()

  const form = document.getElementById("demoForm")
  const message = document.getElementById("formMessage")
  if (form) form.addEventListener("submit", event => {
    event.preventDefault()
    if (!form.reportValidity()) return
    message.textContent = "Thanks. This demo form is a front-end placeholder and is not connected to a mailing system."
    form.reset()
  })

  document.querySelectorAll('#nav a[href^="#"]').forEach(link => link.addEventListener("click", () => {
    const nav = document.getElementById("nav")
    if (nav && nav.classList.contains("show") && window.bootstrap) bootstrap.Collapse.getOrCreateInstance(nav).hide()
  }))
})
