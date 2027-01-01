<?php
const STATES = ['Verfügbar','Im Einsatz','In Reparatur','Ausgemustert'];

function queryDb(string $sql, array $args=[]): PDOStatement {
    global $db;
    $q=$db->prepare($sql);
    $q->execute($args);
    return $q;
}

function field(string $key, bool $required=false, int $max=100): string {
    $s=trim($_POST[$key] ?? '');
    if (($required && $s==='') || strlen($s)>$max || !preg_match('//u',$s)) {
        throw new DomainException("Eingabe prüfen ($key, maximal $max Byte).");
    }
    return $s;
}

function stock(): array {
    $state=field('status',true);
    if (!in_array($state,STATES,true)) throw new DomainException('Status prüfen.');
    return [field('serial'),field('location'),$state,field('notes',false,5000)];
}

function saveDevice(string $action, string $id): string {
    global $db;
    $db->beginTransaction();
    try {
        if ($action==='new') {
            $id=queryDb('SELECT UUID()')->fetchColumn();
            $parent=[];
            foreach (['makers'=>'maker','models'=>'model','revisions'=>'revision'] as $table=>$name) {
                $values=[...$parent,field($name,$name!=='revision')];
                $marks=$parent?'?,?':'?';
                queryDb("INSERT INTO $table VALUES(NULL,$marks) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)",$values);
                $parent=[$db->lastInsertId()];
            }
            queryDb('INSERT INTO devices VALUES(?,?,?,?,?,?,?)',[$id,...$parent,field('inventory',true),...stock()]);
        } else {
            if (!queryDb('SELECT id FROM devices WHERE id=? FOR UPDATE',[$id])->fetchColumn())
                throw new DomainException('Gerät fehlt.');
            if ($action==='edit') {
                queryDb('UPDATE devices SET serial=?,location=?,status=?,notes=? WHERE id=?',[...stock(),$id]);
            } elseif ($action==='install' && field('confirmed')==='yes') {
                $time=queryDb('SELECT UTC_TIMESTAMP(6)')->fetchColumn();
                queryDb('UPDATE configurations SET ended=? WHERE device=? AND ended IS NULL',[$time,$id]);
                queryDb('INSERT INTO configurations(device,started,firmware,plug,cps,cable,modes,instructions,result)
                         VALUES(?,?,?,?,?,?,?,?,?)',[$id,$time,field('firmware',true),field('plug'),field('cps'),
                         field('cable'),field('modes',false,255),field('instructions',false,5000),field('result',false,5000)]);
            } else throw new DomainException('Installation bitte bestätigen.');
        }
        $db->commit();
        return $id;
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
}
