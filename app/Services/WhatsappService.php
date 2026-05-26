<?php

namespace App\Services;

use App\Models\Turno;
use App\Models\WhatsappLog;

/**
 * Servicio de envío por WhatsApp.
 *
 * Actualmente usa un mock. Para conectar la API real (Twilio, Meta Cloud API, etc.)
 * reemplaza el método enviarMensaje() con la llamada HTTP correspondiente.
 */
class WhatsappService
{
    public function enviarTurno(Turno $turno): bool
    {
        if (!$turno->numero_telefono) {
            return false;
        }

        try {
            $mensaje = $this->construirMensaje($turno);
            $enviado = $this->enviarMensaje($turno->numero_telefono, $mensaje);

            WhatsappLog::create([
                'turno_id'        => $turno->id,
                'numero_telefono' => $turno->numero_telefono,
                'estado'          => $enviado ? 'enviado' : 'fallido',
                'error'           => $enviado ? null : 'El proveedor rechazó el envío.',
            ]);

            return $enviado;

        } catch (\Exception $e) {
            // FA-01: registrar el fallo sin interrumpir el flujo
            WhatsappLog::create([
                'turno_id'        => $turno->id,
                'numero_telefono' => $turno->numero_telefono,
                'estado'          => 'fallido',
                'error'           => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function construirMensaje(Turno $turno): string
    {
        $tipo = $turno->tipoPoblacion->nombre ?? 'Atención';
        return "Hola, su turno en el punto de atención es *{$turno->codigo}* para {$tipo}. "
             . "Por favor espere a ser llamado. Gracias.";
    }

    /**
     * Aquí va la llamada real a la API de WhatsApp.
     * Por ahora simula éxito siempre (retorna true).
     *
     * Ejemplo con Twilio:
     *   $client = new \Twilio\Rest\Client($sid, $token);
     *   $client->messages->create("whatsapp:+57{$telefono}", [...]);
     */
    private function enviarMensaje(string $telefono, string $mensaje): bool
    {
        // --- REEMPLAZAR CON API REAL ---
        return true;
        // --- FIN MOCK ---
    }
}
