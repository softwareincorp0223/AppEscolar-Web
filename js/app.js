$('.enviar_formulario').on('submit', function (e) {
  e.preventDefault();

  var url = window.location.origin;
  var formData = new FormData(this);

  var name = formData.get('name');
  var phone = formData.get('phone');
  var relacion = formData.get('relacion');
  var email = formData.get('email');
  var school = formData.get('school');
  var state = formData.get('state');
  var message = formData.get('message');

  $('#loader_contacto .loader').css('display', 'block');
  $('#boton_enviar').toggle();

  $.ajax({
    type: 'POST',
    url: url + '/php/correo.php',
    data: {
      name: name,
      phone: phone,
      relacion: relacion,
      email: email,
      school: school,
      state: state,
      message: message
    },
    success: function () {
      $('.enviar_formulario').trigger('reset');
      $('#loader_contacto .loader').css('display', 'none');
      $('#boton_enviar').toggle();
      $('#loader_contacto').append('<p id="mensaje_enviado">MENSAJE ENVIADO</p>');
      setTimeout(function () {
        $('#loader_contacto #mensaje_enviado').remove();
      }, 3000);
    }
  });

  return false;
});

$(document).ready(function() {
  var currentIndex = 0;
  var totalSlides = $('.testimonios-slide').length;

  function updateDots() {
    $('.testimonios-dot').removeClass('active');
    $('.testimonios-dot').eq(currentIndex).addClass('active');
  }

  function updateSlider() {
    var translateValue = -currentIndex * 100 + '%';
    $('.testimonios-slides').css('transform', 'translateX(' + translateValue + ')');
  }

  function nextSlide() {
    if (totalSlides === 0) {
      return;
    }

    currentIndex = currentIndex < totalSlides - 1 ? currentIndex + 1 : 0;
    updateDots();
    updateSlider();
  }

  $('.testimonios-dot').click(function() {
    currentIndex = $(this).index();
    updateDots();
    updateSlider();
  });

  setInterval(nextSlide, 5000);
});

$(document).ready(function() {
  var contactForm = $('#contact-form');

  contactForm.submit(function(event) {
    if (!validateForm()) {
      event.preventDefault();
    }
  });

  contactForm.find('input, select, textarea').on('input', function() {
    validateField($(this));
  });

  function validateForm() {
    var isValid = true;

    contactForm.find('input, select, textarea').each(function() {
      if (!validateField($(this))) {
        isValid = false;
      }
    });

    return isValid;
  }

  function validateField(field) {
    var fieldValue = field.val();
    var errorContainer = field.next('.mensaje-error');

    if (typeof fieldValue === 'string' && fieldValue.trim() === '') {
      field.addClass('error');
      errorContainer.text('Este campo es obligatorio.');
      return false;
    }

    field.removeClass('error');
    errorContainer.text('');

    if (field.attr('id') === 'phone') {
      var numericValue = fieldValue.replace(/[^0-9]/g, '');

      if (numericValue.length >= 11) {
        field.addClass('error');
        errorContainer.text('El numero debe tener menos de 11 digitos.');
        return false;
      }

      field.removeClass('error');
      errorContainer.text('');
    }

    return true;
  }

  $('.burger-btn').on('click', function() {
    var menu = $('#site-header .menu');
    var isOpen = menu.toggleClass('menu-open').hasClass('menu-open');
    $(this).attr('aria-expanded', isOpen ? 'true' : 'false');
  });

  $('#openPopup').click(function(){
    $('#videoPopup').fadeIn();
  });

  $('#closePopup').click(function(){
    $('#videoPopup').fadeOut();
  });
});
