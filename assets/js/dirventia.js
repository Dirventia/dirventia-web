/* DIRVENTIA · comportamiento mínimo: menú móvil y estado del formulario */
(function () {
  var boton = document.querySelector('.nav-boton');
  var nav = document.getElementById('nav-principal');
  if (boton && nav) {
    boton.addEventListener('click', function () {
      var abierta = nav.classList.toggle('abierta');
      boton.setAttribute('aria-expanded', abierta ? 'true' : 'false');
    });
  }

  var t = document.getElementById('t');
  if (t) t.value = String(Math.floor(Date.now() / 1000));

  var estado = document.getElementById('estado');
  if (estado) {
    var error = new URLSearchParams(location.search).get('error');
    var textos = {
      campos: 'Revise los campos obligatorios y la dirección de correo.',
      privacidad: 'Para enviar la solicitud debe aceptar la política de privacidad.',
      envio: 'No hemos podido enviar su mensaje. Inténtelo de nuevo o escríbanos por correo.'
    };
    if (error && textos[error]) {
      estado.textContent = textos[error];
      estado.classList.add('visible');
    }
  }
})();
