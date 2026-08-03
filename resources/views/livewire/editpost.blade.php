<div>

    <div>
        <div>

                @livewireScripts

                    <div class="col-xs-12">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="titulo">Titulo:*</label><br>
                                        <input type="text" wire:model="titulo" class="form-control" id="colorpagina" placeholder="Titulo del post"/>
                                        @error('titulo') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="titulo">Slug:*</label><br>
                                        <input type="text" wire:model="slug" class="form-control" id="colorpagina" placeholder="Slug"/>
                                        @error('slug') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mt-5">
                                        <label for="articulo">articulo:*</label>
                                        <textarea  wire:model="articulo" class="form-control"  cols="30" rows="10" placeholder="Escriba aquí el conteido total del post"></textarea>
                                        @error('articulo') <span class="error">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group mt-5">
                                        <label for="resumen">resumen:*</label>
                                        <textarea  wire:model="resumen" class="form-control"  cols="30" rows="10" placeholder="Escriba aquí un resumen acerca de este articulo max. 200 caracteres"></textarea>
                                        @error('resumen') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>


                            <div class="row">

                                <div class="col-md-12">
                                    @if(is_string($portada))

                                    Portada Preview:
                                        <img src="{{ asset('storage/postsimages') }}/{{ $portada }}" class="mt-3">
                                    @else
                                        <img src="{{ $portada->temporaryUrl() }}" class="mt-3">
                                    @endif


                                    <div class="form-group mt-5">
                                        <label for="portada">Portada:*</label>
                                        <input type="file" wire:model="portada" class="form-control" id="file_cartel" >
                                        @error('portada') <span class="error">{{ $message }}</span> @enderror
                                    </div>

                                    @if (is_string($img1))
                                    Imagen 1 Preview:
                                        <img src="{{ asset('storage/postsimages') }}/{{ $img1 }}" class="mt-3">
                                    @else
                                        <img src="{{ $img1->temporaryUrl() }}" class="mt-3" width="30%">
                                    @endif

                                    <div class="form-group mt-5">
                                        <label for="img1">Imagen 1:*</label>
                                        <input type="file" wire:model="img1" class="form-control" id="file_cartel" >
                                        @error('img1') <span class="error">{{ $message }}</span> @enderror
                                    </div>

                                    @if (is_string($img2))
                                    Imagen 2 Preview:
                                        <img src="{{ asset('storage/postsimages') }}/{{ $img2 }}" class="mt-3">
                                    @else
                                        <img src="{{ $img2->temporaryUrl() }}" class="mt-3" width="30%">
                                    @endif

                                    <div class="form-group mt-5">
                                        <label for="img2">Imagen 2:*</label>
                                        <input type="file" wire:model="img2" class="form-control" id="file_cartel" >
                                        @error('img2') <span class="error">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group mt-5">
                                        <label for="tipo">Tipo/Categoría:*</label>
                                        <select wire:model="tipo" class="form-control" id="listmarcas">
                                            <option value="">Selecciona una categoría</option>
                                            <option value="CULTURA DIGITAL">CULTURA DIGITAL</option>
                                            <option value="BEHIND THE SCENES">BEHIND THE SCENES</option>
                                            <option value="VOCES DEL EQUIPO">VOCES DEL EQUIPO</option>
                                            <option value="NEWS ELEVEN">NEWS ELEVEN</option>
                                            <option value="PERSPECTIVA ESTRATEGICA">PERSPECTIVA ESTRATEGICA</option>
                                        </select>
                                        @error('tipo') <span class="error">{{ $message }}</span> @enderror
                                    </div>


                                    {{-- <div class="form-group mt-5">
                                        <label for="idioma">Idioma:*</label>
                                        <select wire:model="idioma" class="form-control" id="listmarcas">
                                            <option value="">Idioma de la nota</option>
                                            <option value="es">ES</option>
                                            <option value="en">EN</option>
                                            <option value="pt">PT</option>
                                        </select>
                                        @error('idioma') <span class="error">{{ $message }}</span> @enderror
                                    </div> --}}


                                </div>
                            </div>

                        @if(!empty($successMessage))
                        <div class="alert alert-success">
                            {{ $successMessage }}
                        </div>
                        @endif

                <button class="btn btn-success btn-lg pull-right mt-5" wire:click="submitForm" type="button">Guardar</button>
                <br>
                <a class="btn btn-primary btn-md pull-right mt-5" href="{{ route('lista-post') }}">Cancelar</a>

        </div>
    </div>


</div>
