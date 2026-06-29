<?php

$domains = array_filter(array_map('trim', explode("\n", <<<'DOMAINS'
8seasstore.com
abdulazizkateb.com
aduaaintr.com
al-mukhtalif.com
alam-aldawaksa.com
alasas.sa
alemtinan.com
alhadafelamny.com
allivin.com
almorgan-sa.com
alorwan.com
alpha-sa.co
alqurashirec.com
alsaedihome.com
alsaeedpanel.com
alshnqitisa.com
alwatans.com
amorasholidayvillahail.com
amthl.net
aquan-sa.com
asasat.sa
azmalwatan.net
azmalwatansa.com
baikalsharq.com
bakeryblocksa.com
bareoonalarab.com
bavaya.net
bd-designer.net
blog.wheelsbikes.com
btweeq.com
buildingss.com
carwash.ocodaserver.com
clippers-sa.com
cme9446.com
daisam-re.com
diva-clinic.com
doniazad.net
dyari.com.sa
e-growth.sa
e-techlearn.com
eatryagamlfactory.com
eawans.com
elhoor.com.sa
enjaaz.com.sa
etisal.com.sa
fadenwood.com
gheamedical.com
golift-sa.com
graphicrgd.com
gulffaynaq.com
haifaqahtani.com
happiness-corner.com
homecleansa.com
hrasatamn.com
hrwinner.com
infathlawfirm.com
inspectionandquality.com
isaned.com
islam-econ.com
koronful.sa
kozma.com.sa
lance.sa
landing.marbstelsa.com
landing1.marbstelsa.com
landing2.marbstelsa.com
lastearthnews.com
masaratalmina.com
mca.sa.com
meemshe.com
mezanyati.net
misktissue.com
montykitchen.com
noovlsa.com
norahview.com
noralaw.net
notion.sa
ocoda.com
ocodaecommerce.com
ocodaserver.com
orjanzaabaya.com
orjanzaabaya.net
pauldevartens-sa.com
petrolizesa.com
postre.shop
radicalfood-sa.com
rawnaq-sa.com
riyad.energy
roadgulf.sa
roundsa.com
rowadalmas.com
saltandsugarsa.com
sanadplus.online
saramerdas.com
senora.app
shattb.store
slfsparepart.com
slivrhair.com
snlesecret.com
sobha-ksa.com
sotalkalma.com
storm-fun.com
sumw.shop
symbiosksa.com
thebird-sa.com
thedreamislands.net
thefedlegal.net
therwat.net
vastseven.com
wahajcontracting.com
wajahahpr.com
wathir.com
wbesafe.com
whitesnow-ksa.com
wssul.com.sa
yourmap.vip
DOMAINS)));

$root = dirname(__DIR__, 3);
$csvPath = $root.'/domain-check-batch3-results.csv';
$out = fopen($csvPath, 'w');
fputcsv($out, ['Domain', 'DNS', 'HTTPS', 'HTTP', 'Status', 'FinalUrl', 'Title', 'Error']);

function checkDomain(string $domain): array
{
    $dns = gethostbyname($domain);
    $dnsOk = $dns !== $domain;

    if (! $dnsOk) {
        return [
            'domain' => $domain,
            'dns' => 'NO',
            'https' => 'FAIL',
            'http' => 'FAIL',
            'status' => '',
            'finalUrl' => '',
            'title' => '',
            'error' => 'DNS fail',
        ];
    }

    foreach (['https', 'http'] as $scheme) {
        $url = $scheme.'://'.$domain.'/';
        $result = fetchUrl($url);

        if ($result['ok']) {
            return [
                'domain' => $domain,
                'dns' => 'YES',
                'https' => $scheme === 'https' ? 'OK' : ($result['httpsRedirect'] ? 'OK' : 'FAIL'),
                'http' => $scheme === 'http' ? 'OK' : 'FAIL',
                'status' => (string) $result['status'],
                'finalUrl' => $result['finalUrl'],
                'title' => $result['title'],
                'error' => $result['error'],
            ];
        }
    }

    return [
        'domain' => $domain,
        'dns' => 'YES',
        'https' => 'FAIL',
        'http' => 'FAIL',
        'status' => '',
        'finalUrl' => '',
        'title' => '',
        'error' => 'Connection failed',
    ];
}

function fetchUrl(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 8,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; PortfolioDomainChecker/1.0)',
        CURLOPT_HEADER => false,
        CURLOPT_NOBODY => false,
    ]);

    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) ?: $url;
    $error = curl_error($ch);
    curl_close($ch);

    $ok = $body !== false && $status >= 200 && $status < 400;
    $title = '';

    if ($ok && is_string($body) && preg_match('/<title[^>]*>(.*?)<\/title>/is', $body, $matches)) {
        $title = html_entity_decode(trim(strip_tags($matches[1])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    return [
        'ok' => $ok,
        'status' => $status ?: 0,
        'finalUrl' => $finalUrl,
        'title' => $title,
        'error' => $error,
        'httpsRedirect' => str_starts_with(strtolower($finalUrl), 'https://'),
    ];
}

$working = 0;
$partial = 0;
$down = 0;

foreach ($domains as $i => $domain) {
    $row = checkDomain($domain);
    fputcsv($out, [
        $row['domain'],
        $row['dns'],
        $row['https'],
        $row['http'],
        $row['status'],
        $row['finalUrl'],
        $row['title'],
        $row['error'],
    ]);

    if ($row['https'] === 'OK') {
        $working++;
    } elseif ($row['dns'] === 'YES' && $row['status'] !== '') {
        $partial++;
    } else {
        $down++;
    }

    echo sprintf("[%d/%d] %s => %s %s\n", $i + 1, count($domains), $domain, $row['https'], $row['status'] ?: 'DOWN');
}

fclose($out);

echo "\nSummary:\n";
echo "Working (HTTPS OK): {$working}\n";
echo "Partial/other: {$partial}\n";
echo "Down: {$down}\n";
echo "CSV: {$csvPath}\n";
