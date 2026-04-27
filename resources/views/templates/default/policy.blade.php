@extends($activeTemplate.'layouts.frontend')
@section('content')
    <section class="section section--dark">
        <div class="container">
            @php echo $data->data_values->details @endphp
        </div>
    </section>
@endsection
