<?php
/** config/optionen.json: Katalog gültig, Standardwerte = Plugin-Standard, Export/Import-Rundreise, kein Geheimnis in der Datei. */
define('ABSPATH', __DIR__);
function sanitize_key($k) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $k)); }
function sanitize_text_field($t) { return trim(strip_tags((string) $t)); }
function sanitize_hex_color($c) { return preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) $c) ? $c : null; }
$root = dirname(__DIR__) . '/mgd-share-wordpress/';
require $root . 'includes/class-mgd-share-options.php';
final class MGD_Share_Plugin { public const NETWORKS = array('copy', 'native', 'email', 'whatsapp', 'linkedin', 'facebook', 'telegram', 'pinterest', 'reddit', 'xing', 'bluesky', 'threads', 'print'); }
spl_autoload_register(static function (string $c) use ($root): void {
    $p = 'Mgd\\Share\\Kit\\';
    if (str_starts_with($c, $p)) { $f = $root . 'includes/Kit/' . str_replace('\\', '/', substr($c, strlen($p))) . '.php'; if (is_file($f)) { require $f; } }
});
function check(bool $ok, string $name): void { if (!$ok) { fwrite(STDERR, 'FAIL ' . $name . "\n"); exit(1); } }

use Mgd\Share\Kit\Config\{OptionCatalog, ConfigService, ConfigStore, ConfigFile};

$cat = OptionCatalog::fromJson((string) file_get_contents($root . 'config/optionen.json'));
check($cat !== null, 'Katalog gültig');
// Standardwerte im Katalog = Standardwerte vom Plugin (eine Wahrheit)
$d = MGD_Share_Options::defaults();
foreach ($cat->exportable() as $id) {
    $o = $cat->option($id);
    check(array_key_exists($id, $d), 'Option bekannt: ' . $id);
    check($d[$id] === $o['default'], 'Standard gleich: ' . $id);
}
// jede Auswahl im Plugin ist im Katalog
foreach (MGD_Share_Options::CHOICES as $k => $v) { $o = $cat->option($k); check($o !== null && $o['enum'] === $v, 'Auswahl gleich: ' . $k); }

final class Mem implements ConfigStore {
    public array $v = []; public array $s = [];
    public function values(): array { return $this->v; }
    public function save(array $values): bool { $this->v = $values; return true; }
    public function snapshots(): array { return $this->s; }
    public function saveSnapshots(array $snapshots): bool { $this->s = $snapshots; return true; }
}
$st = new Mem(); $st->v = array_merge($d, array('label' => 'Los', 'networks' => array('email', 'copy'), 'post_types' => array('post', 'product')));
$svc = new ConfigService($cat, $st, null, static fn(array $w): ?array => MGD_Share_Options::sanitize($w));
$r = $svc->export('wordpress', '2.5.6');
$json = ConfigFile::toJson($r['file']);
check(!str_contains($json, 'post_types'), 'post_types nicht im Export');
check(str_contains($json, '"Los"'), 'Label im Export');
// anderes System: Import prüft + übernimmt
$st2 = new Mem(); $st2->v = $d;
$svc2 = new ConfigService($cat, $st2, null, static fn(array $w): ?array => MGD_Share_Options::sanitize($w));
$p = $svc2->previewFile($json, 'wordpress');
check($p['ok'], 'Datei-Vorschau ok');
$f = ConfigFile::parse($json)['file'];
$a = $svc2->apply($f['options'], $p['revision'], array_column($p['changes'], 'id'));
check($a['ok'], 'Import ok');
check($st2->v['label'] === 'Los' && $st2->v['networks'] === array('email', 'copy'), 'Werte übernommen, Reihenfolge bleibt');
check($st2->v['post_types'] === $d['post_types'], 'fremde Option unangetastet');
// kaputte Datei
$bad = str_replace('"Los"', '"x"', $json);
check(!$svc2->previewFile($bad, 'wordpress')['ok'], 'veränderte Datei abgelehnt');
// Rollback
check($svc2->rollback($a['snapshot'])['ok'] && $st2->v['label'] === $d['label'], 'Rollback');
echo "ok\n";
