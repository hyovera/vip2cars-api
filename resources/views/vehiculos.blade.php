<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Vehículos - VIP2CARS</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h1 class="mb-4">Lista de Vehículos</h1>
    <a href="{{ url('/vehiculos/create') }}" class="btn btn-primary mb-3">Registrar Vehículo</a>

    <div class="table-responsive">
      <table class="table table-bordered table-striped" id="vehiculosTable">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Placa</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Cliente</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

  <!-- Modal para editar vehículo -->
  <div class="modal fade" id="editarVehiculoModal" tabindex="-1" aria-labelledby="editarVehiculoLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editarVehiculoLabel">Editar Vehículo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="formEditarVehiculo">
            <input type="hidden" id="vehiculoId">
            <div class="mb-3">
              <label for="placa" class="form-label">Placa</label>
              <input type="text" class="form-control" id="placa" required>
            </div>
            <div class="mb-3">
              <label for="marca" class="form-label">Marca</label>
              <input type="text" class="form-control" id="marca" required>
            </div>
            <div class="mb-3">
              <label for="modelo" class="form-label">Modelo</label>
              <input type="text" class="form-control" id="modelo" required>
            </div>
            <div class="mb-3">
              <label for="anio" class="form-label">Año</label>
              <input type="number" class="form-control" id="anio" required>
            </div>
            <div class="mb-3">
              <label for="cliente" class="form-label">Cliente</label>
              <input type="text" class="form-control" id="cliente" required>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" onclick="guardarCambios()">Guardar cambios</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS y dependencias -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const API_URL = "http://127.0.0.1:8000/api/vehiculos";

    async function cargarVehiculos() {
      try {
        const res = await fetch(API_URL);
        const data = await res.json();
        const tbody = document.querySelector("#vehiculosTable tbody");
        tbody.innerHTML = "";
        data.forEach(v => {
          tbody.innerHTML += `
            <tr>
              <td>${v.id}</td>
              <td>${v.placa}</td>
              <td>${v.marca}</td>
              <td>${v.modelo}</td>
              <td>${v.anio_fabricacion}</td>
              <td>${v.nombre_cliente} ${v.apellidos_cliente}</td>
              <td>
                <button onclick="abrirModal(${v.id})" class="btn btn-sm btn-warning me-1">Editar</button>
                <button onclick="eliminarVehiculo(${v.id})" class="btn btn-sm btn-danger">Eliminar</button>
              </td>
            </tr>
          `;
        });
      } catch (error) {
        console.error("Error al cargar los vehículos:", error);
      }
    }

    async function eliminarVehiculo(id) {
      if(confirm("¿Seguro que deseas eliminar este vehículo?")) {
        await fetch(`${API_URL}/${id}`, { method: "DELETE" });
        cargarVehiculos();
      }
    }

    // Abrir modal con datos del vehículo
    async function abrirModal(id) {
      const res = await fetch(`${API_URL}/${id}`);
      const v = await res.json();

      document.getElementById("vehiculoId").value = v.id;
      document.getElementById("placa").value = v.placa;
      document.getElementById("marca").value = v.marca;
      document.getElementById("modelo").value = v.modelo;
      document.getElementById("anio").value = v.anio_fabricacion;
      document.getElementById("cliente").value = `${v.nombre_cliente} ${v.apellidos_cliente}`;

      const modal = new bootstrap.Modal(document.getElementById('editarVehiculoModal'));
      modal.show();
    }

    async function guardarCambios() {
      const id = document.getElementById("vehiculoId").value;
      const data = {
        placa: document.getElementById("placa").value,
        marca: document.getElementById("marca").value,
        modelo: document.getElementById("modelo").value,
        anio_fabricacion: document.getElementById("anio").value,
        nombre_cliente: document.getElementById("cliente").value.split(" ")[0], // separar nombre y apellido
        apellidos_cliente: document.getElementById("cliente").value.split(" ").slice(1).join(" ")
      };

      await fetch(`${API_URL}/${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
      });

      // Cerrar modal
      const modal = bootstrap.Modal.getInstance(document.getElementById('editarVehiculoModal'));
      modal.hide();

      cargarVehiculos();
    }

    cargarVehiculos();
  </script>
</body>
</html>
