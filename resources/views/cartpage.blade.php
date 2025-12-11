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
                    <li><a href="{{ route('storepage') }}"><i class="bi bi-cart-fill" style="font-size: 25px; color:white;"></i></a></li>
                
                </ul>
            </div>
        </div>
    </nav>

    <main class="mt-5 pt-4">
  {{-- ส่วนของตะกร้าอยู่นี้ --}}
        <!-- cartbox -->
        <div class="container py-5">
    <div class="row g-4">

        <!-- Left side -->
        <div class="col-lg-8">
            <div class="p-4 bg-white shadow rounded">
                <div class="d-flex justify-content-between mb-4">
                    <h4>Shopping Cart</h4>
                    <h5 class="text-muted">3 Items</h5>
                </div>

                <!-- ของชิ้นที่ 1 -->
                <div class="d-flex align-items-center py-3 border-bottom">
                    <img src="{{ asset('images/products/slide2.jpg') }}" class="rounded me-3" width="90"  height="80px">

                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-bold">ต้นอลูมิไร</h6>
                        <small class="text-muted">คำอธิบายวะ</small><br>
                        <a href="#" class="text-danger small">Remove</a>
                    </div>

                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-secondary">−</button>
                        <input class="form-control mx-2 text-center" style="width: 55px;" value="1">
                        <button class="btn btn-sm btn-outline-secondary">+</button>
                    </div>

                    <div class="text-end ms-4">
                        <p class="mb-0">10.00฿</p>
                        <p class="fw-bold">10.00฿</p>
                    </div>
                </div>
                <!-- ของชิ้นที่ 2 -->
                <div class="d-flex align-items-center py-3 border-bottom">
                    <img src="{{ asset('images/products/slide2.jpg') }}" class="rounded me-3" width="90"  height="80px">

                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-bold">ต้นอลูมิไร</h6>
                        <small class="text-muted">คำอธิบายวะ</small><br>
                        <a href="#" class="text-danger small">Remove</a>
                    </div>

                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-secondary">−</button>
                        <input class="form-control mx-2 text-center" style="width: 55px;" value="2">
                        <button class="btn btn-sm btn-outline-secondary">+</button>
                    </div>

                    <div class="text-end ms-4">
                        <p class="mb-0">10.00฿</p>
                        <p class="fw-bold">20.00฿</p>
                    </div>
                </div>
                <!-- ของชิ้นที่ 3 -->
                <div class="d-flex align-items-center py-3 border-bottom">
                    <img src="{{ asset('images/products/slide2.jpg') }}" class="rounded me-3" width="90" height="80px">

                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-bold">ต้นอลูมิไร</h6>
                        <small class="text-muted">คำอธิบายวะ</small><br>
                        <a href="#" class="text-danger small">Remove</a>
                    </div>

                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-secondary">−</button>
                        <input class="form-control mx-2 text-center" style="width: 55px;" value="3">
                        <button class="btn btn-sm btn-outline-secondary">+</button>
                    </div>

                    <div class="text-end ms-4">
                        <p class="mb-0">10.00฿</p>
                        <p class="fw-bold">30.00฿</p>
                    </div>
                </div>


                <a href="#" class="text-primary d-block mt-3" style="text-decoration: none;">
                    ← Continue Shopping
                </a>
            </div>
        </div>

        <!-- ช่องคิดตังด้านขวา -->
        <div class="col-lg-4">
            <div class="p-4 bg-white shadow rounded">
                <h5 class="mb-4">Order Summary</h5>

                <div class="d-flex justify-content-between mb-2">
                    <p>item 3</p>
                    <span class="fw-bold">60.00฿</span>
                </div>

                <hr>

                <label class="form-label">Shipping</label>
                <select class="form-select mb-3">
                    <option selected>ส่งธรรมดา - 35.00฿</option>
                    <option>ส่งด่วยพิเศษ - 70.00฿</option>
                </select>

                <label class="form-label">โค้ด ส่วนลด</label>
                <input class="form-control mb-2" placeholder="Enter your code">
                <button class="btn w-100 mb-3" style="background:#ff7f7f; color:white;">ใช้คูปอง</button>

                <hr>

                <div class="d-flex justify-content-between mb-3">
                    <span>ราคารวม</span>
                    <span class="fw-bold">60.00฿</span>
                </div>

                <button class="btn btn-primary w-100 py-2">ชำระสินค้า</button>
            </div>
        </div>

    </div>
</div>
{{-- สิ้นสุดตรงนี้ละ --}}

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