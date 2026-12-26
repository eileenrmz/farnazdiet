<main>

<article>

  <!--
    - این بخش (هیرو، معرفی، کارت‌های خدمات و توضیح تفصیلی هر خدمت) با React ساخته
    - و در پوشه‌ی frontend/ این پروژه قرار داره. بعد از `npm run build`، خروجی
    - مستقیم توی static/react/ ساخته می‌شه و همینجا مونت می‌شه.
  -->
  <div id="axion-service-root"><?php farnaz_django_html( 'service-react' ); ?></div>

  

      <?php farnaz_django_html( 'service-list' ); ?>

      <!-- FAQ Section -->
      <section class="faq-section-b">
        <div class="container">
          <h2 class="faq-title">سوالات متداول درباره رژیم، لاغری و دستگاه رافوس</h2>

          <div class="faq-container">

            <details class="faq-item" open>
              <summary class="faq-question">آیا رژیم‌های شما سخت است؟</summary>
              <div class="faq-answer">
                <p>خیر. رژیم‌ها بر اساس شرایط زندگی و سفره خانواده طراحی می‌شوند. هدف ما این نیست که شما
                  را وارد یک برنامه سخت و طاقت‌فرسا کنیم، بلکه می‌خواهیم برنامه‌ای داشته باشید که
                  بتوانید آن را ادامه دهید.</p>
              </div>
            </details>

            <details class="faq-item">
              <summary class="faq-question">آیا باید غذای جداگانه بپزم؟</summary>
              <div class="faq-answer">
                <p>در بیشتر موارد خیر. رژیم غذایی با همان غذاهای معمول خانه تنظیم می‌شود و نیازی به
                  پخت‌وپز جداگانه نیست.</p>
              </div>
            </details>

            <details class="faq-item">
              <summary class="faq-question">آیا برای شروع رژیم حتماً باید آزمایش بدهم؟</summary>
              <div class="faq-answer">
                <p>نه برای همه افراد. با توجه به گرانی چکاپ‌ها، ما آزمایش را فقط زمانی پیشنهاد می‌کنیم
                  که واقعاً لازم باشد. در بسیاری از موارد با شرح حال کامل، ارزیابی دقیق، بادی آنالایزر
                  و بیواسکن می‌توان برنامه غذایی مناسبی تنظیم کرد.</p>
              </div>
            </details>

            <details class="faq-item">
              <summary class="faq-question">چند جلسه مشاوره لازم است؟</summary>
              <div class="faq-answer">
                <p>تعداد جلسات برای همه افراد یکسان نیست. بدن، هدف، میزان اضافه وزن و کمبود وزن، سبک
                  زندگی، سابقه رژیم، بیماری‌های زمینه‌ای و میزان پایبندی هر فرد متفاوت است. به همین
                  دلیل، تعداد جلسات بعد از ارزیابی اولیه مشخص می‌شود.</p>
              </div>
            </details>

            <details class="faq-item">
              <summary class="faq-question">آیا مشاوره اولیه برای تعیین تعداد جلسات دستگاه رایگان است؟
              </summary>
              <div class="faq-answer">
                <p>بله، برای خدمات دستگاه و تعیین تعداد جلسات مورد نیاز، مشاوره اولیه انجام می‌شود تا
                  مشخص شود چه تعداد جلسه برای شرایط بدن شما مناسب‌تر است.</p>
              </div>
            </details>

            <details class="faq-item">
              <summary class="faq-question">آیا لاغری با دستگاه درد دارد؟</summary>
              <div class="faq-answer">
                <p>خیر. دستگاه RF رافوس غیرتهاجمی و معمولاً بدون درد است. بیشتر مراجعین فقط گرمای
                  کنترل‌شده را احساس می‌کنند.</p>
              </div>
            </details>

            <details class="faq-item">
              <summary class="faq-question">آیا نتیجه لاغری با دستگاه برمی‌گردد؟</summary>
              <div class="faq-answer">
                <p>اگر سبک زندگی اصلاح نشود، بله احتمال برگشت وجود دارد. لاغری با هر روشی حتی اسلیو معده
                  و لیپوساکشن (لیپوپلاستی) اگر همراه با اصلاح تغذیه و عادت‌های روزانه نباشد، ماندگار
                  نخواهد بود. به همین دلیل ما همیشه دستگاه را در کنار رژیم اصولی و اصلاح سبک زندگی
                  پیشنهاد می‌کنیم.</p>
              </div>
            </details>

            <details class="faq-item">
              <summary class="faq-question">هزینه ویزیت و دستگاه چقدر است؟</summary>
              <div class="faq-answer">
                <p>هزینه ویزیت بر اساس تعرفه وزارت بهداشت محاسبه می‌شود. هزینه خدمات دستگاه نیز با تخفیف
                  برای مراجعین در نظر گرفته شده است.</p>
              </div>
            </details>

          </div>
        </div>
      </section>

</article>

      <!-- 
    - #FOOTER
  -->

</main>

<!-- طراحی تکمیلی و پنجره‌ی تماس صفحه‌ی خدمات -->
<style>
  /* هیرو: عکس ورودی مطب در سمت چپ */
  .fz-hero > div:first-child {
    background: linear-gradient(to left, #fff 0%, rgba(255,255,255,.96) 45%, rgba(255,255,255,.15) 100%),
      url("<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-bg-opt.webp' ) ); ?>") left center / cover no-repeat !important;
  }
  @media (max-width: 1023px) {
    .fz-hero > div:first-child {
      background: linear-gradient(rgba(255,255,255,.9), rgba(255,255,255,.9)),
        url("<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-bg-opt.webp' ) ); ?>") left center / cover no-repeat !important;
    }
  }

  /* متن و عکس بخش‌های خدمات: اندازه‌ی یکسان */
  #axion-service-root section[id] p { font-size: 17px; line-height: 2; }
  #axion-service-root section[id] li { font-size: 15.5px; line-height: 1.9; }
  #axion-service-root section[id] img { aspect-ratio: 4 / 3; object-fit: cover; box-shadow: 0 12px 32px rgba(34,47,89,.12); }
  #axion-service-root img[src$="two.webp"] { object-fit: contain; background: #fff; }

  /* بخش درباره مطب: متن و عکس روبه‌روی هم */
  @media (min-width: 1024px) {
    #axion-service-root > section:nth-child(2) h2 { margin-bottom: 48px; }
    #axion-service-root > section:nth-child(2) div.hidden { grid-template-columns: 1fr 1fr; align-items: center; }
    #axion-service-root > section:nth-child(2) div.hidden > div { align-self: center; }
    #axion-service-root > section:nth-child(2) div.hidden > div p { font-size: 18px; line-height: 2.1; }
    #axion-service-root > section:nth-child(2) div.hidden > img { align-self: center; }
  }

  /* کارت‌های پایین صفحه: هم‌اندازه و وسط‌چین */
  .list-grid { display: flex; flex-wrap: wrap; justify-content: center; align-items: stretch; }
  .list-grid > li { display: flex; flex: 0 1 360px; }
  .list-grid .list-card { width: 100%; border-top: 4px solid #2196f3; }
  .list-grid .card-content { align-items: center; text-align: center; padding: 28px 24px; }
  .list-grid .card-content h3 { font-size: 20px; font-weight: 700; }
  .list-grid .card-content p { font-size: 15px; line-height: 2; }
  .list-grid .card-content .btn { align-self: center !important; }

  /* پنجره‌ی شفاف تماس */
  .fz-modal {
    margin: auto; width: min(92vw, 420px); max-height: 90vh; overflow: auto;
    padding: 28px 24px; border: 1px solid rgba(255,255,255,.7); border-radius: 20px;
    background: rgba(255,255,255,.82); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
    box-shadow: 0 24px 60px rgba(17,28,59,.3); text-align: center; color: #1b2545; direction: rtl;
  }
  .fz-modal::backdrop { background: rgba(17,28,59,.45); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); }
  .fz-modal h2 { font-size: 22px; font-weight: 700; margin-bottom: 8px; }
  .fz-modal p { font-size: 15px; line-height: 1.9; margin-bottom: 18px; }
  .fz-modal a {
    display: flex; justify-content: space-between; gap: 12px; margin-bottom: 10px; padding: 14px 18px;
    border-radius: 12px; background: #fff; border: 1px solid #e3e6ef; font-size: 15px; color: #1b2545;
  }
  .fz-modal a:hover, .fz-modal a:focus-visible { border-color: #2196f3; }
  .fz-modal a span:last-child { direction: ltr; font-weight: 700; }
  .fz-modal button { margin: 8px auto 0; padding: 8px 28px; border-radius: 10px; background: #1b2545; color: #fff; font-size: 15px; cursor: pointer; }
</style>

<dialog class="fz-modal" id="fz-contact" aria-labelledby="fz-contact-title">
  <h2 id="fz-contact-title">برای اطلاعات بیشتر تماس بگیرید</h2>
  <p>برای مشاوره و هماهنگی نوبت، از یکی از راه‌های زیر با ما در ارتباط باشید.</p>
  <a href="tel:04533274041"><span>تلفن مطب</span><span>04533274041</span></a>
  <a href="tel:09382295411"><span>موبایل</span><span>09382295411</span></a>
  <a href="https://rubika.ir/farnaz_dietitian" target="_blank" rel="noopener"><span>روبیکا</span><span>@farnaz_dietitian</span></a>
  <a href="https://instagram.com/farnaz_dietitian" target="_blank" rel="noopener"><span>اینستاگرام</span><span>@farnaz_dietitian</span></a>
  <button type="button" autofocus>بستن</button>
</dialog>

<script>
(function () {
  var box = document.getElementById('fz-contact');
  if (!box || !box.showModal) { return; }
  document.addEventListener('click', function (e) {
    if (e.target.closest('.list-card, #axion-service-root a.group.block')) {
      e.preventDefault();
      box.showModal();
    } else if (e.target === box || e.target.closest('#fz-contact button')) {
      box.close();
    }
  });
})();
</script>
