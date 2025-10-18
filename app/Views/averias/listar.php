<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Averías Pendientes</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2">Averías Pendientes</h1>
                    <div>
                        <a href="<?= base_url('averias/solucionadas') ?>" class="btn btn-outline-success me-2">
                            Ver Solucionadas
                        </a>
                        <a href="<?= base_url('averias/registrar') ?>" class="btn btn-primary">
                            Registrar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Averías -->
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
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-averias-body">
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
      const cuerpoTabla = document.querySelector('#tabla-averias-body')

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
          if (data.message === "nuevoregistro"){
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
          const response = await fetch(`<?= base_url('public/api/averias/listar') ?>`, { method: 'get' })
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
              
              const actionCell = row.insertCell()
              const btnAtender = document.createElement('button')
              btnAtender.textContent = 'Atender'
              btnAtender.className = 'btn btn-sm btn-success'
              btnAtender.onclick = () => marcarAtendida(averia.id)
              actionCell.appendChild(btnAtender)
            });
          } else {
            const row = cuerpoTabla.insertRow()
            const cell = row.insertCell()
            cell.colSpan = 5
            cell.className = 'text-center py-4 text-muted'
            cell.innerHTML = '<h5>No hay averías pendientes</h5><p>Todas las averías han sido atendidas.</p>'
          }
        } catch (error) {
          console.error('Error al obtener datos:', error)
        }
      }

      async function marcarAtendida(id) {
        if (confirm('¿Está seguro de marcar esta avería como atendida?')) {
          try {
            const response = await fetch(`<?= base_url('public/api/averias/atender/') ?>${id}`, {
              method: 'PUT',
              headers: { 'Content-Type': 'application/json' }
            })
            
            const result = await response.json()
            
            if (result.success) {
              obtenerDatos() // Refrescar la tabla
              
              // Enviar notificación WebSocket de avería atendida
              if (conn && conn.readyState === WebSocket.OPEN) {
                conn.send(JSON.stringify({message: 'averiaatendida'}))
              }
              
              alert('Avería marcada como solucionada')
            } else {
              alert('Error: ' + result.message)
            }
          } catch (error) {
            alert('Error al procesar la solicitud')
          }
        }
      }

      obtenerDatos()
      connect()
    })
  </script>
</body>
</html>