<?php

namespace app\commands;

use Yii;
use yii\console\Controller;

class BackupController extends Controller
{

    public function actionIndex(){
        $date = date('Y-m-d');
        $path = Yii::getAlias("@app/backup/".$date);
        $file = $path."/backup-".$date.".sql";
        if(!file_exists($path) && !is_dir($path)){
            @mkdir($path);
        }
        // backup db
        $dbName = $this->getDsnAttribute('dbname', Yii::$app->db->dsn);

        @unlink($file);

        exec("mysqldump -u ".Yii::$app->db->username." ".$dbName." > ".$file);
    }

    private function getDsnAttribute($name, $dsn)
    {
        if (preg_match('/' . $name . '=([^;]*)/', $dsn, $match)) {
            return $match[1];
        } else {
            return null;
        }
    }

}