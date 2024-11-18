{{-- @php
    $txtActualiza = $
@endphp --}}
<x-modal :modalTitulo="$tituloModal">
    
        <div class="row">
            <table class="table table-sm">
                <tr>
                    <th class="fw-bolder">Fecha creacion</th>
                    <td>{{ date('d/m/Y H:i', strtotime($ticket->fechaCreacion)) }}</td>         
                </tr>
                <tr>
                    <td class="fw-bolder">Solicita:</td>
                    <td>{{ $ticket->personalSolicita?->nombreCompleto() }}</td>
                </tr>
                <tr>
                    <th class="fw-bolder">Servicio</th>
                    <td>{{ $ticket->servicio?->descripcion }}</td>
                </tr>
                <tr>
                    <th class="fw-bolder">Equipo</th>
                    <td>{{ $ticket->equipo }}</td>
                </tr>
                <tr>
                    <th class="fw-bolder">Descripcion</th>
                    <td>{{ $ticket->detalleProblema }}</td>
                </tr>
                <tr>
                    <th class="fw-bolder">Estado</th>
                    <td>
                        <span class="{{ $ticket->estado?->class }}">{{ $ticket->estado?->descripcion }}</span>
                    </td>
                </tr>
                <tr>
                    <th class="fw-bolder">Observaciones</th>
                    <td>{{ $ticket->observaciones }}</td>
                </tr>
                <tr>
                    <th class="fw-bolder">Anexo</th>
                    <td>
                        {{ $ticket->anexo }}
                    </td>
                </tr>
                @if (!in_array($ticket->idEstadoTicket, [1,5]))
                    <tr>
                        <th class="fw-bolder">Atiende</th>
                        <td>
                            {{ $ticket->personalAtiende?->nombreCompleto() }}
                        </td>
                    </tr>
                @endif
            </table>
                
        </div>
  
    

    @slot('modalFooter')

    @endslot

</x-modal>