<x-layout>
    <section class="container about-me">
        <div class="row">
            <div class="col-12">
                <h2 class="h1 text-center fw-bold my-3">Io sono {{$character["name"]}}</h2>
            </div>
            <div class="col-12 col-md-6 d-flex justify-content-end">
                <img src="{{$character["url"]}}" alt="{{$character["name"]}}" class="img-fluid">
            </div>
            <div class="col-12 col-md-6 d-flex ">
                <p class="align-self-center ">{{$character["description"]}}</p>
            </div>
            <div class="col-12">
                <h3 class="text-center fw bold my-2">Questa è la mia storia</h3>
                <p class="my-5 ">{{$character["story"]}}</p>
                <p>Arma:{{$character["weapon"]}}</p>
            </div>
            <div class="col-12 d-flex justify-content-center">
            <a href="{{route("general")}}"><button class="btn btn-primary mb-5">Go back</button></a>
        </div>
    </section>
</x-layout>