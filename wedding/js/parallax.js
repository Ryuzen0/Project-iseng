// Parallax
$(window).scroll(function () {
  var wScroll = $(this).scrollTop();

  $('#hero .col-md-5').css({
    'transform' : 'translate(0px, '+ wScroll/2 +'%)'
  })
});
