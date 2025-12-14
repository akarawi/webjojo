<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenGarden | ร้านขายต้นไม้ & จัดสวน</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow"
        style="padding-top: 20px; padding-bottom: 12px;">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="logo_plant.png" alt="" width="40" class="me-2">
                <span class="fw-bold text-success">GreenGarden</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('welcome') }}">หน้าแรก</a></li>

                    <li class="nav-item"><a class="nav-link active" href="{{ route('storepage') }}">หน้าร้านค้า</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">ติดต่อ</a></li>
                </ul>

                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-outline-light" href="{{ route('login') }}">Login</a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item d-flex align-items-center me-3 text-white">
                            {{ Auth::user()->username }}
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-danger" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    @endauth
                </ul>

                <ul class="navbar-nav" style="padding-left: 20px">

                    {{-- cartpage --}}
                    <li><a href="{{ route('cartpage') }}"><i class="bi bi-cart-fill"
                                style="font-size: 25px; color:white;"></i></a></li>

                </ul>
            </div>
        </div>
    </nav>

    <main class="mt-5 pt-4">

        <!-- Carousel -->
        <div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">

                <div class="carousel-item active">
                    <img src="{{ asset('images/products/slide1.jpg') }}" class="d-block w-100"
                        style="height:500px; object-fit:cover;">
                    <div class="carousel-caption d-none d-md-block">
                        <h3 class="fw-bold">ต้นไม้ที่สวยงามหาได้ที่ร้านเรา</h3>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('images/products/slide2.jpg') }}" class="d-block w-100"
                        style="height:500px; object-fit:cover;">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('images/products/slide3.png') }}" class="d-block w-100"
                        style="height:500px; object-fit:cover;">
                    <div class="carousel-caption d-none d-md-block">
                        <h1 class="fw-bold">เริ่มปลูกต้นไม้ที่บ้านคุณเอง</h1>
                    </div>
                </div>

            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <!-- Category filter -->
        <div class="container py-3">
            <h2 class="text-center mb-3">หมวดหมู่สินค้า</h2>

            <div class="text-center">
                <div class="dropdown">
                    <button class="btn btn-success dropdown-toggle px-4" data-bs-toggle="dropdown">
                        เลือกหมวดหมู่
                    </button>
                    <ul class="dropdown-menu">
                        <!-- แสดงสินค้าทั้งหมด -->
                        <li>
                            <a class="dropdown-item" href="{{ route('storepage') }}">
                                แสดงทั้งหมด
                            </a>
                        </li>


                        @foreach ($categories as $cat)
                            <li>
                                <a class="dropdown-item" href="{{ route('fillter.category', $cat->id) }}">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Product List -->
        <div class="container py-4">
            <div class="row g-4">

                @foreach ($products as $product)
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="card shadow-sm h-100">
                            <img class="card-img-top" src="{{ asset('images/products/' . $product->image) }}"
                                style="height:200px; object-fit:cover; cursor:pointer;"
                                onclick="openImageModal('{{ asset('images/products/' . $product->image) }}')">

                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>

                                <p class="text-success fw-bold">
                                    {{ number_format($product->price) }} บาท
                                </p>

                                <div class="d-flex justify-content-between">
                                    <a href="#" class="btn btn-outline-success btn-sm">Buy now</a>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-outline-success btn-sm">
                                            Add to cart
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </main>

    <!-- Contact -->
    <section class="container py-5" id="contact">
        <h2>ติดต่อเรา</h2>
        <p class="text-muted">อยากมีสวนสวย ๆ เริ่มต้นได้ที่นี่</p>

        <div class="row g-4">
            <div class="col-md-4">
                <h5>ร้าน GreenGarden</h5>234/5 ถนนสวนสาธารณะ
            </div>
            <div class="col-md-4">
                <h5>ช่องทางติดต่อ</h5>080-123-4567 • greengarden@shop.com
            </div>
            <div class="col-md-4">
                <h5>เวลาทำการ</h5>จันทร์–เสาร์ : 08.00 – 18.00
            </div>
        </div>

        <form class="mt-4">
            <input class="form-control mb-2" type="text" placeholder="ชื่อของคุณ">
            <input class="form-control mb-2" type="email" placeholder="อีเมลของคุณ">
            <textarea class="form-control mb-2" rows="4" placeholder="ข้อความ..."></textarea>
            <button class="btn btn-success">ส่งข้อความ</button>
        </form>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-4">
        © 2025 GreenGarden | All Rights Reserved
    </footer>
    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <img id="modalImage" class="img-fluid rounded" alt="">
            </div>
        </div>
    </div>
</body>
<script>
    function openImageModal(imageSrc) {
        document.getElementById('modalImage').src = imageSrc;
        let myModal = new bootstrap.Modal(document.getElementById('imageModal'));
        myModal.show();
    }
</script>

</html>