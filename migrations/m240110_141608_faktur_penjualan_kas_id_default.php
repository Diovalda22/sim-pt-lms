<?php

use app\models\TransaksiKas;
use yii\db\Migration;

/**
 * Class m240110_141608_faktur_penjualan_kas_id_default
 */
class m240110_141608_faktur_penjualan_kas_id_default extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        foreach(Yii::$app->db->createCommand('SELECT * FROM faktur_penjualan_payment WHERE kas_id is null')->queryAll() as $fp){
            $trans = Yii::$app->db->createCommand('SELECT * FROM transaksi_kas WHERE id=:id', [':id'=>$fp['transaksi_kas_id']])->queryOne();
            if($trans){
                Yii::$app->db->createCommand('UPDATE faktur_penjualan_payment SET kas_id=:kid WHERE id=:id', [
                    ':kid'=>$trans['kas_id'],
                    ':id'=>$fp['id']
                ])->execute();
            }
        }

        foreach(Yii::$app->db->createCommand('SELECT * FROM faktur_pembelian_payment WHERE kas_id is null')->queryAll() as $fp){
            $trans = Yii::$app->db->createCommand('SELECT * FROM transaksi_kas WHERE id=:id', [':id'=>$fp['transaksi_kas_id']])->queryOne();
            if($trans){
                Yii::$app->db->createCommand('UPDATE faktur_pembelian_payment SET kas_id=:kid WHERE id=:id', [
                    ':kid'=>$trans['kas_id'],
                    ':id'=>$fp['id']
                ])->execute();
            }
        }

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240110_141608_faktur_penjualan_kas_id_default cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240110_141608_faktur_penjualan_kas_id_default cannot be reverted.\n";

        return false;
    }
    */
}
