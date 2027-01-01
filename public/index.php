<?php
ini_set('display_errors','0');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
header('Cache-Control: no-store');
session_name('ham_inventory');
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Strict','cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','use_strict_mode'=>true]);
$token=$_SESSION['token']??=bin2hex(random_bytes(24));
require dirname(__DIR__).'/inventory.php';
function h($v) { return htmlspecialchars($v??'',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function formStart($action) {
    global $token;
    echo '<form method="post"><input type="hidden" name="token" value="'.$token.'"><input type="hidden" name="action" value="'.$action.'">';
}
function inputs($fields,$row=[]) {
    foreach ($fields as $key=>$label) {
        $required=str_ends_with($label,'*')?' required':'';
        $value=h($row[$key]??'');
        echo '<label>'.$label;
        if (in_array($key,['notes','instructions','result'])) echo "<textarea name='$key'>$value</textarea>";
        else echo "<input name='$key' value='$value' $required>";
        echo '</label>';
    }
}
function statuses($selected,$all=false) {
    echo '<label>Status<select name="status">';
    if ($all) echo '<option value="">Alle</option>';
    foreach (STATES as $s) echo '<option '.($selected===$s?'selected':'').'>'.$s.'</option>';
    echo '</select></label>';
}
function redirectTo($id='') {
    header('Location: ./'.($id?'?id='.rawurlencode($id):''),true,303);
    exit;
}
$root=dirname(__DIR__);
$error='';
$id=(string)($_GET['id']??'');
$ready=$logged=false;
try {
    if (PHP_VERSION_ID<80100 || !extension_loaded('pdo_mysql')) throw new DomainException('PHP ab 8.1 und PDO MySQL aktivieren.');
    if (!is_file("$root/config.php")) throw new DomainException('Bitte config.php gemäß INSTALL.md anlegen.');
    $config=require "$root/config.php";
    $db=new PDO($config['dsn'],$config['user'],$config['password'],[PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $db->exec("SET SESSION sql_mode='STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
    $hash=queryDb("SHOW TABLES LIKE 'account'")->fetchColumn()?queryDb('SELECT secret FROM account WHERE id=1')->fetchColumn():false;
    $ready=true;
    $logged=$hash && hash_equals(hash('sha256',$hash),$_SESSION['auth']??'');
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        if (!hash_equals($token,$_POST['token']??'')) throw new DomainException('Seite bitte neu laden.');
        $action=field('action');
        $password=$_POST['password']??'';
        if (!$hash && $action==='setup') {
            if (strlen($config['setup'])<24 || !hash_equals($config['setup'],$_POST['setup']??'')) throw new DomainException('Einrichtungsschlüssel prüfen.');
            if (strlen($password)<12 || strlen($password)>72) throw new DomainException('Passwort mit 12 bis 72 Byte wählen.');
            $db->exec(file_get_contents("$root/migrations/001.sql"));
            queryDb('INSERT INTO account VALUES (1,?)',[password_hash($password,PASSWORD_DEFAULT)]);
            redirectTo();
        }
        if ($action==='logout') {
            session_destroy();
            redirectTo();
        }
        if ($action==='login' && $hash && password_verify($password,$hash)) {
            session_regenerate_id(true);
            $_SESSION=['auth'=>hash('sha256',$hash)];
            redirectTo($id);
        }
        if (!$logged) throw new DomainException('Anmeldung fehlgeschlagen.');
        redirectTo(saveDevice($action,$id));
    }
} catch (DomainException $e) {
    $error=$e->getMessage();
} catch (Throwable $e) {
    $error=$e->getCode()==='23000'?'Inventarnummer bereits vergeben.':'Datenbank, Zugriffsrechte und Eingaben prüfen.';
}
?>
<!doctype html><html lang="de"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ham Inventory</title><link rel="stylesheet" href="style.css">
<header><a href="./">▥ &nbsp; Ham Inventory</a><small>0.1.0-dev</small>
<?php if ($logged) {formStart('logout'); echo '<button>Abmelden</button></form>';} ?></header>
<main>
<?php if ($error) echo '<p role="alert">'.h($error).'</p>';
if (!$ready) exit;
if (!$logged): ?>
<section class="login"><h1><?= $hash?'Anmelden':'Einrichtung' ?></h1>
<?php formStart($hash?'login':'setup'); if (!$hash): ?>
<label>Einrichtungsschlüssel<input type="password" name="setup" required></label>
<?php endif ?>
<label><?= $hash?'Passwort':'Neues Passwort (12–72 Byte)' ?><input type="password" name="password" required></label>
<button><?= $hash?'Anmelden':'Datenbank einrichten' ?></button></form></section>
<?php else:
$sql='SELECT d.*,r.revision,m.model,b.maker,c.firmware,c.plug,c.modes FROM devices d
 JOIN revisions r ON r.id=d.revision_id JOIN models m ON m.id=r.model_id
 JOIN makers b ON b.id=m.maker_id LEFT JOIN configurations c ON c.device=d.id AND c.ended IS NULL';
$stock=['serial'=>'Seriennummer','location'=>'Ort','notes'=>'Notizen'];
if (!$id):
$q=trim($_GET['q']??'');
$status=$_GET['status']??'';
$rows=queryDb($sql." WHERE LOCATE(?,CONCAT_WS(' ',maker,model,revision,inventory,serial,location,firmware,plug,modes))>0 AND (?='' OR status=?) ORDER BY maker,model,inventory",[$q,$status,$status])->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Gerätebestand <small><?= count($rows) ?></small></h1>
<details <?= $error?'open':'' ?>><summary>＋ Gerät anlegen</summary>
<?php formStart('new'); inputs(['inventory'=>'Inventarnummer *','maker'=>'Hersteller *','model'=>'Modell *','revision'=>'Hardware-Revision']+$stock); statuses('Verfügbar'); ?>
<button>Gerät speichern</button></form></details>
<form class="search"><label>Suche<input name="q" placeholder="Modell, Ort, Betriebsart …" value="<?= h($q) ?>"></label>
<?php statuses($status,true) ?><button>Filtern</button><a href="./">Zurücksetzen</a></form>
<div class="cards">
<?php foreach ($rows as $d): ?>
<a class="card" href="?id=<?= h($d['id']) ?>"><small><?= h($d['inventory'].' · '.$d['status']) ?></small>
<h2><?= h($d['maker'].' '.$d['model']) ?></h2><?= h($d['location']?:'Ort offen') ?><hr>
<?= h($d['firmware']??'Keine Installation bestätigt') ?><br><?= h($d['modes']) ?></a>
<?php endforeach; if (!$rows) echo '<p>Keine Geräte in dieser Ansicht.</p>'; ?>
</div>
<?php else:
$d=queryDb($sql.' WHERE d.id=?',[$id])->fetch();
if (!$d) exit('Gerät nicht gefunden.');
?>
<a href="./">← Bestand</a>
<h1><?= h($d['maker'].' '.$d['model']) ?></h1>
<p><?= h($d['inventory'].' · '.$d['status'].' · '.($d['location']?:'Ort offen')) ?></p>
<p>Revision <?= h($d['revision']?:'–') ?> · S/N <?= h($d['serial']?:'–') ?></p>
<p><?= nl2br(h($d['notes'])) ?></p>
<details><summary>Bestandsdaten bearbeiten</summary>
<?php formStart('edit'); inputs($stock,$d); statuses($d['status']); ?>
<button>Speichern</button></form></details>
<details><summary>＋ Installation dokumentieren</summary>
<p>Alle Angaben gelten für den neuen Stand. Ein leeres Codeplug-Feld bedeutet „unbekannt“.</p>
<?php formStart('install'); inputs(['firmware'=>'Firmware *','plug'=>'Codeplug','cps'=>'CPS','cable'=>'Kabel','modes'=>'Aktive Funktionen und Modi','instructions'=>'Bedienung und Tasten','result'=>'Test und Anmerkungen']); ?>
<label><input type="checkbox" name="confirmed" value="yes" required> Erfolgreich installiert</label>
<button>Stand übernehmen</button></form></details>
<h2>Konfigurationsverlauf</h2>
<?php if (!$d['firmware']) echo '<p>Noch kein Stand dokumentiert.</p>';
foreach (queryDb('SELECT * FROM configurations WHERE device=? ORDER BY id DESC',[$id]) as $c): ?>
<section><small><?= h(substr($c['started'],0,19).' → '.($c['ended']?substr($c['ended'],0,19):'Aktuell')) ?> UTC</small>
<h2><?= h($c['firmware']) ?></h2>
<?php foreach (['plug'=>'Codeplug','modes'=>'Funktionen','cps'=>'CPS','cable'=>'Kabel','instructions'=>'Bedienung','result'=>'Test'] as $k=>$label)
 echo '<p><b>'.$label.'</b> · '.nl2br(h($c[$k]!==''?$c[$k]:'unbekannt')).'</p>'; ?>
</section>
<?php endforeach; endif; endif ?>
</main></html>
