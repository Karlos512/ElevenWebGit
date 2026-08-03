<div>
    @if(!empty($successMessage))
    <div class="alert alert-success">
        {{ $successMessage }}
    </div>
    @endif
    @if(!empty($failMessage))
    <div class="alert alert-success">
        {{ $failMessage }}
    </div>
    @endif

    <style>
        button.btn {
        padding: unset !important;
        }
    </style>

    @livewireScripts
    <div class="row">
        <div class="col-12">
            <div class="form-group mt-3 mb-3 text-center">
                <label for="tipo">Tipo/Categoría:*</label>
                    <select wire:model="tipo" class="form-control" id="tipo">
                        <option value="">Selecciona una categoría</option>
                        <option value="gamer">Gaming</option>
                        <option value="influencer">Influencer</option>
                        <option value="novedades">Novedades</option>
                        <option value="news">Noticias</option>
                        <option value="entretenimiento">Entretenimiento</option>
                        <option value="marketing">Marketing</option>
                    </select>
            </div>
        </div>
    </div>

    {{-- <div class="row">
        <div class="col-12">
            <a href="{{ route('nuevo-post') }}"><button class="btn btn-info" style="min-width: 40px !important;" ><center><img src="{{ asset('images/icons/pencil.svg') }}" /></center></button></a>
        </div>
    </div> --}}

    <table class="table">
        <thead class="thead-dark" style="background-color: #0096D6 !important; color: #fff">
        <tr>
            <th scope="col" >Portada</th>
            <th scope="col" >Titulo</th>
            <th scope="col" >Tipo</th>
            <th scope="col" >Creación</th>
            {{-- <th scope="col" >Idioma</th> --}}
            <th scope="col" >Versiones </th>

            <th scope="col" class="text-center">Acciones</th>
        </tr>
        </thead>

            @forelse ($post as $item)
                <tbody>
                    <tr>
                        <td class="button">
                            <center><img src="{{ asset('storage/postsimages') }}/{{ $item->portada }}" alt="" width="40%" /></center>
                        </td>
                        <td>{{ $item->titulo }}</td>
                        <td>{{ $item->tipo }}</td>
                        {{-- <td>{{ $item->idioma }}</td> --}}
                        <td>{{ $item->created_at }}</td>

                        <td>
                            @if($item->versiones->count() > 0)

                                <div class="list-group">
                                    @foreach($item->versiones as $version)
                                    <center>
                                        <a href="{{ route('edit-post', $version->id) }}">
                                            <span class="badge bg-secondary rounded-pill" title="Pulsar para editar">
                                                {{ strtoupper($version->idioma) }}
                                            </span>
                                        </a>
                                    </center>

                                        {{-- <a href="{{ url('post/' . $version->slug . '?lang=' . $version->idioma) }}"
                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"> --}}

                                            {{-- <div>
                                                <strong>{{ $version->titulo }}</strong>
                                                <small class="d-block text-muted">{{ Str::limit($version->resumen, 50) }}</small>
                                            </div> --}}
                                        {{-- </a> --}}
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted small">No hay otras traducciones para este artículo.</p>
                            @endif
                        </td>


                        <td>
                            <center>

                                @if($item->versiones->count() > 0)

                                {{-- <div class="list-group"> --}}
                                    @foreach($item->versiones as $version)
                                        {{-- <a href="{{ route('edit-post', $version->id) }}">
                                            <span class="badge bg-secondary rounded-pill" title="Pulsar para editar">
                                                {{ strtoupper($version->idioma) }}
                                            </span>
                                        </a> --}}
                                    <a href="{{ route('edit-post', $version->id) }}"><button class="btn btn-info" style="min-width: 40px !important;" ><center>{{ strtoupper($version->idioma) }}<img src="{{ asset('images/icons/pencil.svg') }}" /></center></button></a>

                                    @endforeach
                                {{-- </div> --}}
                            @else
                                <p class="text-muted small">No hay otras traducciones para este artículo.</p>
                            @endif

                            {{-- <a href="{{ route('edit-post', $item->id) }}"><button class="btn btn-info" style="min-width: 40px !important;" ><center><img src="{{ asset('images/icons/pencil.svg') }}" /></center></button></a> --}}
                            <button class="btn btn-danger" style="min-width: 40px !important;" wire:click="delete({{$item->id}})"><center><img src="{{ asset('images/icons/trash3-fill.svg') }}" /></center></button>
                            @if($item->versiones->count() < 3)
                                <button class="btn btn-success" style="min-width: 40px !important;" wire:click="translatePost({{$item->id}}, '{{ $item->idioma }}')">TR</button>
                            @endif
                            {{-- <button class="btn btn-success" style="min-width: 40px !important;" wire:click="changeLanguage({{$item->id}}, 'es' )">ES</button>
                            <button class="btn btn-success" style="min-width: 40px !important;" wire:click="changeLanguage({{$item->id}}, 'en' )">EN</button>
                            <button class="btn btn-success" style="min-width: 40px !important;" wire:click="changeLanguage({{$item->id}}, 'pt' )">PT</button> --}}
                            </center>
                        </td>
                    </tr>


                </tbody>
            @empty

            @endforelse


    </table>

    {{ $post->links('partials.pagination') }}
</div>
