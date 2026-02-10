<x-layout.app>
    <div>
        <h1>Register</h1>

        @if ($message = session()->get('messagem'))
            <div>{{$message}}</div>
        @endif

        <form action="{{ route('register') }}" method="post">
            @csrf
            <div>
                <input type='name' name="name" placeholder="Name" value="{{ old('name') }}" />
                @error('name')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>
            <div>
                <input type='email' name="email" placeholder="Email" value="{{ old('email') }}" />
                @error('email')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>
            <div>
                <input type='email' name="email_confirmation" placeholder="Email Confirmation" />
                @error('email_confirmation')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>
            <div>
                <input type='password' name="password" placeholder="Senha" />
                @error('password')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <br>

            <button>Registrar</button>
        </form>
    </div>
</x-layout.app>