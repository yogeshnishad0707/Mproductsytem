<!DOCTYPE html>
<html lang="en">

@include('layouts.head')

<body>
    <div class="wrapper">
        {{-- Header --}}
        @include('layouts.sidebar')
        <div class="main-panel">
            @include('layouts.header')

            <div class="container">
                {{-- Page Content --}}
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('layouts.footer')
        </div>
    </div>

    {{-- Common JS --}}
  

    @include('layouts.script')
</body>

</html>
