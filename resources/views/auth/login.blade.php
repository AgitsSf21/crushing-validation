<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AJI MIS | LOGIN</title>

    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('font-awesome/css/font-awesome.css')}}" rel="stylesheet">

    <link href="{{asset('css/animate.css')}}" rel="stylesheet">
    <link href="{{asset('css/style.css')}}" rel="stylesheet">
</head>

<body class="gray-bg">
    <div class="ibox-content middle-box text-center loginscreen animated fadeInDown mt-5">
        <div>
            @if (session()->has('success'))
            <div class="alert alert-success">
                {{session('success')}}
            </div>
            @endif
            @if (session()->has('error'))
            <div class="alert alert-danger">
                {{session('error')}}
            </div>
            @endif
            @if (session()->has('warning'))
            <div class="alert alert-warning">
                {{session('warning')}}
            </div>
            @endif
            <div>
                <img src="{{asset('image/ajilogo.png')}}" alt="logo" width="100">
            </div>
            <h3>AJI MIS</h3>
        <form class="m-t" role="form" method="post" action="{{route('login.perform')}}">
            @csrf
            <input type="hidden" name="redirect" value="{{ request('redirect') ?? session('url.intended') }}">
                <div class="form-group">
                    <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="Username" required autofocus>
                    @error('username') 
                    <div class="alert alert-danger m-t-xs">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <div class="form-group">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password" required>
                    @error('password') 
                    <div class="alert alert-danger m-t-xs">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                @error('main_alert') 
                    <div class="alert alert-danger">
                        {{$message}}
                    </div>
                @enderror
                <button type="submit" class="btn btn-info block full-width m-b" style="background-color:#225879">Login</button>
                @if (Route::has('forget.password.get'))
                    <a href="{{ route('forget.password.get') }}"><small>Forgot password?</small></a>
                @endif
            </form>

            <!-- Quick Login Pengujian (Operator & Leader) -->
            <div class="m-t-md p-xs" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; margin-top: 20px; padding: 12px 10px;">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: .5px; margin-bottom: 10px;">
                    <i class="fa fa-bolt text-warning"></i> Quick Login (Akses Cepat Pengujian)
                </div>
                <div style="display: flex; gap: 8px; justify-content: center;">
                    <button type="button" class="btn btn-sm btn-outline btn-primary" onclick="quickLogin('umu.t', 'password')" style="flex: 1; font-weight: 600; padding: 7px 4px;" title="Login sebagai Operator">
                        <i class="fa fa-user"></i> Operator<br><small style="font-size: 10px; opacity: 0.85;">umu.t (Member)</small>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline btn-danger" onclick="quickLogin('endang.a', 'password')" style="flex: 1; font-weight: 600; padding: 7px 4px;" title="Login sebagai Leader">
                        <i class="fa fa-user-secret"></i> Leader<br><small style="font-size: 10px; opacity: 0.85;">endang.a (Foreman)</small>
                    </button>
                </div>
            </div>

            <p class="m-t"> <small>AJI MIS &copy;copyright {{ date('Y') }}</small> </p>
        </div>
    </div>
    <!-- Mainly scripts -->
    <script src="{{asset('js/jquery-3.1.1.min.js')}}"></script>
    <script src="{{asset('js/popper.min.js')}}"></script>
    <script src="{{asset('js/bootstrap.js')}}"></script>

    <script>
        function quickLogin(username, password) {
            var userField = document.querySelector('input[name="username"]');
            var passField = document.querySelector('input[name="password"]');
            var form = document.querySelector('form.m-t');

            if (userField && passField && form) {
                userField.value = username;
                passField.value = password;
                form.submit();
            }
        }
    </script>

</body>

</html>
