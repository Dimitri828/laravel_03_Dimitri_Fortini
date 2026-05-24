<x-layout>
    <section class="container-fluid "></section>
    <div class="row justify-content-center">
        @foreach ($Characters as $pg)
        <div class="col-12 col-md-3 my-3 mx-3 d-flex justify-content-center">
            <div class="card" style="width: 18rem;">
                <img src="{{$pg["url"]}}" class="card-img-top" alt="{{$pg["name"]}}">
                <div class="card-body d-flex flex-column align-items-center">
                    <h5 class="card-title">{{strtoupper($pg["name"])}}</h5>
                    <p class="card-text">{{$pg["description"]}}</p>
                    <a href="{{route("detail",$pg["id"])}}" class="btn btn-primary">Leggi di più</a>
                </div>
            </div>
        </div>    
        @endforeach
    </div>
    </Section>

</x-layout>
