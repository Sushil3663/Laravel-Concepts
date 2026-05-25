<h1>Welcome {{ $name }}</h1>

@if ($name == "sushil")
    <h2>You are admin</h2>
@else
    <p>You are not admin</p>

@endif
<ul>
    @foreach ($list as $item)
        <li>{{ $item }}</li>
    @endforeach
</ul>