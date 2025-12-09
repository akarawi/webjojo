<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenGarden | ร้านขายต้นไม้ & จัดสวน</title>
    <link rel="stylesheet" href="style.css">

</head>

@vite(['resources/css/welcom.css'])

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
                <!-- ถ้ายังไม่ล็อกอิน -->
                @guest
                    <a href="{{ route('login') }}" class="btn-login">Login</a>
                @endguest

                <!-- ถ้าล็อกอินแล้ว -->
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

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h2>ช่วยให้บ้านและพื้นที่ของคุณสดชื่นขึ้น</h2>
            <p>ร้านขายต้นไม้คุณภาพ พร้อมบริการจัดสวน ตกแต่งบ้าน และดูแลต้นไม้รายเดือน</p>
            <a href="#services" class="btn">ดูบริการของเรา</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <h2>บริการของเรา</h2>
        <div class="service-grid">
            <div class="service-card">
                <img src="plantcare.jpg" alt="ดูแลต้นไม้">
                <h3>ดูแลต้นไม้</h3>
                <p>ให้บริการดูแลต้นไม้ เปลี่ยนดิน ตัดแต่งกิ่ง และให้คำปรึกษาแบบมืออาชีพ</p>
            </div>
            <div class="service-card">
                <img src="gardendesign.jpg" alt="ออกแบบสวน">
                <h3>ออกแบบ & จัดสวน</h3>
                <p>บริการออกแบบสวนภายในบ้าน คอนโด และสำนักงาน เพื่อความสดชื่นในทุกพื้นที่</p>
            </div>
            <div class="service-card">
                <img src="plantdelivery.jpg" alt="ส่งต้นไม้">
                <h3>ส่งต้นไม้ถึงบ้าน</h3>
                <p>ส่งต้นไม้หลากหลายชนิดทั่วประเทศ พร้อมแพ็คอย่างดีไม่ทำให้ต้นไม้เสียหาย</p>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <h2>ต้นไม้ยอดนิยม</h2>
        <p class="subtitle">คัดสรรต้นไม้คุณภาพดี เหมาะสำหรับแต่งบ้าน–แต่งร้าน</p>

        <div class="product-grid">

            <div class="product-card">
                <img src="monstera.jpg" alt="Monstera">
                <h3>มอนสเตอร่า</h3>
                <p>ต้นไม้ยอดนิยม ใบมีเอกลักษณ์ เพิ่มความหรูหราให้กับบ้านและคาเฟ่</p>
            </div>

            <div class="product-card">
                <img src="snakeplant.jpg" alt="ลิ้นมังกร">
                <h3>ลิ้นมังกร</h3>
                <p>ฟอกอากาศได้ดีมาก เหมาะสำหรับตั้งในห้องนอนและห้องทำงาน</p>
            </div>

            <div class="product-card">
                <img src="ficus.jpg" alt="ไทรใบสัก">
                <h3>ไทรใบสัก</h3>
                <p>ต้นไม้ประดับสไตล์มินิมอล ใบใหญ่สวยงาม ดูแลง่าย</p>
            </div>

            <div class="product-card">
                <img src="cactus.jpg" alt="Cactus">
                <h3>กระบองเพชร</h3>
                <p>เหมาะสำหรับคนที่ต้องการต้นไม้ที่ดูแลง่าย โตช้า และอยู่ได้นาน</p>
            </div>

        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <h2>เกี่ยวกับเรา</h2>
        <p>
            GreenGarden ร้านขายต้นไม้และผู้ให้บริการจัดสวนครบวงจร
            เราเริ่มต้นจากความรักในธรรมชาติ และต้องการให้ทุกคนมีพื้นที่สีเขียวในแบบของตัวเอง
            ทีมงานของเรามีประสบการณ์ด้านต้นไม้มากกว่า 10 ปี พร้อมแนะนำต้นไม้ที่เหมาะกับบ้าน
            ไลฟ์สไตล์ และงบประมาณของคุณ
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
</body>

<script>
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('nav ul');

    menuToggle.addEventListener('click', () => {
        navMenu.classList.toggle('active');
    });
</script>

</html>