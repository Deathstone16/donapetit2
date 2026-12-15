// Mapa de donantes: marcadores, lista y filtro por radio.
(function () {
  'use strict';

  function crear(tag, clase, texto) {
    var el = document.createElement(tag);
    if (clase) el.className = clase;
    if (texto) el.textContent = texto; // textContent: los nombres los escriben los usuarios
    return el;
  }

  function enlace(negocio, clase) {
    var a = crear('a', clase, negocio.nombre);
    a.href = 'index.php?controller=Map&action=negocio&id=' + negocio.id;
    return a;
  }

  function init() {
    var wrapper = document.querySelector('#donapp-map');
    if (!wrapper) return;

    var config = JSON.parse(wrapper.getAttribute('data-map-config'));
    var input = document.querySelector('#radius');
    var valor = document.querySelector('#radius-value');
    var lista = document.querySelector('#business-list');
    var centro = [config.center.lat, config.center.lng];
    var mapa = null, capa = null, circulo = null;

    if (window.L) {
      mapa = L.map('map').setView(centro, config.zoom);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(mapa);
      capa = L.layerGroup().addTo(mapa);
      if (config.tieneUbicacion) {
        L.circleMarker(centro, { radius: 8, color: '#1d4ed8', fillOpacity: 1 }).addTo(mapa).bindPopup('Tu ubicacion');
        circulo = L.circle(centro, { radius: config.radius * 1000 }).addTo(mapa);
      }
    }

    function dibujar() {
      var radio = Number(input.value);
      valor.textContent = radio + ' km';
      lista.innerHTML = '';
      if (capa) capa.clearLayers();
      if (circulo) circulo.setRadius(radio * 1000);

      var visibles = config.businesses.filter(function (b) { return b.km === null || b.km <= radio; });
      visibles.forEach(function (b) {
        var detalle = (b.km === null ? '' : b.km + ' km • ') + b.productos + (b.productos === 1 ? ' producto' : ' productos');
        var li = crear('li', 'rounded-2xl border border-slate-200 bg-slate-50 p-3');
        li.appendChild(enlace(b, 'text-sm font-semibold text-emerald-700 hover:underline'));
        li.appendChild(crear('div', 'text-xs text-slate-600', detalle));
        lista.appendChild(li);

        if (capa) {
          var globo = crear('div');
          globo.appendChild(enlace(b, 'font-semibold'));
          globo.appendChild(crear('div', '', detalle));
          L.marker([b.lat, b.lng]).addTo(capa).bindPopup(globo);
        }
      });

      if (!visibles.length) lista.appendChild(crear('li', 'text-sm text-slate-500', 'No hay negocios con productos en este radio.'));
    }

    input.min = config.radiusMin;
    input.max = config.radiusMax;
    input.step = config.radiusStep;
    input.value = config.radius;
    input.addEventListener('input', dibujar);
    dibujar();

    document.querySelector('#usar-ubicacion').addEventListener('click', function () {
      var estado = document.querySelector('#estado-ubicacion');
      if (!navigator.geolocation) {
        estado.textContent = 'Este navegador no permite obtener la ubicacion.';
        return;
      }
      estado.textContent = 'Buscando tu ubicacion...';
      navigator.geolocation.getCurrentPosition(function (pos) {
        var form = document.querySelector('#form-ubicacion');
        form.elements.latitud.value = pos.coords.latitude;
        form.elements.longitud.value = pos.coords.longitude;
        form.submit();
      }, function () {
        estado.textContent = 'No se pudo obtener la ubicacion. Revisa el permiso del navegador.';
      }, { enableHighAccuracy: true, timeout: 15000 });
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
