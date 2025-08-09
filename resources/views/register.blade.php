<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <title>Login</title>
</head>
<body>
<h1>Регистрация</h1>

<form method="POST" action="{{route('user.register')}}">
    @csrf
    <div>
        <label for="email" class="col-form-label-lg">Email</label>
        <input type="text" class="form-control" id="email" name="email" value="" placeholder="Email">
{{--        @error--}}
{{--        <div class="alert alert-danger">{{}}</div>--}}
{{--        @enderror--}}
    </div>

    <div>
        <label for="password" class="col-form-label-lg">Password</label>
        <input type="password" class="form-control" id="password" name="password" value="" placeholder="Password">
{{--        @error--}}
{{--        <div class="alert alert-danger">{{}}</div>--}}
{{--        @enderror--}}
    </div>
    <div>
        <button class="btn btn-lg btn-primary" type="submit" name="sendMe" value="1">Зарегистрироваться</button>
    </div>
</form>
</body>
</html>
