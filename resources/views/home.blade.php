<h1>Hello world</h1>
<h1>{{ $name }}</h1>

<h2>{{ URL::current() }}</h2>
<h2>{{ url()->current() }}</h2>
<h2>{{ URL::full() }}</h2>
<h2>{{ url()->previous() }}</h2>


<a href="{{ URL::to('/') }}">Home</a>

<a href="{{ URL::to('hm') }}">Named Route</a>