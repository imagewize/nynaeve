<?php
/**
 * Blueprint Diagram: server-rendered SVG (indexable, works without JS) plus
 * the phone list shown under 760px. All copy comes from block attributes.
 *
 * @var array $attributes Block attributes.
 */
$a = $attributes;
$e = static fn ($v) => esc_html((string) $v);

$inputs = array_slice((array) ($a['inputs'] ?? []), 0, 4);
$outputs = array_slice((array) ($a['outputs'] ?? []), 0, 4);
$stages = array_slice((array) ($a['coreStages'] ?? []), 0, 4);

// Row geometry from the mockup: four rows, 120px apart.
$rows = [80, 200, 320, 440];

// Pin y-offsets on the core and the traces, copied from the mockup.
$left_traces = [
    'M230,115 H340 V230 H470',
    'M230,235 H400 V290 H470',
    'M230,355 H400 V330 H470',
    'M230,475 H340 V390 H470',
];
$right_traces = [
    'M730,230 H850 V115 H960',
    'M730,290 H900 V235 H960',
    'M730,330 H900 V355 H960',
    'M730,390 H850 V475 H960',
];

$block = static function (array $item, int $x, int $w, int $y, bool $tag_on_left) use ($e) {
    $gate = ! empty($item['gate']);
    $out = '<g class="bpd-block '.($tag_on_left ? 'bpd-in' : 'bpd-out').($gate ? ' bpd-block--gate' : '').'">';
    $out .= '<rect class="blk" x="'.$x.'" y="'.$y.'" width="'.$w.'" height="70" rx="6"/>';
    $out .= '<rect class="hl" x="'.$x.'" y="'.$y.'" width="'.$w.'" height="70" rx="6"/>';
    if ($gate) {
        $out .= '<rect class="gate" x="'.$x.'" y="'.$y.'" width="'.$w.'" height="70" rx="6"/>';
    }
    $out .= '<text class="t-big'.($gate ? ' t-amber' : '').'" x="'.($x + 14).'" y="'.($y + 28).'">'.$e($item['title'] ?? '').'</text>';
    $out .= '<text class="t-sm t-dim" x="'.($x + 14).'" y="'.($y + 48).'">'.$e($item['sub'] ?? '').'</text>';
    if (! empty($item['tag'])) {
        $tx = $x + $w - 74;
        $out .= '<rect class="tag-setup" x="'.$tx.'" y="'.($y - 8).'" width="66" height="16" rx="8"/>';
        $out .= '<text class="t-xs t-green" x="'.($tx + 33).'" y="'.($y + 3.5).'" text-anchor="middle">'.$e($item['tag']).'</text>';
    }
    $out .= '</g>';

    return $out;
};

$uid = wp_unique_id('bpd-');
$wrapper = get_block_wrapper_attributes(['class' => 'bpd']);
?>
<div <?php echo $wrapper; ?>>
  <svg class="bpd__die" viewBox="0 0 1200 560" role="img" aria-labelledby="<?php echo $uid; ?>-t <?php echo $uid; ?>-d">
    <title id="<?php echo $uid; ?>-t"><?php echo $e($a['title'] ?? ''); ?></title>
    <desc id="<?php echo $uid; ?>-d"><?php echo $e($a['description'] ?? ''); ?></desc>

    <g stroke="var(--bpd-line-dim)" stroke-width="1" fill="none">
      <rect x="10" y="10" width="1180" height="540"/>
      <path d="M10 40h30M10 520h30M1160 40h30M1160 520h30"/>
    </g>
    <text class="t-xs t-dim" x="24" y="30"><?php echo $e($a['labelInputs'] ?? ''); ?></text>
    <text class="t-xs t-dim" x="470" y="30"><?php echo $e($a['labelCore'] ?? ''); ?></text>
    <text class="t-xs t-dim" x="960" y="30"><?php echo $e($a['labelOutputs'] ?? ''); ?></text>

    <g class="trace">
      <?php foreach ($left_traces as $i => $d) { ?>
        <path id="<?php echo $uid; ?>-L<?php echo $i + 1; ?>" data-lane="L<?php echo $i + 1; ?>" d="<?php echo $d; ?>"/>
      <?php } ?>
      <?php foreach ($right_traces as $i => $d) { ?>
        <path id="<?php echo $uid; ?>-R<?php echo $i + 1; ?>" data-lane="R<?php echo $i + 1; ?>" d="<?php echo $d; ?>"/>
      <?php } ?>
    </g>

    <circle class="ring" cx="600" cy="310" r="150"/>
    <rect class="corepulse" x="470" y="170" width="260" height="280" rx="10"/>
    <rect class="core" x="470" y="170" width="260" height="280" rx="10"/>
    <rect class="core-in" x="490" y="190" width="220" height="240" rx="6"/>
    <g class="pin">
      <?php foreach ([226, 286, 326, 386] as $py) { ?>
        <rect x="464" y="<?php echo $py; ?>" width="12" height="8"/>
        <rect x="724" y="<?php echo $py; ?>" width="12" height="8"/>
      <?php } ?>
    </g>
    <text class="t-big" x="600" y="255" text-anchor="middle"><?php echo $e($a['coreTitle'] ?? ''); ?></text>
    <text class="t-sm t-dim" x="600" y="278" text-anchor="middle"><?php echo $e($a['coreSub'] ?? ''); ?></text>
    <?php foreach ($stages as $i => $stage) {
        $sx = $i % 2 === 0 ? 510 : 610;
        $sy = $i < 2 ? 298 : 344; ?>
      <rect class="blk" x="<?php echo $sx; ?>" y="<?php echo $sy; ?>" width="80" height="34" rx="3"/>
      <text class="t-sm" x="<?php echo $sx + 40; ?>" y="<?php echo $sy + 22; ?>" text-anchor="middle"><?php echo $e($stage); ?></text>
    <?php } ?>
    <text class="t-xs t-dim" x="600" y="410" text-anchor="middle"><?php echo $e($a['coreNote'] ?? ''); ?></text>

    <?php
    foreach ($inputs as $i => $item) {
        echo $block((array) $item, 40, 190, $rows[$i], true);
    }
foreach ($outputs as $i => $item) {
    echo $block((array) $item, 960, 200, $rows[$i], false);
}
?>

    <?php for ($i = 1; $i <= 4; $i++) { ?>
      <circle class="packet" data-lane="L<?php echo $i; ?>" r="5" cx="0" cy="0" opacity="0"/>
    <?php } ?>
    <?php for ($i = 1; $i <= 4; $i++) { ?>
      <circle class="packet g" data-lane="R<?php echo $i; ?>" r="5" cx="0" cy="0" opacity="0"/>
    <?php } ?>

    <?php if (! empty($a['training'])) { ?>
      <rect class="tag-train" x="260" y="520" width="680" height="24" rx="12"/>
      <text class="t-xs t-amber" x="600" y="536" text-anchor="middle"><?php echo $e($a['training']); ?></text>
    <?php } ?>
  </svg>

  <div class="bpd__mob" role="group" aria-label="<?php echo esc_attr($a['mobileLabel'] ?? ''); ?>">
    <ol>
      <?php foreach ($inputs as $item) { ?>
        <li><b><?php echo $e($item['title'] ?? ''); ?></b><span><?php echo $e($item['mobile'] ?? ''); ?></span></li>
      <?php } ?>
      <li class="core"><b><?php echo $e($a['coreTitle'] ?? ''); ?></b><span><?php echo $e($a['coreMobile'] ?? ''); ?></span></li>
      <?php foreach ($outputs as $item) {
          if (empty($item['mobile'])) {
              continue;
          } ?>
        <li<?php echo ! empty($item['gate']) ? ' class="gate"' : ''; ?>><b><?php echo $e($item['title'] ?? ''); ?></b><span><?php echo $e($item['mobile']); ?></span></li>
      <?php } ?>
      <?php if (! empty($a['trainingMobile'])) { ?>
        <li><b><?php echo $e($a['trainingMobileTitle'] ?? ''); ?></b><span><?php echo $e($a['trainingMobile']); ?></span></li>
      <?php } ?>
    </ol>
  </div>

  <div class="bpd__legend" aria-hidden="true">
    <?php foreach ((array) ($a['legend'] ?? []) as $l) { ?>
      <span><i class="bpd-key bpd-key--<?php echo esc_attr($l['kind'] ?? 'in'); ?>"></i><?php echo $e($l['text'] ?? ''); ?></span>
    <?php } ?>
  </div>
</div>
