<x-layout.app>
    <div class="mx-auto max-w-screen-md flex items-center justify-center py-20">
        <div class="card">
            <div class="card-body">
                <h1 class="card-title">Login</h1>

                @if ($message = session()->get('messagem'))
                    <div>{{$message}}</div>
                @endif

                <form action="{{ route('login') }}" method="post" id="login-form">
                    @csrf
                    <div>
                        <input class="input input-bordered" type='email' name="email" placeholder="Email" value="{{ old('email') }}" />
                        @error('email')
                        <div class="text-sm text-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <br>
                    <div>
                        <input class="input input-bordered" type='password' name="password" placeholder="Senha" />
                        @error('password')
                        <div class="text-sm text-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <br>

                    <div class="card-actions">
                        <button class="btn btn-primary" type="submit" form="login-form">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout.app>