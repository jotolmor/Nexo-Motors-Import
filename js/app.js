const container = document.getElementById("vehiclesContainer");
const form = document.getElementById("searchForm");

let cochesGlobal = [];

async function cargarCoches() {
  try {
    const response = await fetch("backend/coches-listar.php");
    const coches = await response.json();

    cochesGlobal = coches;
    renderCoches(coches);
  } catch (error) {
    container.innerHTML = "<p>No se han podido cargar los coches.</p>";
  }
}

function renderCoches(coches) {
  container.innerHTML = "";

  if (!coches.length) {
    container.innerHTML = `
      <div class="empty-state">
        <h3>No hay coches disponibles con esos filtros</h3>
        <p>Contacta con nosotros y buscamos uno adaptado a tus preferencias.</p>
        <a class="button button--primary" href="#contacto">Solicitar búsqueda personalizada</a>
      </div>
    `;
    return;
  }

  coches.forEach((coche) => {
    const estadoClase = coche.estado
      ? coche.estado.toLowerCase().replace(" ", "-")
      : "disponible";

    const mensajeWhatsapp = encodeURIComponent(
      `Hola, me interesa el ${coche.marca} ${coche.modelo} ${coche.variante || ""} que he visto en nexomotorsimport.com`
    );

    const card = document.createElement("article");
    card.className = "vehicle-card vehicle-card--premium";

    card.innerHTML = `
      <div class="vehicle-card__media">
        <img class="vehicle-card__image" src="${coche.imagen_url}" alt="${coche.marca} ${coche.modelo}" />
        <span class="vehicle-card__badge vehicle-card__badge--${estadoClase}">
          ${coche.estado || "Disponible"}
        </span>
      </div>

      <div class="vehicle-card__body">
        <div class="vehicle-card__heading">
          <div>
            <h3 class="vehicle-card__title">${coche.marca} ${coche.modelo}</h3>
            <p class="vehicle-card__variant">${coche.variante || "Vehículo de importación"}</p>
          </div>

          <p class="vehicle-card__price">${formatearPrecio(coche.precio)}</p>
        </div>

        <ul class="vehicle-card__specs vehicle-card__specs--premium">
          <li>${formatearFecha(coche.fecha_primera_matriculacion)}</li>
          <li>${formatearKm(coche.kilometros)}</li>
          <li>${coche.combustible}</li>
          <li>${coche.transmision || "Cambio -"}</li>
          <li>${coche.potencia || "-"} CV</li>
          <li>${coche.pais_origen || "Europa"}</li>
        </ul>

        <div class="vehicle-card__meta">
          <span>${Number(coche.iva_deducible) ? "IVA deducible" : "IVA no deducible"}</span>
          <span>Transporte y matriculación disponibles</span>
        </div>

        <div class="vehicle-card__actions">
          <a class="button button--card" href="coche.html?id=${coche.id}">
            Ver detalles
          </a>

          <a class="button button--whatsapp" href="https://wa.me/34000000000?text=${mensajeWhatsapp}" target="_blank" rel="noopener">
            WhatsApp
          </a>
        </div>
      </div>
    `;

    container.appendChild(card);
  });
}

form.addEventListener("submit", (event) => {
  event.preventDefault();

  const marca = document.getElementById("marca").value.toLowerCase().trim();
  const precio = parseFloat(document.getElementById("precio").value);

  const filtrados = cochesGlobal.filter((coche) => {
    const coincideMarca = !marca || coche.marca.toLowerCase().includes(marca);
    const coincidePrecio = !precio || Number(coche.precio) <= precio;

    return coincideMarca && coincidePrecio;
  });

  renderCoches(filtrados);
});

function formatearPrecio(precio) {
  return new Intl.NumberFormat("es-ES", {
    style: "currency",
    currency: "EUR"
  }).format(precio);
}

function formatearKm(km) {
  return new Intl.NumberFormat("es-ES").format(km) + " km";
}

function formatearFecha(fecha) {
  if (!fecha) return "Sin fecha";
  return new Date(fecha).getFullYear();
}

document.addEventListener("DOMContentLoaded", () => {
  cargarCoches();

  const year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();
});