<?php

namespace Database\Seeders\Support;

class ProductIllustration
{
    public static function for(string $produk, array $warna): ?string
    {
        $svg = self::shapes()[$produk] ?? null;

        if ($svg === null) {
            return null;
        }

        return str_replace(['@B', '@A'], [$warna[0], $warna[1]], $svg);
    }

    private static function shapes(): array
    {
        return [
            'Keripik Singkong' => <<<'SVG'
<path d="M80 125h140l-12 135H92z" fill="#d9a15a"/><path d="M80 125h140v22H80z" fill="#c48a43"/>
<g fill="#f6d77a" stroke="#e0b64a" stroke-width="4"><ellipse cx="110" cy="105" rx="24" ry="14" transform="rotate(-25 110 105)"/><ellipse cx="150" cy="90" rx="26" ry="15" transform="rotate(10 150 90)"/><ellipse cx="192" cy="105" rx="24" ry="14" transform="rotate(30 192 105)"/></g>
<rect x="112" y="170" width="76" height="52" rx="8" fill="#fff"/><path d="M126 208l16-22 14 16 10-10 16 16z" fill="#7bb661"/>
SVG,
            'Kue Kering Nastar' => <<<'SVG'
<rect x="85" y="110" width="130" height="155" rx="20" fill="#e8f3f8" stroke="#b9d4e0" stroke-width="5"/>
<rect x="78" y="88" width="144" height="28" rx="10" fill="#c0392b"/>
<g fill="#e8a838" stroke="#c98717" stroke-width="3"><circle cx="118" cy="232" r="21"/><circle cx="160" cy="236" r="21"/><circle cx="190" cy="204" r="21"/><circle cx="122" cy="190" r="21"/><circle cx="158" cy="196" r="21"/></g>
<g fill="#c0392b"><circle cx="118" cy="232" r="5"/><circle cx="160" cy="236" r="5"/><circle cx="190" cy="204" r="5"/><circle cx="122" cy="190" r="5"/><circle cx="158" cy="196" r="5"/></g>
SVG,
            'Sambal Botol' => <<<'SVG'
<rect x="132" y="48" width="36" height="34" rx="6" fill="#333"/><rect x="138" y="80" width="24" height="26" fill="#e8e8e8"/>
<rect x="98" y="104" width="104" height="164" rx="22" fill="#d62d20"/>
<rect x="112" y="150" width="76" height="76" rx="10" fill="#fff"/>
<path d="M130 205c10-34 36-36 46-26-6 18-20 32-46 26z" fill="#d62d20"/><path d="M164 176q8-12 16-10" stroke="#2e7d32" stroke-width="6" fill="none" stroke-linecap="round"/>
SVG,
            'Keripik Pisang' => <<<'SVG'
<g fill="#f7d44a" stroke="#e2b52b" stroke-width="5"><circle cx="105" cy="130" r="40"/><circle cx="190" cy="120" r="40"/><circle cx="150" cy="195" r="44"/><circle cx="85" cy="215" r="34"/><circle cx="215" cy="205" r="34"/></g>
<g fill="#f2a900" fill-opacity=".55"><circle cx="105" cy="130" r="11"/><circle cx="190" cy="120" r="11"/><circle cx="150" cy="195" r="12"/><circle cx="85" cy="215" r="9"/><circle cx="215" cy="205" r="9"/></g>
SVG,
            'Abon Sapi' => <<<'SVG'
<path d="M80 175q10-70 70-72t70 72z" fill="#a0522d"/>
<g stroke="#7b3f1d" stroke-width="5" stroke-linecap="round" fill="none"><path d="M105 165q10-30 30-40"/><path d="M135 165q14-36 38-44"/><path d="M165 168q18-26 36-26"/><path d="M120 150q4-12 14-20"/></g>
<path d="M55 175h190a95 80 0 0 1-190 0z" fill="#fff" stroke="#c8d6e5" stroke-width="6"/>
SVG,
            'Kopi Arabika 250g' => <<<'SVG'
<path d="M90 85h120l12 180H78z" fill="#5b3a29"/><rect x="88" y="72" width="124" height="26" rx="6" fill="#3d2517"/>
<rect x="104" y="140" width="92" height="92" rx="12" fill="#f3e5d0"/>
<ellipse cx="150" cy="186" rx="26" ry="36" fill="#5b3a29" transform="rotate(25 150 186)"/><path d="M137 160q22 22 0 52" stroke="#f3e5d0" stroke-width="6" fill="none" stroke-linecap="round"/>
SVG,
            'Teh Melati' => <<<'SVG'
<path d="M215 160h20a24 24 0 0 1 0 48h-26" fill="none" stroke="#e5e7eb" stroke-width="10"/>
<path d="M82 145h136v30a68 62 0 0 1-136 0z" fill="#fff" stroke="#e5e7eb" stroke-width="6"/><ellipse cx="150" cy="148" rx="68" ry="12" fill="#d9a441"/>
<ellipse cx="150" cy="248" rx="100" ry="14" fill="#e5e7eb"/>
<g fill="#fff" stroke="#e8e0c8" stroke-width="3"><circle cx="150" cy="90" r="16"/><circle cx="126" cy="106" r="16"/><circle cx="174" cy="106" r="16"/><circle cx="136" cy="128" r="16"/><circle cx="164" cy="128" r="16"/></g><circle cx="150" cy="108" r="8" fill="#f2c94c"/>
SVG,
            'Jahe Instan' => <<<'SVG'
<path d="M70 215q-14-40 28-52l18-34q16-14 30 6l32-8q26 6 18 34l24 24q8 36-32 40l-52 6q-50 6-66-16z" fill="#d9a066" stroke="#b9803f" stroke-width="5"/>
<g stroke="#b9803f" stroke-width="5" stroke-linecap="round" fill="none"><path d="M100 190q22 6 44 0"/><path d="M130 220q22 6 44 0"/><path d="M150 160q8 12 24 14"/></g>
<circle cx="206" cy="150" r="22" fill="#f8e7b8" stroke="#e0c070" stroke-width="4"/><circle cx="206" cy="150" r="9" fill="#f2c94c"/>
SVG,
            'Sirup Markisa' => <<<'SVG'
<rect x="132" y="48" width="36" height="30" rx="6" fill="#6b3fa0"/><rect x="138" y="76" width="24" height="30" fill="#f1e4c3"/>
<rect x="100" y="104" width="100" height="164" rx="24" fill="#f5a623"/>
<rect x="112" y="150" width="76" height="80" rx="10" fill="#fff"/>
<circle cx="150" cy="190" r="26" fill="#6b3fa0"/><circle cx="150" cy="190" r="15" fill="#f5a623"/><g fill="#6b3fa0"><circle cx="144" cy="186" r="3"/><circle cx="156" cy="184" r="3"/><circle cx="150" cy="196" r="3"/></g>
SVG,
            'Teh Hijau' => <<<'SVG'
<path d="M215 160h20a24 24 0 0 1 0 48h-26" fill="none" stroke="#e5e7eb" stroke-width="10"/>
<path d="M82 145h136v30a68 62 0 0 1-136 0z" fill="#fff" stroke="#e5e7eb" stroke-width="6"/><ellipse cx="150" cy="148" rx="68" ry="12" fill="#8fbf5a"/>
<ellipse cx="150" cy="248" rx="100" ry="14" fill="#e5e7eb"/>
<g fill="#3f9142"><ellipse cx="130" cy="100" rx="32" ry="14" transform="rotate(-35 130 100)"/><ellipse cx="172" cy="96" rx="32" ry="14" transform="rotate(35 172 96)"/></g><path d="M150 128v-30" stroke="#2e7032" stroke-width="5" stroke-linecap="round"/>
SVG,
            'Kaos Polos' => <<<'SVG'
<path d="M108 62l-72 42 26 44 32-16v126h112V132l32 16 26-44-72-42q-14 26-46 26t-46-26z" fill="@A"/>
<path d="M108 62q14 26 46 26t46-26" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="7"/>
<path d="M92 132v120" stroke="#fff" stroke-opacity=".18" stroke-width="10"/>
SVG,
            'Tote Bag Kanvas' => <<<'SVG'
<path d="M110 128v-34a40 40 0 0 1 80 0v34" fill="none" stroke="#b08f5b" stroke-width="12" stroke-linecap="round"/>
<rect x="72" y="124" width="156" height="144" rx="8" fill="#ead9b8"/>
<rect x="72" y="124" width="156" height="14" fill="#d9c398"/>
<circle cx="150" cy="198" r="34" fill="@A"/><path d="M135 200l11 11 20-24" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
SVG,
            'Topi Baseball' => <<<'SVG'
<path d="M62 186a88 88 0 0 1 176 0z" fill="@A"/>
<path d="M62 186q88-16 176 0l36 18q-80 26-216 6z" fill="@B"/>
<path d="M150 98v88" stroke="#fff" stroke-opacity=".5" stroke-width="5"/><path d="M104 120q-10 34-6 66M196 120q10 34 6 66" fill="none" stroke="#fff" stroke-opacity=".4" stroke-width="5"/>
<circle cx="150" cy="98" r="9" fill="@B"/>
SVG,
            'Kemeja Batik' => <<<'SVG'
<path d="M108 62l-72 42 26 44 32-16v126h112V132l32 16 26-44-72-42-28 24-20-14-20 14z" fill="#8b5a2b"/>
<path d="M130 62l20 36 20-36" fill="#f3d9a4"/>
<g fill="#f3d9a4" fill-opacity=".85"><path d="M110 150l12 14-12 14-12-14z"/><path d="M150 150l12 14-12 14-12-14z"/><path d="M190 150l12 14-12 14-12-14z"/><path d="M130 190l12 14-12 14-12-14z"/><path d="M170 190l12 14-12 14-12-14z"/><path d="M110 230l12 14-12 14-12-14z"/><path d="M150 230l12 14-12 14-12-14z"/><path d="M190 230l12 14-12 14-12-14z"/></g>
SVG,
            'Dompet Kulit' => <<<'SVG'
<rect x="52" y="104" width="196" height="140" rx="20" fill="#8b5a2b"/>
<path d="M52 140h196v-14a22 22 0 0 0-22-22H74a22 22 0 0 0-22 22z" fill="#a06a35"/>
<rect x="64" y="116" width="172" height="116" rx="12" fill="none" stroke="#d9b382" stroke-width="4" stroke-dasharray="9 7"/>
<rect x="192" y="156" width="64" height="52" rx="14" fill="#6f4520"/><circle cx="222" cy="182" r="9" fill="#e3c27a"/>
SVG,
            'Sabun Herbal' => <<<'SVG'
<rect x="62" y="132" width="176" height="96" rx="30" fill="#8fd18b" transform="rotate(-8 150 180)"/>
<rect x="76" y="142" width="148" height="30" rx="15" fill="#fff" fill-opacity=".3" transform="rotate(-8 150 180)"/>
<path d="M132 206q4-30 34-34q0 30-34 34z" fill="#fff"/><path d="M132 206l22-20" stroke="#8fd18b" stroke-width="4"/>
<g fill="none" stroke="@B" stroke-width="5"><circle cx="82" cy="96" r="22"/><circle cx="130" cy="74" r="14"/><circle cx="222" cy="104" r="18"/></g>
SVG,
            'Lulur Tradisional' => <<<'SVG'
<rect x="84" y="144" width="132" height="112" rx="18" fill="#f1d9b5"/>
<rect x="78" y="116" width="144" height="34" rx="12" fill="#8b5a2b"/>
<g fill="#d9b382"><circle cx="112" cy="190" r="5"/><circle cx="150" cy="182" r="5"/><circle cx="186" cy="196" r="5"/><circle cx="128" cy="220" r="5"/><circle cx="170" cy="226" r="5"/></g>
<path d="M232 70l-44 74" stroke="#a9743c" stroke-width="10" stroke-linecap="round"/><ellipse cx="180" cy="152" rx="22" ry="12" fill="#a9743c" transform="rotate(-60 180 152)"/>
SVG,
            'Minyak Kelapa' => <<<'SVG'
<circle cx="150" cy="160" r="84" fill="#7b4a2a"/><circle cx="150" cy="160" r="66" fill="#fff"/><circle cx="150" cy="160" r="34" fill="#f1f5f9" stroke="#e2e8f0" stroke-width="5"/>
<path d="M216 90q34-34 66-26-8 32-48 40z" fill="#3f9142"/><path d="M216 90q26-10 50-26" stroke="#2e7032" stroke-width="4" fill="none"/>
SVG,
            'Lip Balm Madu' => <<<'SVG'
<rect x="118" y="130" width="64" height="128" rx="10" fill="@B"/>
<rect x="124" y="92" width="52" height="46" rx="6" fill="#f5b942"/><path d="M124 92q26-30 52 0z" fill="#f5b942"/>
<rect x="118" y="168" width="64" height="30" fill="#fff" fill-opacity=".85"/>
<path d="M150 224c-18-18-10-30 0-22 10-8 18 4 0 22z" fill="@A"/>
SVG,
            'Masker Rempah' => <<<'SVG'
<path d="M60 160h180a90 80 0 0 1-180 0z" fill="#fff" stroke="#e5e7eb" stroke-width="6"/>
<ellipse cx="150" cy="160" rx="90" ry="20" fill="#e0a526"/><ellipse cx="150" cy="156" rx="64" ry="11" fill="#f2c94c"/>
<path d="M214 70l-34 80" stroke="#a9743c" stroke-width="10" stroke-linecap="round"/>
<g fill="#8b3a1a"><circle cx="86" cy="104" r="12"/><circle cx="64" cy="132" r="9"/></g><path d="M222 112l12 10 8-14" stroke="#3f9142" stroke-width="8" fill="none" stroke-linecap="round"/>
SVG,
            'Lilin Aromaterapi' => <<<'SVG'
<path d="M150 50q-18 22-4 38q4 6 8 0q12-18-4-38z" fill="#f5a623"/><path d="M150 66q-7 10-1 17q5 3 5-4z" fill="#fde68a"/>
<path d="M150 90v22" stroke="#333" stroke-width="5" stroke-linecap="round"/>
<rect x="88" y="112" width="124" height="148" rx="22" fill="#fbe9e7" stroke="#f3c9c2" stroke-width="5"/>
<rect x="96" y="124" width="108" height="34" rx="10" fill="#fff"/>
<path d="M150 214c-26-12-24-34 0-40 24 6 26 28 0 40z" fill="@B"/>
SVG,
            'Keranjang Anyaman' => <<<'SVG'
<path d="M84 130a66 80 0 0 1 132 0" fill="none" stroke="#a9743c" stroke-width="12"/>
<path d="M56 130h188l-20 130H76z" fill="#c89b5a"/>
<g stroke="#a9743c" stroke-width="6" fill="none"><path d="M62 160h176"/><path d="M68 192h164"/><path d="M72 224h156"/><path d="M104 130l-6 130"/><path d="M146 130v130"/><path d="M190 130l8 130"/></g>
SVG,
            'Gelas Kayu' => <<<'SVG'
<path d="M84 94h132l-20 166H104z" fill="#b9814a"/><ellipse cx="150" cy="94" rx="66" ry="14" fill="#8b5a2b"/><ellipse cx="150" cy="94" rx="54" ry="9" fill="#5c3a1c"/>
<g stroke="#8b5a2b" stroke-width="5" stroke-linecap="round" fill="none"><path d="M112 130q8 40 0 90"/><path d="M150 120v116"/><path d="M188 130q-8 40 0 90"/></g>
SVG,
            'Sapu Ijuk' => <<<'SVG'
<g transform="rotate(-28 150 150)"><rect x="146" y="22" width="9" height="150" rx="4" fill="#a9743c"/>
<path d="M112 172h78l24 100H88z" fill="#4a3b32"/><rect x="108" y="166" width="86" height="16" rx="4" fill="#c0392b"/>
<g stroke="#2f241e" stroke-width="4" stroke-linecap="round"><path d="M110 190l-8 80"/><path d="M130 190l-4 82"/><path d="M151 190v84"/><path d="M172 190l4 82"/><path d="M192 190l8 80"/></g></g>
SVG,
            'Taplak Meja' => <<<'SVG'
<defs><pattern id="cek" width="32" height="32" patternUnits="userSpaceOnUse"><rect width="32" height="32" fill="#fff"/><rect width="16" height="16" fill="@B"/><rect x="16" y="16" width="16" height="16" fill="@B"/></pattern></defs>
<rect x="132" y="150" width="36" height="104" fill="#a9743c"/><rect x="100" y="250" width="100" height="12" rx="6" fill="#8b5a2b"/>
<path d="M36 112h228l-10 28q-22 14-44 0q-22 14-44 0q-22 14-44 0q-22 14-44 0q-22 14-44 0z" fill="url(#cek)" stroke="@A" stroke-opacity=".45" stroke-width="4"/>
<ellipse cx="150" cy="112" rx="114" ry="20" fill="url(#cek)" stroke="@A" stroke-opacity=".45" stroke-width="4"/>
<path d="M120 100q6-30 30-32 24 2 30 32z" fill="#e5e7eb"/><rect x="118" y="96" width="64" height="10" rx="5" fill="#cbd5e1"/>
SVG,
        ];
    }
}
