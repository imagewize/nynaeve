{{--
  Seasonal decoration for the Christmas home templates. Not stored in page content:
  the render_block filter in app/filters.php injects it into the .xm-hero / .xm-close groups.
  $part: 'hero' (snow, garland, sleigh, snow drift) or 'close' (garland).
--}}
@if ($part === 'hero')
<div class="xm-snow s1" aria-hidden="true"></div>
<div class="xm-snow s2" aria-hidden="true"></div>
<div class="xm-snow s3" aria-hidden="true"></div>
<svg class="xm-garland" viewBox="0 0 1440 96" preserveAspectRatio="xMidYMin slice" aria-hidden="true">
    <path d="M-10 6 Q 180 84 360 22 T 720 22 T 1080 22 T 1450 6"/>
    <g>
      <circle class="xm-bulb" style="--i:0" cx="120" cy="52" r="9"/>
      <circle class="xm-bulb" style="--i:1" cx="250" cy="62" r="9"/>
      <circle class="xm-bulb" style="--i:2" cx="380" cy="30" r="9"/>
      <circle class="xm-bulb" style="--i:3" cx="520" cy="40" r="9"/>
      <circle class="xm-bulb" style="--i:4" cx="650" cy="30" r="9"/>
      <circle class="xm-bulb" style="--i:5" cx="790" cy="40" r="9"/>
      <circle class="xm-bulb" style="--i:6" cx="930" cy="30" r="9"/>
      <circle class="xm-bulb" style="--i:7" cx="1070" cy="40" r="9"/>
      <circle class="xm-bulb" style="--i:8" cx="1210" cy="32" r="9"/>
      <circle class="xm-bulb" style="--i:9" cx="1340" cy="20" r="9"/>
    </g>
  </svg>
<div class="xm-sky" aria-hidden="true">
    <div class="xm-sleigh"><div class="xm-lift">
      <svg viewBox="-110 -40 590 150">
        <defs>
          <linearGradient id="trail" x1="0" x2="1">
            <stop offset="0" stop-color="#f2b632" stop-opacity="0"/>
            <stop offset="1" stop-color="#f2b632" stop-opacity=".85"/>
          </linearGradient>
          <symbol id="star" viewBox="-5 -5 10 10"><path d="M0-5 L1.2-1.2 L5 0 L1.2 1.2 L0 5 L-1.2 1.2 L-5 0 L-1.2-1.2Z"/></symbol>
        </defs>

        <!-- magic dust trail behind the sleigh -->
        <path d="M-108 78 C-70 76 -30 72 10 66 L10 74 C-30 80 -70 82 -108 78Z" fill="url(#trail)"/>
        <g fill="#f8d77a">
          <use class="xm-twinkle" href="#star" x="-96" y="62" width="9" height="9"/>
          <use class="xm-twinkle" href="#star" x="-72" y="84" width="7" height="7"/>
          <use class="xm-twinkle" href="#star" x="-52" y="60" width="11" height="11"/>
          <use class="xm-twinkle" href="#star" x="-30" y="86" width="8" height="8"/>
          <use class="xm-twinkle" href="#star" x="-12" y="64" width="7" height="7"/>
        </g>

        <!-- sleigh -->
        <g>
          <!-- gift sack -->
          <path d="M14 44 C6 22 30 8 44 20 C54 30 50 42 48 48 Z" fill="#8a3b22"/>
          <path d="M14 44 C6 22 30 8 44 20" fill="none" stroke="#a9502f" stroke-width="3" stroke-linecap="round"/>
          <path d="M40 22 L47 14 M40 22 L33 15" stroke="#f2b632" stroke-width="3" stroke-linecap="round"/>
          <!-- small gifts -->
          <rect x="56" y="30" width="16" height="16" rx="2" fill="#15803d"/><path d="M64 30 V46 M56 38 H72" stroke="#f8d77a" stroke-width="2.4"/>
          <rect x="74" y="36" width="12" height="10" rx="2" fill="#f2b632"/><path d="M80 36 V46" stroke="#c8102e" stroke-width="2.2"/>
          <!-- Santa -->
          <path d="M92 50 C92 32 100 22 112 22 C124 22 130 32 130 50Z" fill="#c8102e"/>
          <path d="M92 48 H130" stroke="#fff" stroke-width="3.5"/>
          <circle cx="112" cy="14" r="8.5" fill="#f3c39a"/>
          <path d="M104 15 C104 24 108 28 112 28 C116 28 120 24 120 15 C116 19 108 19 104 15Z" fill="#fff"/>
          <path d="M103 12 C102 -2 114 -6 124 0 L121 8 Z" fill="#c8102e"/>
          <rect x="102.5" y="9" width="18" height="4.5" rx="2.2" fill="#fff"/>
          <circle cx="125" cy="0" r="3.6" fill="#fff"/>
          <!-- arm and reins -->
          <path d="M126 36 L148 44" stroke="#c8102e" stroke-width="6" stroke-linecap="round"/>
          <circle cx="150" cy="45" r="3.6" fill="#fff"/>
          <!-- basket: swan-neck front, gold rail -->
          <path d="M6 70 C-2 54 -2 38 6 28 C9 24 15 27 14 33 C14 50 26 58 52 58 L156 58 C172 58 180 50 186 38 C189 33 195 35 193 42 C190 62 172 74 150 74 H32 C20 74 10 74 6 70Z" fill="#b00e28" stroke="#f2b632" stroke-width="3" stroke-linejoin="round"/>
          <path d="M20 64 C60 66 130 66 176 62" fill="none" stroke="#f2b632" stroke-width="2.4" stroke-linecap="round"/>
          <!-- runner with front curl -->
          <path d="M-6 88 C40 92 150 92 190 86 C204 83 208 70 198 64 C192 60 184 64 187 70" fill="none" stroke="#f2b632" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M44 74 L42 89 M124 74 L126 90 M170 72 L174 86" stroke="#f2b632" stroke-width="3.4" stroke-linecap="round"/>
          <!-- lantern -->
          <path d="M-2 28 V18" stroke="#f2b632" stroke-width="2.4"/><rect x="-7" y="6" width="10" height="13" rx="3" fill="#ffd66b"/>
          <circle cx="-2" cy="12" r="12" fill="#ffd66b" opacity=".22"/>
        </g>

        <!-- reins (gold line from Santa's hand to both collars) -->
        <path d="M152 45 C185 44 205 44 232 44 C265 44 300 42 340 40" fill="none" stroke="#f8d77a" stroke-width="1.6"/>

        <!-- reindeer 1 -->
        <g transform="translate(232 6)"><g class="xm-team xm-team--b">
          <g id="deer" fill="#e8eef9" stroke="#e8eef9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M-2 38 C0 26 18 18 40 20 C56 21 68 22 78 24 C84 25 86 29 86 33 C86 45 72 51 58 51 L24 51 C10 51 -3 47 -2 38Z" stroke="none"/>
            <path d="M68 28 L90 6 L103 13 L84 40Z" stroke="none"/>
            <path d="M91 3 C97 -2 110 0 117 6 C121 10 117 14 112 14 L103 15 C96 15 89 9 91 3Z" stroke="none"/>
            <path d="M-1 34 L-9 30 L-6 40Z" stroke="none"/>
            <!-- ear + antlers -->
            <path d="M93 1 L88 -7 L99 -1Z" stroke="none"/>
            <path d="M98 -1 C94 -11 96 -19 90 -25 M95 -9 C88 -11 84 -9 82 -15 M101 -2 C106 -11 104 -20 110 -26 M104 -11 C110 -11 114 -15 116 -21" fill="none" stroke-width="2.6"/>
            <!-- legs: front pair reaching, back pair kicking -->
            <path d="M72 46 L98 57 L110 55 M62 48 L86 66 L97 66" fill="none" stroke-width="5"/>
            <path d="M16 47 L-6 60 L-17 56 M26 49 L4 68 L-6 68" fill="none" stroke-width="5"/>
          </g>
          <!-- collar + eye -->
          <path d="M70 26 C76 32 78 40 74 48" fill="none" stroke="#c8102e" stroke-width="4" stroke-linecap="round"/>
          <circle cx="75" cy="34" r="3" fill="#f2b632"/>
          <circle cx="104" cy="6" r="1.8" fill="#0e1726"/>
          <path d="M20 29 C40 33 60 33 78 28" fill="none" stroke="#b8c6e2" stroke-width="2" opacity=".7"/>
        </g></g>

        <!-- reindeer 2 (lead, Rudolph) -->
        <g transform="translate(342 -2)"><g class="xm-team">
          <use href="#deer"/>
          <path d="M70 26 C76 32 78 40 74 48" fill="none" stroke="#c8102e" stroke-width="4" stroke-linecap="round"/>
          <circle cx="75" cy="34" r="3" fill="#f2b632"/>
          <circle cx="104" cy="6" r="1.8" fill="#0e1726"/>
          <circle class="xm-nose" cx="118" cy="8" r="4" fill="#ff3b4e"/>
        </g></g>
      </svg>
    </div></div>
  </div>
<svg class="xm-drift" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 70 L0 36 Q 120 12 240 32 T 480 30 T 720 36 T 960 28 T 1200 34 T 1440 26 L1440 70 Z" fill="#fff"/>
  </svg>
@else
<svg class="xm-garland" viewBox="0 0 1440 96" preserveAspectRatio="xMidYMin slice" aria-hidden="true">
    <path d="M-10 6 Q 180 84 360 22 T 720 22 T 1080 22 T 1450 6"/>
    <g>
      <circle class="xm-bulb" style="--i:0" cx="120" cy="52" r="9"/>
      <circle class="xm-bulb" style="--i:1" cx="250" cy="62" r="9"/>
      <circle class="xm-bulb" style="--i:2" cx="380" cy="30" r="9"/>
      <circle class="xm-bulb" style="--i:3" cx="520" cy="40" r="9"/>
      <circle class="xm-bulb" style="--i:4" cx="650" cy="30" r="9"/>
      <circle class="xm-bulb" style="--i:5" cx="790" cy="40" r="9"/>
      <circle class="xm-bulb" style="--i:6" cx="930" cy="30" r="9"/>
      <circle class="xm-bulb" style="--i:7" cx="1070" cy="40" r="9"/>
      <circle class="xm-bulb" style="--i:8" cx="1210" cy="32" r="9"/>
      <circle class="xm-bulb" style="--i:9" cx="1340" cy="20" r="9"/>
    </g>
  </svg>
@endif
