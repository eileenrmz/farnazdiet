<?php get_header(); ?>

<main>

<article>
  <!-- بخش ۱: معرفی اصلی — هیروی تمام‌صفحه (شامل H1 برای سئو) -->
  <section class="editorial-hero" aria-label="معرفی مطب" id="hero-intro">
    <div class="editorial-hero__bg eh-fade-in" aria-hidden="true"></div>

    <div class="editorial-hero__marquee-wrap eh-fade-up" style="--eh-delay:500ms">
      <div class="editorial-hero__marquee-track" aria-label="مطب تغذیه دکتر فرناز روح‌اله‌زادگان">
        <!-- مجموعه اول -->
        <div class="editorial-hero__marquee-content">
          <h1 class="editorial-hero__marquee-text">مطب تغذیه دکتر فرناز روح‌اله‌زادگان</h1>
  
          <span class="editorial-hero__marquee-text">مطب تغذیه دکتر فرناز روح‌اله‌زادگان</span>
         
          <span class="editorial-hero__marquee-text">مطب تغذیه دکتر فرناز روح‌اله‌زادگان</span>
        </div>
        <!-- مجموعه دوم (کپی کامل جهت ایجاد حلقه بی‌نهایت) -->
        <div class="editorial-hero__marquee-content" aria-hidden="true">
          <span class="editorial-hero__marquee-text">مطب تغذیه دکتر فرناز روح‌اله‌زادگان</span>

          <span class="editorial-hero__marquee-text">مطب تغذیه دکتر فرناز روح‌اله‌زادگان</span>
   
          <span class="editorial-hero__marquee-text">مطب تغذیه دکتر فرناز روح‌اله‌زادگان</span>
        </div>
      </div>
    </div>

    <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/doctor-portrait-opt.webp' ) ); ?>" alt="دکتر فرناز روح‌اله‌زادگان، متخصص تغذیه و رژیم درمانی"
      fetchpriority="high" class="editorial-hero__portrait eh-rise-in" style="--eh-delay:300ms">

    <div class="editorial-hero__rule eh-line" style="--eh-delay:1200ms" aria-hidden="true"></div>

    <div class="editorial-hero__footer">
      <div class="editorial-hero__footer-block eh-fade-up" style="--eh-delay:1400ms">
        <p>متخصص تغذیه و رژیم‌درمانی</p>
        <p>فرناز روح‌اله‌زادگان</p>
        <p>اردبیل، مجتمع پزشکان</p>
      </div>
      <div class="editorial-hero__footer-block editorial-hero__footer-block--end eh-fade-up" style="--eh-delay:1550ms">
        <p>برای گرفتن نوبت</p>
        <p><a href="tel:04533274041">۰۴۵۳۳۲۷۴۰۴۱</a></p>
      </div>
    </div>
  
    <!-- کارت معرفی مخصوص موبایل -->
    <div class="eh-m"><h2>مطب تغذیه دکتر فرناز روح‌اله‌زادگان</h2>
    <p>متخصص تغذیه و رژیم‌درمانی</p><p>اردبیل، مجتمع پزشکان</p>
    <a class="eh-m-call" href="tel:04533274041">تماس برای گرفتن نوبت</a>
    <div class="eh-m-row"><a href="#bmi">محاسبه BMI</a><a href="#hero-location">آدرس مطب</a></div></div>
  </section>

  <!-- استایل موبایل بخش اول -->
  <style>
  .eh-m{display:none}
  @media (max-width:640px){
   #hero-intro{height:auto;min-height:100svh;display:flex;flex-direction:column}
   #hero-intro .editorial-hero__marquee-wrap,#hero-intro .editorial-hero__footer,#hero-intro .editorial-hero__rule{display:none}
   #hero-intro .editorial-hero__portrait{position:relative;inset:auto;left:auto;transform:none;animation:none;opacity:1;flex:1 1 0;min-height:300px;width:100%;max-width:none;height:auto;margin:0;padding-top:84px;object-fit:contain;object-position:bottom center}
   .eh-m{display:block;position:relative;z-index:30;margin-top:-18px;padding:24px 20px 22px;background:#fff;border-radius:28px 28px 0 0;text-align:center;color:#1b2547;box-shadow:0 -10px 30px rgba(0,0,0,.25)}
   .eh-m h2{font-size:22px;font-weight:800;line-height:1.6;color:#1b2547;margin:0}
   .eh-m p{font-size:14px;line-height:2;color:#5b6278;margin:2px 0 0}
   .eh-m a{display:flex;align-items:center;justify-content:center;min-height:50px;border-radius:14px;font-size:16px;font-weight:700}
   .eh-m .eh-m-call{margin-top:16px;background:#f2a93b;color:#1b2547}
   .eh-m .eh-m-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px}
   .eh-m .eh-m-row a{min-height:46px;border:1.5px solid #d5d9e4;color:#1b2547;font-size:14px}
  }
  </style>

  <!-- بخش ۳: آدرس و موقعیت مکانی -->
  <section class="section hero shadow" style="background-image: url('<?php echo esc_url( get_theme_file_uri( 'assets/images/loc.webp' ) ); ?>')"
    aria-label="موقعیت مکانی" id="hero-location">
    <div class="container">
      <div class="hero-content">
        <p class="hero-subtitle">اردبیل، مجتمع پزشکان، طبقه ۶، واحد ۱۸۹</p>
      </div>
    </div>
  </section>

  <section class="section feature" aria-label="feature" id="features">
    <div class="container">
      <h3 class="section-title headline-md text-center" data-reveal="bottom">
        چرا همراهی با ما نتیجه می‌دهد
      </h3>

      <ul class="feature-list grid">
        <li>
          <div class="feature-card" data-reveal="bottom">
            <div class="icon"><i class="fa-solid fa-basket-shopping"></i></div>
            <h3 class="headline-sm card-title">کاملاً اقتصادی</h3>
            <p class="card-text">برنامه‌ها طوری طراحی می‌شوند که با بودجه واقعی و سفره خانواده هم‌خوانی داشته باشند.
            </p>
          </div>
        </li>
        <li>
          <div class="feature-card" data-reveal="bottom">
            <div class="icon"><i class="fa-solid fa-flask"></i></div>
            <h3 class="headline-sm card-title">علمی و اصولی</h3>
            <p class="card-text">رژیم‌ها بر اساس آخرین یافته‌های علوم تغذیه و نیازهای اساسی بدن تنظیم می‌شوند.</p>
          </div>
        </li>
        <li>
          <div class="feature-card" data-reveal="bottom">
            <div class="icon"><i class="fa-solid fa-comments"></i></div>
            <h3 class="headline-sm card-title">پیگیری و پشتیبانی</h3>
            <p class="card-text">همراهی مستمر و مرحله‌به‌مرحله در طول دوره برای تثبیت عادات و رسیدن به بهترین نتیجه.
            </p>
          </div>
        </li>
        <li>
          <div class="feature-card" data-reveal="bottom">
            <div class="icon"><i class="fa-solid fa-leaf"></i></div>
            <h3 class="headline-sm card-title">سالم و پایدار</h3>
            <p class="card-text">اصلاح سبک زندگی و اصلاح عادات غذایی نادرست به جای محرومیت‌های شدید و موقت.</p>
          </div>
        </li>
        <li>
          <div class="feature-card" data-reveal="bottom">
            <div class="icon"><i class="fa-solid fa-chart-line"></i></div>
            <h3 class="headline-sm card-title">نتیجه محور</h3>
            <p class="card-text">هدف‌گذاری شفاف و ارزیابی مداوم روند پیشرفت متناسب با شرایط اختصاصی هر فرد.</p>
          </div>
        </li>
        <li>
          <div class="feature-card" data-reveal="bottom">
            <div class="icon"><i class="fa-solid fa-user-check"></i></div>
            <h3 class="headline-sm card-title">کاملاً شخصی‌سازی شده</h3>
            <p class="card-text">تنظیم برنامه بر اساس سن، میزان فعالیت روزانه، شرایط پزشکی و ترجیحات غذایی شما.</p>
          </div>
        </li>
      </ul>
    </div>

  </section>
  <!-- 
        - #LISTING
      -->
  <section class="section listing" aria-labelledby="listing-label" id="doctor">
    <div class="container">
      <ul class="grid-list">
        <li>
          <h2 class="headline-md" data-reveal="left">خدمات تخصصی دستگاه‌های لاغری و فرم‌دهی بدن</h2>
        </li>
        <li>
          <div class="listing-card" data-reveal="bottom">
            <div>
              <h3 class="headline-sm card-title">لیفتینگ صورت</h3>
              <p class="card-text">جوانسازی، سفت کردن پوست و رفع افتادگی‌های سطحی صورت.</p>
            </div>
          </div>
        </li>
        <li>
          <div class="listing-card" data-reveal="bottom">
            <div>
              <h3 class="headline-sm card-title">کاهش سایز پهلوها</h3>
              <p class="card-text">درهم‌شکستن بافت‌های چربی مقاوم در نواحی اطراف کمر و پهلو.</p>
            </div>
          </div>
        </li>
        <li>
          <div class="listing-card" data-reveal="bottom">
            <div>
              <h3 class="headline-sm card-title">رفع غبغب</h3>
              <p class="card-text">زاویه‌سازی تخصصی صورت و رفع چربی‌های متراکم زیر چانه.</p>
            </div>
          </div>
        </li>
        <li>
          <div class="listing-card" data-reveal="bottom">
            <div>
              <h3 class="headline-sm card-title">لاغری شکم</h3>
              <p class="card-text">کاهش سلولیت، فرم‌دهی و صاف کردن عضلات ناحیه شکمی.</p>
            </div>
          </div>
        </li>
        <li>
          <div class="listing-card" data-reveal="bottom">
            <div>
              <h3 class="headline-sm card-title">رفع چربی‌موضعی کمر</h3>
              <p class="card-text">بهبود خطوط پشتی بدن و از بین بردن توده‌ چربی مقاوم خط سوتین.</p>
            </div>
          </div>
        </li>
        <li>
          <div class="listing-card" data-reveal="bottom">
            <div>
              <h3 class="headline-sm card-title">فرم‌دهی ران‌ها</h3>
              <p class="card-text">کاهش سایز هوشمند سلولیت‌های ران و هموارسازی پوست بدن.</p>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </section>
  <!--قههرمان-->

  <section class="section success-stories" aria-labelledby="success-label" id="blog">
    <div class="container">

      <p class="section-subtitle title-lg text-center" id="success-label" data-reveal="bottom">
        داستان‌هایی که باورشان می‌کنید
      </p>

      <h2 class="section-title headline-md text-center" data-reveal="bottom">
        قهرمانان رژیم
      </h2>

      <?php $champions = require get_theme_file_path( 'inc/champions-data.php' ); ?>
      <div class="fz-car">
        <ul class="fz-car__track">
          <?php foreach ( array_slice( $champions, 0, 10 ) as $person ) { get_template_part( 'template-parts/champion-card', null, $person ); } ?>
          <li class="fz-car__more">
            <a href="<?php echo esc_url( home_url( '/champions/' ) ); ?>">
              <span aria-hidden="true">←</span>
              دیدن همه‌ی قهرمانان
            </a>
          </li>
        </ul>
        <div class="fz-car__nav">
          <button type="button" data-dir="-1" aria-label="قبلی">→</button>
          <button type="button" data-dir="1" aria-label="بعدی">←</button>
        </div>
      </div>

      <style>
        #blog .section-title { color: #fff; text-shadow: none; margin-bottom: 40px; }
        .fz-car__track { display: flex; gap: 22px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 14px 4px 20px; margin: 0; list-style: none; scrollbar-width: none; }
        .fz-car__track::-webkit-scrollbar { display: none; }
        .fz-car__track > li { flex: 0 0 min(78vw, 320px); scroll-snap-align: start; }
        .fz-car__track > .success-card { max-width: none; }
        .fz-car__track > .success-card:hover { transform: none; }
        .fz-car__more { display: flex; }
        .fz-car__more a { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 14px; min-height: 320px; border: 2px dashed rgba(127,137,165,.55); border-radius: 22px; background: rgba(127,137,165,.12); color: inherit; font-size: 18px; font-weight: 700; }
        .fz-car__more span { display: grid; place-items: center; width: 58px; height: 58px; border-radius: 50%; background: #f2a93b; color: #1b2547; font-size: 26px; }
        .fz-car__nav { display: flex; justify-content: center; gap: 12px; }
        .fz-car__nav button { width: 46px; height: 46px; border-radius: 50%; background: #f2a93b; color: #1b2547; font-size: 20px; cursor: pointer; }
      </style>

      <script>
      (function () {
        var car = document.querySelector('.fz-car');
        if (!car) { return; }
        var track = car.querySelector('.fz-car__track');
        var paused = false, visible = false, resume;
        // صفحه راست‌به‌چپ است، پس «جلو» یعنی اسکرول به چپ
        var move = function (dir) {
          var step = track.firstElementChild.offsetWidth + 22;
          var max = track.scrollWidth - track.clientWidth;
          var pos = Math.abs(track.scrollLeft);
          if (dir > 0 && pos >= max - 5) { track.scrollTo({ left: 0, behavior: 'smooth' }); }
          else { track.scrollBy({ left: -dir * step, behavior: 'smooth' }); }
        };
        // وقتی کاربر خودش دست می‌زند، چند ثانیه حرکت خودکار متوقف می‌شود
        var hold = function () {
          paused = true;
          clearTimeout(resume);
          resume = setTimeout(function () { paused = false; }, 6000);
        };
        ['touchstart', 'touchmove', 'pointerdown', 'wheel', 'mousemove', 'focusin'].forEach(function (ev) {
          car.addEventListener(ev, hold, { passive: true });
        });
        car.querySelectorAll('.fz-car__nav button').forEach(function (b) {
          b.addEventListener('click', function () { move(Number(b.dataset.dir)); });
        });
        if ('IntersectionObserver' in window) {
          new IntersectionObserver(function (e) { visible = e[0].isIntersecting; }, { threshold: 0.3 }).observe(car);
        } else { visible = true; }
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          setInterval(function () { if (visible && !paused && !document.hidden) { move(1); } }, 3500);
        }
      })();
      </script>

      <div class="success-cta" data-reveal="bottom">
        <p class="success-cta__text">حالا نوبت <span>شماست</span> که قهرمان بعدی این مجموعه باشید</p>
        <a href="tel:04533274041" class="btn has-before title-md">همین حالا وقت بگیر</a>
      </div>

      

    </div>
  </section>
  <!-- ماشین‌حساب BMI -->
  <section class="section fz-bmi" id="bmi" aria-labelledby="fz-bmi-title">
    <div class="container">
      <h2 class="section-title headline-md text-center" id="fz-bmi-title">شاخص توده بدنی (BMI) خود را بسنجید</h2>
      <div class="fz-bmi-box">
        <div id="fz-bmi-form">
          <label>قد (سانتی‌متر)<input name="height" inputmode="decimal" autocomplete="off" placeholder="مثلاً ۱۶۵"></label>
          <label>وزن (کیلوگرم)<input name="weight" inputmode="decimal" autocomplete="off" placeholder="مثلاً ۶۸"></label>
          <label>سن (اختیاری)<input name="age" inputmode="numeric" autocomplete="off" placeholder="مثلاً ۳۰"></label>
          <button type="button">محاسبه کن</button>
        </div>
        <div class="fz-bmi-result" aria-live="polite">
          <p data-msg>قد و وزن خود را وارد کنید تا نتیجه اینجا نمایش داده شود.</p>
          <div data-out hidden>
            <strong data-value></strong>
            <b data-label></b>
            <div class="fz-bmi-bar" data-bar><i style="flex:3.5;background:#4aa3df"></i><i style="flex:6.5;background:#43a866"></i><i style="flex:5;background:#f2a93b"></i><i style="flex:10;background:#d9534f"></i><span data-pin></span></div>
            <p data-range></p>
            <a href="tel:04533274041">برای دریافت مشاوره تماس بگیرید</a>
          </div>
        </div>
      </div>
      <p class="fz-bmi-note">BMI یک ارزیابی اولیه است و درصد چربی و عضله را نشان نمی‌دهد. برای ورزشکاران، دوران بارداری و شیردهی معیار دقیقی نیست.</p>
    </div>
  </section>

  <style>
    .fz-bmi { background: #f5f6f9; }
    .fz-bmi .section-title { margin-bottom: 40px; }
    .fz-bmi-box { max-width: 860px; margin: auto; display: grid; grid-template-columns: 1fr 1fr; background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 12px 36px rgba(27,37,71,.12); }
    .fz-bmi #fz-bmi-form { padding: 32px; display: grid; gap: 18px; align-content: center; }
    .fz-bmi label { display: grid; gap: 6px; font-size: 15px; font-weight: 700; color: #1b2547; }
    .fz-bmi input { width: 100%; padding: 12px 16px; font: inherit; font-size: 16px; border: 1px solid #d5d9e4; border-radius: 10px; }
    .fz-bmi input:focus { outline: 2px solid #1b2547; border-color: transparent; }
    .fz-bmi button { padding: 14px; font: inherit; font-size: 16px; font-weight: 700; color: #fff; background: #1b2547; border-radius: 10px; cursor: pointer; }
    .fz-bmi button:hover { background: #2f3d6e; }
    .fz-bmi-result { padding: 32px; display: flex; flex-direction: column; justify-content: center; text-align: center; background: #1b2547; color: #fff; font-size: 15px; line-height: 2; }
    .fz-bmi-result strong { display: block; font-size: 60px; line-height: 1.3; }
    .fz-bmi-result b { font-size: 20px; }
    .fz-bmi-bar { position: relative; display: flex; direction: ltr; height: 10px; margin: 20px 0; }
    .fz-bmi-bar span { position: absolute; top: -5px; width: 4px; height: 20px; margin-left: -2px; background: #fff; border-radius: 2px; }
    .fz-bmi-result a { display: inline-block; margin-top: 14px; padding: 10px 22px; border-radius: 30px; background: #f2a93b; color: #1b2547; font-weight: 700; }
    .fz-bmi-note { max-width: 860px; margin: 18px auto 0; text-align: center; font-size: 13px; line-height: 2; color: #666; }
    @media (max-width: 767px) { .fz-bmi-box { grid-template-columns: 1fr; } .fz-bmi #fz-bmi-form, .fz-bmi-result { padding: 24px 20px; } }
  </style>

  <script>
  (function () {
    var form = document.getElementById('fz-bmi-form');
    if (!form) { return; }
    var box = form.parentNode;
    var q = function (s) { return box.querySelector(s); };
    var fa = function (n) { return n.toLocaleString('fa-IR', { maximumFractionDigits: 1 }); };
    // اعداد فارسی و عربی هم پذیرفته می‌شوند و هر نویسه‌ی اضافه حذف می‌شود
    var read = function (name) {
      var t = q('[name=' + name + ']').value
        .replace(/[۰-۹]/g, function (d) { return d.charCodeAt(0) - 1776; })
        .replace(/[٠-٩]/g, function (d) { return d.charCodeAt(0) - 1632; })
        .replace(/[٫،,\/]/g, '.')
        .replace(/[^0-9.]/g, '');
      return parseFloat(t);
    };
    var show = function (msg) {
      q('[data-msg]').textContent = msg;
      q('[data-msg]').hidden = !msg;
      q('[data-out]').hidden = !!msg;
    };
    var calc = function () {
      var h = read('height'), w = read('weight'), age = read('age');
      if (h > 0 && h < 3 && h % 1 !== 0) { h = h * 100; }   // اگر قد به متر وارد شد
      if (!(h >= 50 && h <= 260 && w >= 10 && w <= 400)) {
        show('قد (سانتی‌متر) و وزن (کیلوگرم) را کامل وارد کنید.');
        return false;
      }
      var m = h / 100;
      var bmi = Math.round(w / (m * m) * 10) / 10;   // وزن ÷ مربع قد (متر)
      var child = age < 20;
      var label = child ? 'زیر ۲۰ سال: تفسیر با نمودار رشد سنی انجام می‌شود'
        : bmi < 18.5 ? 'کمبود وزن'
        : bmi < 25 ? 'وزن طبیعی'
        : bmi < 30 ? 'اضافه وزن'
        : bmi < 35 ? 'چاقی درجه ۱'
        : bmi < 40 ? 'چاقی درجه ۲'
        : 'چاقی درجه ۳';

      show('');
      q('[data-value]').textContent = fa(bmi);
      q('[data-label]').textContent = label;
      q('[data-bar]').style.display = child ? 'none' : 'flex';
      q('[data-pin]').style.left = Math.min(100, Math.max(0, (bmi - 15) / 25 * 100)) + '%';
      q('[data-range]').textContent = child ? '' : 'محدوده‌ی وزن طبیعی برای قد شما: ' + fa(18.5 * m * m) + ' تا ' + fa(24.9 * m * m) + ' کیلوگرم';
      return true;
    };
    var result = q('.fz-bmi-result');
    var go = function () {
      calc();
      if (window.innerWidth < 768) { result.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    };
    form.addEventListener('input', calc);
    form.querySelector('button').addEventListener('click', go);
    form.addEventListener('keydown', function (e) { if (e.key === 'Enter') { go(); } });
  })();
  </script>

</article>



<!-- 
    - #FOOTER
  -->

</main>

<?php get_footer();
