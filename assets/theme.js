(function () {
  var dead = {
    grano: '/producto/bourbon-rosado',
    ediciones: '/producto/caturra',
    kits: '/producto/castillo'
  };
  var labels = {
    grano: 'Bourbon Rosado',
    ediciones: 'Caturra',
    kits: 'Castillo'
  };

  var linea = new URLSearchParams(window.location.search).get('linea');
  if (linea && dead[linea]) {
    window.location.replace(dead[linea]);
    return;
  }

  var menus = '.chips a[href*="linea="], .footer a[href*="linea="], .sheet__panel a[href*="linea="]';
  document.querySelectorAll(menus).forEach(function (link) {
    var href = link.getAttribute('href') || '';
    Object.keys(dead).forEach(function (key) {
      if (href.indexOf('linea=' + key) === -1) return;
      link.textContent = labels[key];
      link.setAttribute('href', dead[key]);
    });
  });

  document.querySelectorAll('.chips a[href="/producto/castillo"], .footer a[href="/producto/castillo"], .sheet__panel a[href="/producto/castillo"]').forEach(function (link) {
    var next = link.nextElementSibling;
    if (next && (next.getAttribute('href') || '').indexOf('tipica') !== -1) return;
    var tipica = document.createElement('a');
    tipica.href = '/producto/tipica';
    tipica.textContent = 'Típica';
    if (link.className) tipica.className = link.className;
    link.after(tipica);
  });

  function asLink(node, href) {
    if (!node || node.tagName === 'A') return;
    var link = document.createElement('a');
    link.className = node.className;
    link.href = href;
    link.innerHTML = node.innerHTML;
    node.replaceWith(link);
  }

  var stories = document.querySelectorAll('.variety-card');
  var storyHrefs = ['/historia', '/origen', '/tienda'];
  stories.forEach(function (node, index) {
    if (storyHrefs[index]) asLink(node, storyHrefs[index]);
  });

  var guides = {
    'Preparación': '/preguntas#preparacion',
    'Conservación': '/preguntas#conservacion',
    'El café': '/producto/bourbon-rosado',
    'En casa': '/preguntas#en-casa'
  };
  document.querySelectorAll('.guide-grid article, .guide-grid a').forEach(function (node) {
    var title = node.querySelector('h3');
    if (!title || !guides[title.textContent.trim()]) return;
    asLink(node, guides[title.textContent.trim()]);
  });

  document.querySelectorAll('form.search').forEach(function (form) {
    if (form.querySelector('button')) return;
    var button = document.createElement('button');
    button.type = 'submit';
    button.className = 'btn';
    button.textContent = 'Buscar';
    form.appendChild(button);
  });

  document.querySelectorAll('.prose section').forEach(function (section) {
    var heading = section.querySelector('h2');
    if (!heading || section.querySelector('details')) return;
    var ids = {
      '¿Cuál es el café?': 'preparacion',
      '¿Qué se puede afirmar del sabor?': 'sabor',
      '¿El pedido ya cobra la tarjeta?': 'pago',
      '¿Cuánto cuesta el envío?': 'envio',
      '¿Dónde están?': 'en-casa'
    };
    var details = document.createElement('details');
    details.className = 'faq';
    details.id = ids[heading.textContent.trim()] || '';
    if (details.id && window.location.hash === '#' + details.id) details.open = true;
    var summary = document.createElement('summary');
    summary.textContent = heading.textContent;
    details.appendChild(summary);
    heading.remove();
    while (section.firstChild) details.appendChild(section.firstChild);
    section.appendChild(details);
  });

  if (window.location.hash) {
    var target = document.querySelector(window.location.hash);
    if (target && target.tagName === 'DETAILS') target.open = true;
  }

  var contact = document.querySelector('[data-contact]');
  if (contact) {
    contact.addEventListener('submit', function (event) {
      event.preventDefault();
      var name = (contact.querySelector('[name=nombre]').value || '').trim();
      var message = (contact.querySelector('[name=mensaje]').value || '').trim();
      if (!message) {
        var note = contact.querySelector('[data-contact-note]');
        if (!note) {
          note = document.createElement('p');
          note.className = 'field-error';
          note.setAttribute('data-contact-note', '');
          contact.appendChild(note);
        }
        note.textContent = 'Escribe el mensaje antes de abrir WhatsApp.';
        return;
      }
      var text = 'Hola, soy ' + (name || 'alguien interesado en el café') + '. ' + message;
      window.open(contact.getAttribute('data-wa') + encodeURIComponent(text), '_blank', 'noopener');
    });
  }

  var news = document.querySelector('[data-news]');
  if (news) {
    news.addEventListener('submit', function (event) {
      event.preventDefault();
      var input = news.querySelector('input');
      var note = news.querySelector('[data-news-note]');
      if (!input || !input.value.trim()) return;
      try {
        localStorage.setItem('narino-news', input.value.trim());
      } catch (error) {
        /* el navegador puede bloquear el almacenamiento */
      }
      if (note) note.textContent = 'Quedó anotado. En el carrito usa el cupón BIENVENIDA10 y tienes 10% en los productos.';
    });
  }
})();
