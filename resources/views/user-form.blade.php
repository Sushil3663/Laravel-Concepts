<div>

    <h1>User Form</h1>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="addUser" method="POST">
        @csrf
        <label for="name">Name:</label>
        <input type="text" id="name" value="{{ old('name') }}" name="name"
            class="{{ $errors->first('name') ? 'is-invalid' : '' }}"><br><br>
        <span style="color: red;">@error('name') {{ $message }} @enderror</span><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" value="{{ old('email') }}" name="email"
            class="{{ $errors->first('email') ? 'is-invalid' : '' }}"><br><br>
        <span style="color: red;">@error('email') {{ $message }} @enderror</span><br><br>

        <label for="message">Message:</label>
        <textarea id="message" name="message"
            class="{{ $errors->first('message') ? 'is-invalid' : '' }}">{{ old('message') }}</textarea><br><br>
        <span style="color: red;">@error('message') {{ $message }} @enderror</span><br><br>
        <input type="submit" value="Submit">
    </form>

    <style>
        .is-invalid {
            border-color: red;
        }
    </style>

</div>