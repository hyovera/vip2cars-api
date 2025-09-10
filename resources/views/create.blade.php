<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Vehículo</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h1 class="mb-4">Registrar Vehículo</h1>

    <form id="vehiculoForm">
      <div class="mb-3">
        <label class="form-label">Placa</label>
        <input type="text" name="placa" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Marca</label>
        <input type="text" name="marca" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Modelo</label>
        <input type="text" name="modelo" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Año</label>
        <input type="number" name="anio_fabricacion" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nombre Cliente</label>
        <input type="text" name="nombre_cliente" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Apellidos Cliente</label>
        <input type="text" name="apellidos_cliente" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Documento Cliente</label>
        <input type="text" name="documento_cliente" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" name="correo_cliente" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono_cliente" class="form-control">
      </div>

      <button type="submit" class="btn btn-success">Guardar</button>
      <a href="{{ url('/vehiculos-vista') }}" class="btn btn-secondary ms-2">Volver</a>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const API_URL = "http://127.0.0.1:8000/api/vehiculos";

    document.getElementById("vehiculoForm").addEventListener("submit", async function(e) {
      e.preventDefault();
      const formData = Object.fromEntries(new FormData(this));

      try {
        const res = await fetch(API_URL, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(formData)
        });

        if(res.ok) {
          alert("Vehículo registrado con éxito!");
          window.location.href = "/vehiculos-vista";
        } else {
          alert("Error al registrar el vehículo.");
        }
      } catch (error) {
        console.error("Error:", error);
        alert("Error de conexión con la API.");
      }
    });
  </script>
</body>
</html>
