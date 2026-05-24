<nav class="navbar navbar-expand-lg bg-bl fixed-top">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse  " id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 d-flex justify-content-center align-items-center ">
                <li class="nav-item ">
                    <a class="nav-link " aria-current="page" href="{{ route('homepage') }}">Home</a>
                </li>
                <li>
                    <a href="#"><img id="logoNavbar" src="/media/logo_leone.jpg" alt="Leone" class="img-fluid mx-5"></a>

                </li>
                <li class="nav-item">
                    <a class="nav-link " href="{{ route('general') }}">Tutti i Personaggi</a>
                </li>
            </ul>
            


        </div>
    </div>
</nav>
