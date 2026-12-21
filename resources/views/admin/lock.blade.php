@extends('layout.appadm')

@section('title', 'Layar Terkunci')

@section('contentlogin')
<section class="login-block">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <form class="md-float-material form-material" action="{{ route('admin.unlock') }}" method="POST" autocomplete="off">
                    @csrf

                    <div class="text-center">
                        <img src="{{ asset('images/LOGO_SMK.png') }}" width="100" alt="logo">
                    </div>
                    <div class="auth-box card">
                        <div class="card-block text-center">
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                                 style="width:96px;height:96px;border-radius:50%;object-fit:cover;box-shadow:0 4px 14px rgba(0,0,0,.2)">
                            <h4 class="m-t-15 m-b-5">{{ $user->name }}</h4>
                            <p class="text-muted"><i class="fa fa-lock"></i> Layar terkunci. Masukkan password untuk melanjutkan.</p>

                            <div class="form-group form-primary text-left m-t-25">
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                       required autofocus autocomplete="current-password">
                                <span class="form-bar"></span>
                                <label class="float-label">Password</label>
                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-t-20">
                                <i class="fa fa-unlock"></i> Buka Kunci
                            </button>
                            <hr>
                            <a href="{{ route('logout') }}" class="text-muted"
                               onclick="event.preventDefault(); document.getElementById('lock-logout').submit();">
                                Bukan {{ $user->name }}? Logout
                            </a>
                        </div>
                    </div>
                </form>
                <form id="lock-logout" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
    </div>
</section>
@endsection
