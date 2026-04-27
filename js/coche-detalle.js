const detailContainer = document.getElementById("carDetail");

async function cargarDetalleCoche() {
  const params = new URLSearchParams(window.location.search);
  const id = params.get("id");

  if (!id) {
    detailContainer.innerHTML = "<p>No se ha indicado ningún coche.</p>";
    return;
  }

  try {
    const response = await fetch(`backend/coche-detalle.php?id=${id}`);
    const coche = await response.json();

    if (coche.error) {
      detailContainer.innerHTML = `<p>${coche.error}</p>`;
      return;
    }

    renderDetalle(coche);
  } catch (error) {
    detailContainer.innerHTML = "<p>Error al cargar el coche.</p>";
  }
}

function renderDetalle(coche) {
  detailContainer.innerHTML = `
    <figure class="car-detail__media">
      <img src="${coche.imagen_url}" alt="${coche.marca} ${coche.modelo}" />
    </figure>

    <article class="car-detail__content">
      <p class="eyebrow">${coche.estado}</p>
      <h1 class="car-detail__title">${coche.marca} ${coche.modelo}</h1>
      <p class="car-detail__variant">${coche.variante || ""}</p>
      <p class="car-detail__price">${formatearPrecio(coche.precio)}</p>

      <ul class="car-detail__specs">
        <li><strong>Primera matriculación:</strong> ${coche.fecha_primera_matriculacion || "No indicada"}</li>
        <li><strong>Kilómetros:</strong> ${formatearKm(coche.kilometros)}</li>
        <li><strong>Potencia:</strong> ${coche.potencia || "-"} CV</li>
        <li><strong>Cilindrada:</strong> ${coche.cilindrada || "-"} cc</li>
        <li><strong>Combustible:</strong> ${coche.combustible}</li>
        <li><strong>Transmisión:</strong> ${coche.transmision || "-"}</li>
        <li><strong>Emisiones:</strong> ${coche.emisiones || "-"} g/km</li>
        <li><strong>IVA deducible:</strong> ${Number(coche.iva_deducible) ? "Sí" : "No"}</li>
        <li><strong>País origen:</strong> ${coche.pais_origen || "-"}</li>
      </ul>

      <p class="car-detail__description">${coche.descripcion || ""}</p>

      <a class="button button--primary" href="index.html#contacto">
        Solicitar información
      </a>
    </article>
  `;
}

function formatearPrecio(precio) {
  return new Intl.NumberFormat("es-ES", {
    style: "currency",
    currency: "EUR"
  }).format(precio);
}

function formatearKm(km) {
  return new Intl.NumberFormat("es-ES").format(km) + " km";
}

document.addEventListener("DOMContentLoaded", () => {
  cargarDetalleCoche();

  const year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();
});