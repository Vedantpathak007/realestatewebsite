<h2>admin lofin page</h2>   


<!-- form validation error -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- session error -->

<form action="{{ route('admin_login_submit') }}" method="post">
    @csrf
    <table>
        <tr>
            <td>email</td>
            <td><input type="email" name="email" placeholder="email"></td>
        </tr>
        <tr>
            <td>password</td>
            <td><input type="password" name="password"></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" >login</button></td>
        </tr>
        <td></td>
        <td><a href="{{ route('admin_forget_password') }}">forget password?</a></td>
   </form>      