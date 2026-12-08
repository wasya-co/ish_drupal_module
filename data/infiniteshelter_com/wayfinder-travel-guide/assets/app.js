$(function () {
  // Filter the mixed city feed by content type.
  $('.filter-btn').on('click', function () {
    const filter = $(this).data('filter')
    $('.filter-btn').removeClass('active')
    $(this).addClass('active')
    $('.feed-item').each(function () {
      const visible = filter === 'all' || $(this).data('kind') === filter
      $(this).stop(true, true).toggle(visible)
      if (visible) $(this).hide().fadeIn(220)
    })
  })

  // Gentle reveal for content blocks as they enter the viewport.
  const reveal = () => {
    $('.feed-card, .venue-card, .destination-panel').each(function () {
      if (this.getBoundingClientRect().top < window.innerHeight - 40) $(this).addClass('is-visible')
    })
  }
  $(window).on('scroll resize', reveal)
  reveal()
})