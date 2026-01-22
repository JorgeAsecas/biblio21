<h2>hola</h2>

<p>{{ $total }}</p>

@for($i = 0; $i < 5; $i++)
 <p>
    {{$i}}
 </p>
@endfor

<a href="{{ route('con.crear') }}"> crear

</a>
