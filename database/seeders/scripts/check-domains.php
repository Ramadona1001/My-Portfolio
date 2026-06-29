<?php

$domains = array_filter(array_map('trim', explode("\n", <<<'DOMAINS'
abaya-sa.online
aishsamach.com
al-tasheel.com
alaziziah4x4.com
ald7man2030-sa.com
alghadyan.com
aljazeeragoat.com
aljazeeragoat.sa
almatariconsult.com
alsoqoorinvestment.info
alsubul.com
alweda.sa
alzaid.sa
anc-log.sa
andbrandstores.com
arqline-sa.com
asaslc.com
asfarrahal.com
aymataam.com
babatinawadi.com
bareoonalarab.com
bd-designer.com
belllaa.co
binsultanawards.com
blog.bevatel.com
blog.hojuzat.com
blueimpact-fm.com
bontique.co
bowlingwood.co
careelitestore.com
cervosfeet.com
clinicsapp-sa.com
cloud9fitness.sa
clsassicgoldendreams.com
dallaa.com
danaj.com.sa
data-panal.com
dentalproshine.com
donatello.sa.com
doucepatisseriestore.com
driveasy.app
eluxesa.com
epiceds.com
fastwash-sa.com
flexispace.me
foundation-arts.com
genofits.com
goothomes.sa
halimfurniture.shop
handasksa.com
hassana.sa
heal-z.com
heavyclouds-sa.com
hojuzat.com.sa
holidayvillaksa.net
hyatt-sa.com
iconltd.sa
int-expertsinstitute.com
intermedksa.com
kady-company.com
kadyks.com
khulasah.sa
layalialshrq.com
lifeboxksa.com
lilyandsill.com
lubnabeautycenter.com
lubyksa.com
lunx-sa.com
masark-sa.com
mawaqialimar.com
medicalrfq.com
mka-sa.com
mohammedhamad.me
moneyloop.sa
mwassem.com
new-ocodaprojects.com
ocodastore.com
omalya.com
qardab.com
rajwa-sa.com
reehalsebaa.com
rekazalomran.sa
resource0.com
richrain-sa.com
saatenaya.com
sahm-aljanub.com
sameroud.com
sawanehadvertising.com
shawosh.com
skylinehotelsgroup.com
smartreksa.com
souadlaw.com
sp-saudi.com
supertecharabia.com
tahcom.com
thefedlegal.com
thefirstarts.com
thehandshakebarter.com
thrwatm.com.sa
turkilawoffice.com
uaeglobale.com
uhbsol.com
victoria-chocolate.com
web.alwedad.sa
wslna.sa
DOMAINS)));

$root = dirname(__DIR__, 3);
$csvPath = $root.'/domain-check-batch2-results.csv';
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

$working = [];
$partial = [];
$down = [];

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

    if ($row['https'] === 'OK' && in_array($row['status'], ['200', '301', '302', '303', '307', '308'], true)) {
        $working[] = $row;
    } elseif ($row['dns'] === 'YES' && $row['status'] !== '') {
        $partial[] = $row;
    } else {
        $down[] = $row;
    }

    echo sprintf("[%d/%d] %s => %s %s\n", $i + 1, count($domains), $domain, $row['https'], $row['status'] ?: 'DOWN');
}

fclose($out);

echo "\nSummary:\n";
echo 'Working (HTTPS OK): '.count($working)."\n";
echo 'Partial/other: '.count($partial)."\n";
echo 'Down: '.count($down)."\n";
echo "CSV: {$csvPath}\n";
