<x-layout.app>
    <div>
        <h1>Criar um link</h1>

        @if ($message = session()->get('messagem'))
            <div>{{$message}}</div>
        @endif

        <form action="{{ route('links.create') }}" method="post">
            @csrf
            <div>
                <input type='name' name="name" placeholder="Name" value="{{ old('name') }}" />
                @error('name')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>
            <div>
                <input type='link' name="link" placeholder="Link" value="{{ old('link') }}" />
                @error('link')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>

            <button>Salvar</button>
        </form>
    </div>
</x-layout.app>