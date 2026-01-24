<h1>header</h1>

{{-- @foreach ($name as $key=>$value )
    {{$key}} - {{$value}}
@endforeach --}}



@forelse ($name as $key=>$value)
    {{$key}} - {{$value}}
@empty
    <h1>Empty array</h1>
@endforelse