<h2>Admin Forget Password</h2>   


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

<form action="{{ route('admin_forget_password_submit') }}" method="post">
    @csrf
    <table>
        <tr>
            <td>email</td>
            <td><input type="email" name="email" placeholder="email"></td>
        </tr>
       
        <tr>
            <td></td>
            <td><input type="submit" value="submit"></td>
        </tr>
        <td></td>
        <td><a href="{{ route('admin_login') }}">Back To LOgin</a></td>
   </form>      