<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Averías Solucionadas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
</head>

<body class="bg-light">
    <div class="container py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2">Averías Solucionadas</h1>
                    <div>
                        <a href="<?= base_url('averias') ?>" class="btn btn-outline-primary me-2">
                            Ver Pendientes
                        </a>
                        <a href="<?= base_url('averias/registrar') ?>" class="btn btn-primary">
                            Registrar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Averías Solucionadas -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Cliente</th>
                                        <th>Problema</th>
                                        <th>Fecha y Hora</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-solucionadas-body">
                                    <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    document.addEventListener("DOMContentLoaded", () => {
      let conn = null;
      const cuerpoTabla = document.querySelector('#tabla-solucionadas-body')

      function connect() {
        //1. Objeto conexión
        conn = new WebSocket('ws://localhost:8080')

        //2. Apertura de conexión
        conn.onopen = function (e) {
          console.log("Conexión establecida")
        }

        //3. Envío de mensaje
        conn.onmessage = function (e) {
          const data = JSON.parse(e.data)
          console.log(data)
          // Actualizar cuando hay cambios
          if (data.message === "nuevoregistro" || data.message === "averiaatendida"){
            obtenerDatos()
          }
        }

        //4. Cierre de comunicación
        conn.onclose = function (e) {
          console.log("Conexión finalizada")
          setTimeout(connect, 3000)
        }

        //5. Manejo de errores
        conn.onerror = function (e) {
          console.error("Problemas en la conexión")
        }
      }

      async function obtenerDatos() {
        try {
          const response = await fetch(`<?= base_url('public/api/averias/solucionadas') ?>`, { method: 'get' })
          const averias = await response.json()

          cuerpoTabla.innerHTML = ''

          if (averias.length > 0) {
            averias.forEach(averia => {
              const row = cuerpoTabla.insertRow()

              row.insertCell().textContent = averia.id
              row.insertCell().textContent = averia.cliente
              row.insertCell().textContent = averia.problema
              
              // Formatear fecha
              const fecha = new Date(averia.fecha_hora)
              row.insertCell().textContent = fecha.toLocaleString('es-ES')
              
              const statusCell = row.insertCell()
              statusCell.innerHTML = '<span class="badge bg-success">Solucionada</span>'
            });
          } else {
            const row = cuerpoTabla.insertRow()
            const cell = row.insertCell()
            cell.colSpan = 5
            cell.className = 'text-center py-4 text-muted'
            cell.innerHTML = '<h5>No hay averías solucionadas</h5><p>Aún no se han solucionado averías.</p>'
          }
        } catch (error) {
          console.error('Error al obtener datos:', error)
        }
      }

      obtenerDatos()
      connect()
    })
  </script>
</body>
</html>