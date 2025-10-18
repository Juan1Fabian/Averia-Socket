<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Avería</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2">Registrar</h1>
                    <a href="<?= base_url('averias') ?>" class="btn btn-secondary">
                        Volver a la Lista
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <!-- Notificaciones WebSocket -->
                        <div class="alert d-none" id="notificacion">
                            <strong>Aviso</strong>
                            <span id="comentario">No se pudo guardar el registro</span>
                        </div>

                        <form id="form-averias" autocomplete="off">
                            
                            <div class="mb-3">
                                <label for="cliente" class="form-label">Cliente</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="cliente" 
                                       name="cliente" 
                                       maxlength="50" 
                                       required autofocus>
                                <div class="form-text" id="cliente-counter">Máximo 50 caracteres</div>
                            </div>

                            <div class="mb-3">
                                <label for="problema" class="form-label">Descripción del Problema</label>
                                <textarea class="form-control" 
                                          id="problema" 
                                          name="problema" 
                                          rows="3" 
                                          maxlength="100" 
                                          required></textarea>
                                <div class="form-text" id="problema-counter">Máximo 100 caracteres</div>
                            </div>

                            <div class="mb-3">
                                <label for="fecha_hora" class="form-label">Fecha y Hora</label>
                                <input type="datetime-local" 
                                       class="form-control" 
                                       id="fecha_hora" 
                                       name="fecha_hora" 
                                       required>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="<?= base_url('averias') ?>" class="btn btn-secondary me-md-2">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Registrar
                                </button>
                            </div>
                        </form>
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

      const cliente = document.getElementById('cliente')
      const problema = document.getElementById('problema')
      const fecha_hora = document.getElementById('fecha_hora')
      const formulario = document.getElementById('form-averias')
      const notificacion = document.getElementById('notificacion')
      const comentario = document.getElementById('comentario')

      // Establecer fecha actual por defecto
      fecha_hora.value = new Date().toISOString().slice(0, 16);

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

      function sendMessage(message, extraData = null) {
        if (conn.readyState == WebSocket.OPEN) {
          const data = {
            message: message,
            ...extraData
          }
          conn.send(JSON.stringify(data))
        }
      }

      async function registrar() {
        const data = {
          cliente: cliente.value,
          problema: problema.value,
          fecha_hora: fecha_hora.value
        }

        const response = await fetch(`<?= base_url('public/api/averias/registrar') ?>`, {
          method: 'post',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        })

        const result = await response.json()
        notificacion.classList.remove('d-none')

        if (result.success) {
          // Enviar datos completos por WebSocket
          sendMessage('nuevoregistro', {
            cliente: data.cliente,
            problema: data.problema,
            fecha_hora: data.fecha_hora,
            id: result.id
          })
          
          notificacion.classList.remove('alert-danger')
          notificacion.classList.add('alert-success')
          comentario.textContent = result.message || 'Avería registrada correctamente'
          
          // Dar tiempo suficiente para que el JSON se procese en el servidor
          // antes de redirigir a la lista
          setTimeout(() => {
            window.location.href = '<?= base_url('averias') ?>';
          }, 3000); // Aumentado a 3 segundos para dar tiempo al procesamiento
        } else {
          notificacion.classList.remove('alert-success')
          notificacion.classList.add('alert-danger')
          comentario.textContent = result.message || 'No se pudo completar el proceso'
        }
      }

      // Contador de caracteres
      cliente.addEventListener('input', function() {
        const remaining = 50 - this.value.length;
        const counter = document.getElementById('cliente-counter');
        counter.textContent = `${remaining} caracteres restantes`;
        counter.className = remaining < 10 ? 'form-text text-warning' : 'form-text text-muted';
      });

      problema.addEventListener('input', function() {
        const remaining = 100 - this.value.length;
        const counter = document.getElementById('problema-counter');
        counter.textContent = `${remaining} caracteres restantes`;
        counter.className = remaining < 20 ? 'form-text text-warning' : 'form-text text-muted';
      });

      formulario.addEventListener("submit", (event) => {
        event.preventDefault()

        if (confirm("¿Está seguro de guardar?")) {
          registrar()
        }
      })

      connect()

    })
  </script>

</body>

</html>
