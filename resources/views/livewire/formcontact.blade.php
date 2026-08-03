<div class="mt-5" style="margin-right: 8%;">
    <input type="text" placeholder="Nombre"  wire:model="remitente" class="inputform">
    @error('remitente') <span class="error custom-error">{{ $message }}</span> @enderror
    <input type="text" placeholder="Correo Electronico"  wire:model="email" class="inputform">
    @error('email') <span class="error custom-error">{{ $message }}</span> <br> @enderror

    @if(!empty($successMessage))
    <div class="alert alert-eleven">
        {{ $successMessage }}
    </div>
@endif
    <button class="btn btn-lg mt-3 buttonform" wire:click="sendform" type="button">Enviar</button>
</div>
