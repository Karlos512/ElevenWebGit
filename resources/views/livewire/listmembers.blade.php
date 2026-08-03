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

    <table class="table">
        <thead class="thead-dark" style="background-color: #0096D6 !important; color: #fff">
        <tr>
            <th scope="col" >Integrante</th>
            <th scope="col" >Cargo</th>
            <th scope="col">Posición</th>
            <th scope="col" class="text-center">Acciones</th>
        </tr>
        </thead>

            @forelse ($members as $item)
                <tbody>
                    <tr>
                        <td>{{ $item->nombre }} {{ $item->paterno }} {{ $item->materno }}</td>
                        <td>{{ $item->cargo }}</td>
                        <td>{{ $item->lugar }}</td>
                        <td>
                            <center>
                            <a href="{{ route('edit-miembro', $item->id) }}"><button class="btn btn-info" style="min-width: 40px !important;" ><center><img src="{{ asset('images/icons/pencil.svg') }}" /></center></button></a>
                            <button class="btn btn-danger" style="min-width: 40px !important;" wire:click="delete({{$item->id}})"><center><img src="{{ asset('images/icons/trash3-fill.svg') }}" /></center></button>
                            </center>
                        </td>
                    </tr>


                </tbody>
            @empty

            @endforelse


    </table>

    {{ $members->links('partials.pagination') }}
</div>
