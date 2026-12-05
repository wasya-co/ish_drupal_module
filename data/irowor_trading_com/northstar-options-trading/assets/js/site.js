$(function () {
  const items = document.querySelectorAll('.reveal, .reveal-right')
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible')
          observer.unobserve(entry.target)
        }
      })
    }, { threshold: 0.12 })
    items.forEach(item => observer.observe(item))
  } else {
    items.forEach(item => item.classList.add('is-visible'))
  }

  // Stagger feature cards and archive articles.
  $('.feature, .article, .mini').each(function (i) {
    $(this).css('transition-delay', `${(i % 4) * 90}ms`)
  })

  // Smooth-scroll in-page links.
  $('a[href^="#"]').on('click', function (event) {
    const target = $(this.getAttribute('href'))
    if (target.length) {
      event.preventDefault()
      $('html, body').animate({ scrollTop: target.offset().top - 75 }, 600)
    }
  })

  // Newsletter form is a front-end demo until connected to an email provider.
  $('#subscribe-form').on('submit', function (event) {
    event.preventDefault()
    $('#form-message').text('Demo only: connect this form to your mailing-list provider.')
  })

  $(window).on('scroll', function () {
    $('.nav-glass').toggleClass('nav-scrolled', $(this).scrollTop() > 30)
  })
})