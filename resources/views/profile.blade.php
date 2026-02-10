<x-layout.app>
    <div>
        <h1>Profile</h1>

        @if ($messagem = session('messagem'))
            <div>{{ $messagem }}</div>
        @endif

        <form action="{{ route('profile') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- preciso executar o comando: php artisan storage:link para que o diretório seja disponibilizado. Senão vai dar erro 404 na foto-->
            <img src="/storage/{{ $user->photo }}" alt="Profile">
            <div>
                <input type='file' name="photo" />
            </div>
            <br>
            <div>
                <input type='name' name="name" placeholder="Nome" value="{{ old('name', $user->name) }}" />
                @error('name')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>
            <div>
                <textarea type='description' name="description" placeholder="Breve Resumo">{{ old('description', $user->description) }}</textarea>
                @error('description')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>
            <div>
                <span>biolinks.com.br/</span>
                <input type='handler' name="handler" placeholder="@seulink" value="{{ old('handler', $user->handler) }}" />
                @error('handler')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>
            
            <a href="{{ route('dashboard') }}">Cancelar</a>
            <button>Update</button>
        </form>
    </div>
</x-layout.app>