@extends('layout')

  

@section('content')

<main class="login-form">

  <div class="cotainer">

      <div class="row justify-content-center">

          <div class="col-md-8">

              <div class="card">

                  <div class="card-header">Login</div>

                  <div class="card-body">

  

                    <form action="{{ route('login.post') }}" method="POST">

                          @csrf
                            <div>
                                <label for="username">UserName</label>
                                <input type="username" id="username" name="username" value="{{ old('username') }}" autocomplete="off" required>
                            </div>
                            <div>
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" autocomplete="off" required>
                            </div>

                            <button type="submit">Login</button>
                    </form>
                    <div class="forgot-password">
                        <a href="{{ route('forget.password.get') }}">Forgot Password?</a>
                    </div>

                        

                  </div>

              </div>

          </div>

      </div>

  </div>

</main>

@endsection