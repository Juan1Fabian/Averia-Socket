<?php

namespace App\Libraries;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class Notify implements MessageComponentInterface
{
  protected $clients;
  protected $users;

  public function __construct()
  {
    $this->clients = new \SplObjectStorage;
    $this->users = []; //Cada equipo conectado a esta transmisión
  }

  public function onOpen(ConnectionInterface $conn)
  {
    // Almacenar la nueva conexión
    $this->clients->attach($conn);
    $this->users[$conn->resourceId] = $conn;

    echo "Nueva conexión! ({$conn->resourceId})\n";

    // Notificar a todos los clientes
    $this->broadcast([
      'type' => 'system',
      'message' => "Usuario #{$conn->resourceId} se ha conectado",
      'total_users' => count($this->users)
    ]);
  }

  public function onMessage(ConnectionInterface $from, $msg)
  {
    $numRecv = count($this->clients) - 1;
    $data = json_decode($msg, true);

    // Mostrar datos en formato JSON según el tipo de mensaje
    if (isset($data['message'])) {
      if ($data['message'] === 'nuevoregistro') {
        $jsonOutput = [
          'action' => 'nueva_averia_registrada',
          'id' => $data['id'] ?? 'N/A',
          'cliente' => $data['cliente'] ?? 'N/A',
          'problema' => $data['problema'] ?? 'N/A',
          'fecha_hora' => $data['fecha_hora'] ?? 'N/A',
          'timestamp' => date('Y-m-d H:i:s'),
          'connection_id' => $from->resourceId
        ];
        
        echo "\n" . json_encode($jsonOutput, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
      } elseif ($data['message'] === 'averiaatendida') {
        $jsonOutput = [
          'action' => 'averia_marcada_como_atendida',
          'timestamp' => date('Y-m-d H:i:s'),
          'connection_id' => $from->resourceId
        ];
        
        echo "\n" . json_encode($jsonOutput, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
      }
    }

    // Preparar el mensaje para enviar - versión simplificada para notificaciones
    $response = [
      'type' => 'message',
      'user_id' => $from->resourceId,
      'message' => $data['message'] ?? $msg
    ];

    // Enviar a todos los clientes conectados
    $this->broadcast($response);
  }

  public function onClose(ConnectionInterface $conn)
  {
    // La conexión se cerró, remover de la lista
    $this->clients->detach($conn);
    unset($this->users[$conn->resourceId]);

    echo "Conexión {$conn->resourceId} se ha desconectado\n";

    // Notificar a todos
    $this->broadcast([
      'type' => 'system',
      'message' => "Usuario #{$conn->resourceId} se ha desconectado",
      'total_users' => count($this->users)
    ]);
  }

  public function onError(ConnectionInterface $conn, \Exception $e)
  {
    // Mostrar error en formato JSON
    $jsonOutput = [
      'action' => 'error_conexion',
      'connection_id' => $conn->resourceId,
      'error_message' => $e->getMessage(),
      'error_code' => $e->getCode(),
      'timestamp' => date('Y-m-d H:i:s')
    ];
    
    echo "\n" . json_encode($jsonOutput, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    
    $conn->close();
  }

  /**
   * Enviar mensaje a todos los clientes | TRANSMISIÓN
   */
  protected function broadcast($data, $exclude = null)
  {
    $message = json_encode($data);

    foreach ($this->clients as $client) {
      if ($exclude === null || $client !== $exclude) {
        $client->send($message);
      }
    }
  }

}