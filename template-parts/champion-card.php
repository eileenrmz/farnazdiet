<?php
/** کارت یک قهرمان */
$p = $args;
?>
<li class="success-card revealed">
  <div class="card-banner">
    <img loading="lazy" decoding="async" src="<?php echo esc_url( $p['url'] ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>">
    <?php if ( $p['kg'] ) : ?>
    <span class="card-banner__stat"><strong dir="ltr">-<?php echo (int) $p['kg']; ?></strong><small>کیلوگرم</small></span>
    <?php endif; ?>
  </div>
  <div class="success-content">
    <h3 class="card-title"><?php echo esc_html( $p['name'] ); ?></h3>
    <div class="card-text">
      <?php if ( $p['kg'] ) : ?>
        <span class="card-metric"><i class="fa-solid fa-weight-scale"></i> <?php echo (int) $p['kg']; ?> کیلوگرم کاهش وزن</span>
      <?php endif; ?>
      <?php if ( ! empty( $p['age'] ) ) : ?>
        <span class="card-metric card-metric--muted"><i class="fa-solid fa-cake-candles"></i> <?php echo (int) $p['age']; ?> سال</span>
      <?php endif; ?>
    </div>
  </div>
</li>
