{{-- <x-modal :modalTitulo="$mdlTitle" :modalId="$mdlId" guardar="store"> --}}
    <div class="card-body">
        <div class="form-group" >
            <label for="name">Servicio</label>
            <select class="form-control" wire:model="idServicio"
                >
                <option value="">Seleccione un servicio</option>
                @foreach ($servicio as $serv)
                    <option value="{{$serv->id}}">
                        {{$serv->descripcion}}
                    </option>
                    
                @endforeach
            </select>
            
        </div>
        <br>
        <div class="form-group">
            <label for="txtEquipo">Equipo</label>
            <input type="text" class="form-control" id="txtEquipo" wire:model="ticket.equipo" required/>
        </div>
        <br>
        <div class="form-group">
            <label for="txtDescripcionProblema">Descripcion problema</label>
            <textarea class="form-control" id="txtDescripcionProblema" wire:model="ticket.detalleProblema" required></textarea>
        </div>
        <br>
        <div class="form-group">
            <label for="txtAnexo">Anexo telefonico</label>
            <input type="text" class="form-control" id="txtAnexo" wire:model="ticket.anexo"/>
        </div>
            
    </div>
{{-- </x-modal> --}}
