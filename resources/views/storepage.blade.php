<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenGarden | ร้านขายต้นไม้ & จัดสวน</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @vite(['resources/css/welcom.css'])
     @vite(['resources/css/shop.css'])
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="box">
                <img src="logo_plant.png" alt="">
                <h1 class="logo">GreenGarden</h1>
            </div>
            <nav>
                <div class="menu-toggle">☰</div>
                <ul>
                    <li><a href="{{ route('welcome') }}">หน้าแรก</a></li>
                    <li><a href="#services">บริการ</a></li>
                    <li><a href="{{ route('storepage') }}">หน้าร้านค้า</a></li>
                    <li><a href="#about">เกี่ยวกับเรา</a></li>
                    <li><a href="#contact">ติดต่อ</a></li>
                </ul>
            </nav>
            <div class="nav-right">
                @guest
                    <a href="{{ route('login') }}" class="btn-login">Login</a>
                @endguest

                @auth
                    <span class="username">{{ Auth::user()->username }}</span>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="btn-logout">
                        Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main>
            <!-- Hero Carousel -->
        <div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">

                <div class="carousel-item active">
                    <img src="{{ asset('images/products/slide1.jpg') }}" class="d-block w-100" style="height: 500px; width:100%; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block">
                    <h3>ต้นไม้ที่สวยงามหาได้ที่ร้านเรา</h3>
                    <p></p>
                </div>
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('images/products/slide2.jpg') }}" class="d-block w-100" style="height: 500px; width:100%; object-fit: cover;">
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('images/products/slide3.png') }}" class="d-block w-100" style="height: 500px; width:100%; object-fit: cover;">
                    <div class="carousel-caption    d-none d-md-block">
                        <h1>เริ่มปลูกต้นไม้ที่บ้านคุณเอง</h1>
                     </div>

                </div>

            <!-- ปุ่มเลื่อน -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        {{-- catagory --}}
        <!-- Category Section -->
            <div class="container py-4">
                <h2 class="mb-3 text-center">หมวดหมู่สินค้า</h2>

                <div class="d-flex justify-content-center">
                    <div class="dropdown">
                        <button class="btn btn-success dropdown-toggle px-4 py-2" type="button" data-bs-toggle="dropdown">
                            เลือกหมวดหมู่
                        </button>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">ต้นไม้ฟอกอากาศ</a></li>
                            <li><a class="dropdown-item" href="#">ไม้ประดับ</a></li>
                            <li><a class="dropdown-item" href="#">แคคตัส</a></li>
                            <li><a class="dropdown-item" href="#">อุปกรณ์ปลูกต้นไม้</a></li>
                            <li><a class="dropdown-item" href="#">ปุ๋ย & ดิน</a></li>
                            <li><a class="dropdown-item" href="#">จัดสวน</a></li>
                        </ul>
                    </div>
                </div>
            </div>


        {{-- product --}}


    <div class="album py-5 bg-light">
        <div class="container">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
            {{-- การ์ด 1 ใบ --}}
            <div class="col">
            <div class="card shadow-sm">
                {{-- รูปcard อยู่นี้ --}}
                <img class="card-img-top product-img" src="{{ asset('images/products/Testtree.jpg') }}" alt="Card Image">
                <div class="card-body">
                    {{-- ชื่อการ์ด --}}
                <h4 class="card-title">ต้นไรวะโหลๆๆๆๆ</h4>
                <p class="card-text">Description</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-succes">Buy now</button>
                    <button type="button" class="btn btn-sm btn-outline-succes">Add to cart</button>
                    </div>
                    
                </div>
                </div>
            </div>
            </div>
            {{-- จบตรงนี้ --}}
            <div class="col">
            <div class="card shadow-sm">
                {{-- รูปcard อยู่นี้ --}}
                <img class="card-img-top product-img" src="{{ asset('images/products/Testtree.jpg') }}" alt="Card Image">
                <div class="card-body">
                    {{-- ชื่อการ์ด --}}
                <h4 class="card-title">ต้นไรวะโหลๆๆๆๆ</h4>
                <p class="card-text">Description</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-succes">Buy now</button>
                    <button type="button" class="btn btn-sm btn-outline-succes">Add to cart</button>
                    </div>
                    
                </div>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card shadow-sm">
                {{-- รูปcard อยู่นี้ --}}
                <img class="card-img-top product-img" src="{{ asset('images/products/Testtree.jpg') }}" alt="Card Image">
                <div class="card-body">
                    {{-- ชื่อการ์ด --}}
                <h4 class="card-title">ต้นไรวะโหลๆๆๆๆ</h4>
                <p class="card-text">Description</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-succes">Buy now</button>
                    <button type="button" class="btn btn-sm btn-outline-succes">Add to cart</button>
                    </div>
                    
                </div>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card shadow-sm">
                {{-- รูปcard อยู่นี้ --}}
                <img class="card-img-top product-img" src="{{ asset('images/products/Testtree.jpg') }}" alt="Card Image">
                <div class="card-body">
                    {{-- ชื่อการ์ด --}}
                <h4 class="card-title">ต้นไรวะโหลๆๆๆๆ</h4>
                <p class="card-text">Description</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-succes">Buy now</button>
                    <button type="button" class="btn btn-sm btn-outline-succes">Add to cart</button>
                    </div>
                    
                </div>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card shadow-sm">
                {{-- รูปcard อยู่นี้ --}}
                <img class="card-img-top product-img" src="{{ asset('images/products/Testtree.jpg') }}" alt="Card Image">
                <div class="card-body">
                    {{-- ชื่อการ์ด --}}
                <h4 class="card-title">ต้นไรวะโหลๆๆๆๆ</h4>
                <p class="card-text">Description</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-succes">Buy now</button>
                    <button type="button" class="btn btn-sm btn-outline-succes">Add to cart</button>
                    </div>
                    
                </div>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card shadow-sm">
                {{-- รูปcard อยู่นี้ --}}
                <img class="card-img-top product-img" src="{{ asset('images/products/Testtree.jpg') }}" alt="Card Image">
                <div class="card-body">
                    {{-- ชื่อการ์ด --}}
                <h4 class="card-title">ต้นไรวะโหลๆๆๆๆ</h4>
                <p class="card-text">Description</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-succes">Buy now</button>
                    <button type="button" class="btn btn-sm btn-outline-succes">Add to cart</button>
                    </div>
                    
                </div>
                </div>
            </div>
            </div>
            
    </div>
    </main>





    <!-- About Section -->
    <section id="about" class="about">
        <h2>เกี่ยวกับเรา</h2>
        <p>
            GreenGarden ร้านขายต้นไม้และผู้ให้บริการจัดสวนครบวงจร
            เราเริ่มต้นจากความรักในธรรมชาติ และต้องการให้ทุกคนมีพื้นที่สีเขียวในแบบของตัวเอง
            ทีมงานมีประสบการณ์มากกว่า 10 ปี พร้อมแนะนำต้นไม้ที่เหมาะกับคุณ
        </p>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="contact-container">
            <h2>ติดต่อเรา</h2>
            <p class="subtitle">อยากมีสวนสวย ๆ เริ่มต้นได้ที่นี่</p>

            <div class="contact-info">
                <div class="info-item">
                    <h3>ร้าน GreenGarden</h3>
                    <p>234/5 ถนนสวนสาธารณะ อำเภอเมือง จังหวัดกำแพงเพชร 62000</p>
                </div>

                <div class="info-item">
                    <h3>ช่องทางติดต่อ</h3>
                    <p>โทรศัพท์: 080-123-4567</p>
                    <p>อีเมล: greengarden@shop.com</p>
                    <p>Line Official: @greengarden</p>
                </div>

                <div class="info-item">
                    <h3>เวลาทำการ</h3>
                    <p>จันทร์ – เสาร์ : 08.00 – 18.00 น.</p>
                    <p>ปิดวันอาทิตย์</p>
                </div>
            </div>

            <form class="contact-form">
                <h3>ส่งข้อความถึงเรา</h3>
                <input type="text" placeholder="ชื่อของคุณ" required>
                <input type="email" placeholder="อีเมลของคุณ" required>
                <textarea rows="5" placeholder="เขียนข้อความที่นี่..." required></textarea>
                <button type="submit">ส่งข้อความ</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 GreenGarden | All Rights Reserved</p>
    </footer>

    <script>
        const menuToggle = document.querySelector('.menu-toggle');
        const navMenu = document.querySelector('nav ul');

        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    </script>

</body>
</html>
