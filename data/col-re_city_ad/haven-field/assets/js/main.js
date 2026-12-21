$(function () {
  // Scroll-triggered reveals for landing-page sections and cards.
  function revealOnScroll() {
    $('.reveal').each(function () {
      if ($(this).offset().top < $(window).scrollTop() + $(window).height() - 70) {
        $(this).addClass('is-visible')
      }
    })
  }
  revealOnScroll()
  $(window).on('scroll', revealOnScroll)

  // Small staggered entrance for the homepage property cards.
  $('.property-card').each(function (index) {
    $(this).css({ opacity: 0, transform: 'translateY(18px)' })
    $(this).delay(index * 120).animate({ opacity: 1 }, 450, function () {
      $(this).css('transform', 'translateY(0)')
    })
  })

  // Client-side directory filters.
  function filterListings() {
    const location = ($('#locationFilter').val() || '').toLowerCase().trim()
    const type = $('#typeFilter').val()
    const maxPrice = parseInt($('#priceFilter').val(), 10) || Infinity
    let visible = 0
    $('.listing').each(function () {
      const item = $(this)
      const matches = (!location || item.data('location').includes(location)) &&
        (!type || item.data('type') === type) &&
        Number(item.data('price')) <= maxPrice
      item.toggle(matches)
      if (matches) visible++
    })
    $('#resultCount').text(visible)
    $('#noResults').toggleClass('d-none', visible !== 0)
  }
  $('#locationFilter, #typeFilter, #priceFilter').on('input change', filterListings)
  $('#clearFilters').on('click', function () {
    $('#locationFilter').val('')
    $('#typeFilter, #priceFilter').val('')
    filterListings()
  })
})