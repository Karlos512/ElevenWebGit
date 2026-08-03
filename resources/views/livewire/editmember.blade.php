<div>

    <div>
        <div>
                @livewireScripts

                    <div class="col-xs-12">
                        <div class="col-md-12">

                            <div class="row">
                                <div class="col-4"></div>
                                <div class="col-4">
                                    <div class="card" style="width: 18rem;">
                                        @if(is_string($foto))
                                        Preview:
                                            <img src="{{ asset('storage/teamimages') }}/{{ $foto }}" class="mt-3">
                                        @else
                                            <img src="{{ $foto->temporaryUrl() }}" class="mt-3">
                                        @endif
                                        <div class="card-body">
                                          <h5 class="card-title">{{$nombre}} {{$paterno}} {{$materno}}</h5>
                                          <p class="card-text text-center">{{$cargo}}</p>
                                        </div>
                                      </div>
                                </div>
                                <div class="col-4"></div>

                                <div class="col-md-12">
                                    <div class="form-group mt-5">
                                        <label for="foto">Foto:*</label>
                                        <input type="file" wire:model="foto" class="form-control" id="file_cartel" >
                                        @error('foto') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                {{-- <div class="col-md-12">
                                    @if(is_string($foto))
                                    Preview:
                                        <img src="{{ asset('storage/teamimages') }}/{{ $foto }}" class="mt-3">
                                    @else
                                        <img src="{{ $foto->temporaryUrl() }}" class="mt-3">
                                    @endif

                                    <div class="form-group mt-5">
                                        <label for="foto">Foto:*</label>
                                        <input type="file" wire:model="foto" class="form-control" id="file_cartel" >
                                        @error('foto') <span class="error">{{ $message }}</span> @enderror
                                    </div>

                                </div> --}}
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="nombre">Nombre:*</label><br>
                                        <input type="text" wire:model="nombre" class="form-control" id="colorpagina" placeholder="Nombre(s)"/>
                                        @error('nombre') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="paterno">Apellido Paterno:*</label><br>
                                        <input type="text" wire:model="paterno" class="form-control" id="colorpagina" placeholder="Apellido Paterno"/>
                                        @error('paterno') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="materno">Apellido Materno:*</label><br>
                                        <input type="text" wire:model="materno" class="form-control" id="colorpagina" placeholder="Apellido Materno"/>
                                        @error('materno') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="departamento">Departamento:*</label><br>
                                        {{-- <input type="text" wire:model="cargo" class="form-control" id="colorpagina" placeholder="Cargo"/> --}}
                                        <select wire:model="depto" class="form-control">
                                            <option value="">Selecciona el departamento</option>
                                            <option value="DIRECTIVE">DIRECTIVE</option>
                                            <option value="TEAM HUMAN RESOURCES">HUMAN RESOURCES </option>
                                            <option value="TEAM ACCOUNTS MANAGEMENT">ACCOUNTS MANAGEMENT</option>
                                            <option value="TEAM SOCIAL MEDIA & CONTENTS">SOCIAL MEDIA & CONTENT</option>
                                            <option value="TEAM ADMINISTRATION">ADMINISTRATION</option>
                                            <option value="TEAM CREATIVE">CREATIVE</option>
                                            <option value="TEAM DEVELOPMENT & IT">DEVELOPMENT & IT</option>
                                            <option value="TEAM PAID MEDIA">PAID MEDIA</option>
                                            <option value="TEAM PUBLIC RELATIONS">PUBLIC RELATIONS</option>
                                        </select>
                                        @error('departamento') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="cargo">Puesto/Cargo:*</label><br>
                                        <input type="text" wire:model="cargo" class="form-control" id="colorpagina" placeholder="Cargo"/>
                                        @error('cargo') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group mt-5">
                                        <label for="lugar">Posición:*</label><br>
                                        <select wire:model="lugar" class="form-control" id="listmarcas">
                                            <option value="">Selecciona la posición deseada</option>
                                            @for ($i = 1; $i <= $size; $i++)
                                            <option value="{{$i}}">{{$i}}</option>
                                            @endfor
                                            {{-- @foreach ($size as $item)
                                                    <option value="{{ $item->nombre_marca }}/{{ $item->imagen_marca}}">{{ $item->nombre_marca }}</option>
                                            @endforeach --}}
                                        </select>
                                        @error('lugar') <span class="error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                        @if(!empty($successMessage))
                        <div class="alert alert-success">
                            {{ $successMessage }}
                        </div>
                        @endif

                <button class="btn btn-success btn-lg pull-right mt-5" wire:click="submitForm" type="button">Guardar</button>
                <br>
                <a class="btn btn-primary btn-md pull-right mt-5" href="{{ route('lista-miembros') }}">Cancelar</a>
        </div>
    </div>


</div>
