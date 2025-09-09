@extends('layouts.auth')

@section('content')
<div class="row justify-content-center">

    <div class="col-xl-6 col-lg-6 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row -->
                <div class="p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Selamat Datang Admin!</h1>
                    </div>

                    <form class="user" method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user"
                                   name="username" placeholder="Masukkan Username..." required autofocus>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control form-control-user"
                                   name="password" placeholder="Password" required>
                        </div>

                        @error('login')
                            <div class="text-danger mb-3 text-center">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Login
                        </button>
                    </form>

                    <hr>
                    <div class="text-center">
                        <a class="small" href="#">Lupa Password?</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
