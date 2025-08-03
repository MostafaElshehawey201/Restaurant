@if(session('success'))
    <div>{{ session('success') }}</div>
@endif

@if(session('error'))
    <div>{{ session('error') }}</div>
@endif

<form action="{{ route('PageCheckIne') }}" method="POST">
    @csrf
    <button type="submit">تسجيل حضور (Check In)</button>
</form>

<form action="{{ route('PageCheckOut') }}" method="POST">
    @csrf
    <button type="submit">تسجيل انصراف (Check Out)</button>
</form>
