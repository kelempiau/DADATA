<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo e(config('app.name', 'DADATA')); ?></title>
    <meta name="description" content="DADATA Digital Agency - Kami menciptakan website yang fungsional, estetik, dan interaktif untuk kebutuhan digital Anda.">
    <meta name="keywords" content="digital agency, website, web development, design, DADATA">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body><br><br>

    <nav class="sticky-navbar">
        <div class="logo-text">DADATA</div>
        <ul class="nav-links">
            <li><a href="#hero">Beranda</a></li>
            <li><a href="#layanan">Layanan</a></li>
            <li><a href="#misi">Misi</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
    </nav>

    <section class="hero" id="hero">
        <div class="hero-content">
            <h1 class="hero-title">
                Temukan <span class="hero-image">solusi digital</span> & <span class="hero-image-2">inovasi</span> terbaik <span class="hero-symbol">⚡</span>
            </h1>
            <p class="hero-subtitle">Apakah Anda ingin mempelajari teknologi yang akan membuat bisnis digital Anda lebih mudah dan sukses?</p>
            <div class="hero-form">
                <input type="email" placeholder="Masukkan email Anda" class="email-input">
                <button class="send-button">Kirim</button>
            </div>
        </div>
        
        <!-- 3D Abstract Shapes -->
        <div class="abstract-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
            <div class="shape shape-6"></div>
            <div class="shape shape-7"></div>
            <div class="shape shape-8"></div>
            <div class="shape shape-9"></div>
            <div class="shape shape-10"></div>
            <div class="shape shape-11"></div>
            <div class="shape shape-12"></div>
            <div class="shape shape-13"></div>
            <div class="shape shape-14"></div>
            <div class="shape shape-15"></div>
        </div>
        
        
        <div class="floating-elements">
            <div class="floating-card card-left">
                <h3><?php echo e(config('app.name')); ?></h3>
                <ul>
                    <li>✓ Garansi implementasi</li>
                    <li>✓ Standar kualitas tinggi</li>
                </ul>
            </div>
            <a href="#layanan" class="floating-button">
                <span>Layanan</span>
                <div class="arrow">→</div>
            </a>
        </div>
    </section>

    <section class="section" id="layanan">
        <h2>Layanan Kami</h2>
        <div class="feature-grid">
            <div class="feature-card abstract-pattern">
                <div class="icon">💡</div>
                <h3>Kreatif</h3>
                <p>Solusi desain inovatif untuk berbagai kebutuhan Anda.</p>
            </div>
            <div class="feature-card abstract-pattern">
                <div class="icon">⚡</div>
                <h3>Cepat</h3>
                <p>Proses pengerjaan efisien tanpa mengorbankan kualitas.</p>
            </div>
            <div class="feature-card abstract-pattern">
                <div class="icon">🔒</div>
                <h3>Aman</h3>
                <p>Privasi dan keamanan data Anda adalah prioritas kami.</p>
            </div>
        </div>
    </section>

    <section class="section" id="misi">
        <h2>Visi & Misi</h2>
        <div class="mission-grid">
            <div class="mission-card vision-card">
                <div class="icon">🎯</div>
                <h3>Visi</h3>
                <p>Menjadi digital agency terdepan yang menghadirkan solusi teknologi inovatif untuk mengembangkan bisnis klien di era digital</p>
            </div>
            <div class="mission-card mission-card-1">
                <div class="icon">🏆</div>
                <h3>Kualitas Terbaik</h3>
                <p>Mengutamakan kualitas dalam setiap proyek dengan standar tinggi dan perhatian detail yang sempurna</p>
            </div>
            <div class="mission-card mission-card-2">
                <div class="icon">🤝</div>
                <h3>Pelayanan Prima</h3>
                <p>Memberikan pelayanan terbaik dengan komunikasi yang transparan dan dukungan penuh untuk kesuksesan klien</p>
            </div>
            <div class="mission-card mission-card-3">
                <div class="icon">🚀</div>
                <h3>Inovasi Digital</h3>
                <p>Menggunakan teknologi terkini untuk menciptakan solusi digital yang efektif dan efisien bagi pertumbuhan bisnis</p>
            </div>
            <div class="mission-card mission-card-4">
                <div class="icon">🔍</div>
                <h3>Fokus Detail</h3>
                <p>Memperhatikan setiap detail dalam desain dan pengembangan untuk memastikan hasil yang sempurna</p>
            </div>
            <div class="mission-card mission-card-5">
                <div class="icon">🌐</div>
                <h3>Solusi Inklusif</h3>
                <p>Menghadirkan solusi digital yang dapat diakses oleh semua kalangan dengan teknologi yang user-friendly</p>
            </div>
            <div class="mission-card mission-card-6">
                <div class="icon">💻</div>
                <h3>Teknologi Terdepan</h3>
                <p>Menggunakan teknologi terkini dan terdepan untuk memberikan pengalaman digital yang optimal</p>
            </div>
            <div class="mission-card mission-card-7">
                <div class="icon">⚡</div>
                <h3>Analisis Data</h3>
                <p>Menggunakan analisis data untuk mengambil keputusan yang tepat dan strategis dalam setiap proyek</p>
            </div>
            <div class="mission-card mission-card-8">
                <div class="icon">🎨</div>
                <h3>Desain Kreatif</h3>
                <p>Menghadirkan desain yang kreatif dan inovatif untuk menciptakan pengalaman visual yang memukau dan berkesan</p>
            </div>
        </div>
    </section>

    <section class="section" id="kontak">
        <h2>Hubungi Kami</h2>
        <div class="contact-box abstract-pattern">
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-error">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <form class="contact-form" action="<?php echo e(route('contact')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="text" name="nama" placeholder="Nama Anda" value="<?php echo e(old('nama')); ?>" required />
                <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error-message"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                
                <input type="email" name="email" placeholder="Email Anda" value="<?php echo e(old('email')); ?>" required />
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error-message"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                
                <textarea name="pesan" placeholder="Pesan Anda" required><?php echo e(old('pesan')); ?></textarea>
                <?php $__errorArgs = ['pesan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error-message"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                
                <button type="submit" class="cta-button">Kirim</button>
            </form>
        </div>
    </section>

    <footer class="footer">
        <p>© <?php echo e(date('Y')); ?> Website <?php echo e(config('app.name')); ?>. Semua Hak Dilindungi.</p>
        <div class="social-links">
            <a href="#">Instagram</a>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <div class="whatsapp-float">
        <button class="whatsapp-button" onclick="toggleWhatsApp()" onmouseleave="closeWhatsApp()">
            <span class="whatsapp-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488" fill="currentColor"/>
                </svg>
            </span>
            <span class="whatsapp-number">082138407474</span>
        </button>
    </div>

    <!-- Scripts -->
    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    <script>
        function toggleWhatsApp() {
            const button = document.querySelector('.whatsapp-button');
            button.classList.toggle('whatsapp-expanded');
        }
        
        function openWhatsApp() {
            window.open('https://wa.me/6282138407474', '_blank');
        }
        
        function closeWhatsApp() {
            const button = document.querySelector('.whatsapp-button');
            button.classList.remove('whatsapp-expanded');
        }
        
        // Click to open WhatsApp
        document.querySelector('.whatsapp-button').addEventListener('click', function(e) {
            if (e.target.classList.contains('whatsapp-number') || this.classList.contains('whatsapp-expanded')) {
                openWhatsApp();
            }
        });
    </script>
</body>
</html>
<?php /**PATH D:\DADATA\laravel\resources\views/home.blade.php ENDPATH**/ ?>