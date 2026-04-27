const filtrosForm = document.getElementById("searchForm");
const filtrosMarca = document.getElementById("marca");
const filtrosPrecio = document.getElementById("precio");

function obtenerFiltros() {
  return {
    marca: filtrosMarca ? filtrosMarca.value.toLowerCase().trim() : "",
    precio: filtrosPrecio ? parseFloat(filtrosPrecio.value) : null
  };
}

function aplicarFiltros(coches) {
  const filtros = obtenerFiltros();

  return coches.filter((coche) => {
    const coincideMarca =
      !filtros.marca ||
      coche.marca.toLowerCase().includes(filtros.marca);

    const coincidePrecio =
      !filtros.precio ||
      Number(coche.precio) <= filtros.precio;

    return coincideMarca && coincidePrecio;
  });
}

function inicializarFiltros(cochesGlobal, renderCoches) {
  if (!filtrosForm) return;

  filtrosForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const cochesFiltrados = aplicarFiltros(cochesGlobal);
    renderCoches(cochesFiltrados);
  });
}