<?php

use app\models\Batch;
use app\models\PenerimaanBarangProduct;
use yii\db\Migration;

/**
 * Class m240121_133108_batch_supplier
 */
class m240121_133108_batch_supplier extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('batch', 'supplier_id', $this->integer()->null());
        $this->addForeignKey(
            'fk_batch_supplier_id',
            'batch',
            'supplier_id',
            'contact',
            'id',
            'restrict',
            'cascade'
        );

        // get all batch with createCommand

        $batches = Yii::$app->db->createCommand('SELECT * FROM batch')->queryAll(PDO::FETCH_OBJ);
        foreach ($batches as $batch){
            // get supplier_id from penerimaan_barang_product table
            $penerimaan_barang_product = Yii::$app->db->createCommand('SELECT * FROM penerimaan_barang_product WHERE batch_id = '.$batch->id)
                ->queryOne(PDO::FETCH_OBJ);

            if($penerimaan_barang_product){
                // get penerimaan barang
                $penerimaan_barang = Yii::$app->db->createCommand('SELECT * FROM penerimaan_barang WHERE id = '.$penerimaan_barang_product->penerimaan_barang_id)
                    ->queryOne(PDO::FETCH_OBJ);
                // update batch.supplier_id with penerimaan_barang_product.supplier_id
                $this->update('batch', ['supplier_id' => $penerimaan_barang->contact_id], ['id' => $batch->id]);
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240121_133108_batch_supplier cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240121_133108_batch_supplier cannot be reverted.\n";

        return false;
    }
    */
}
