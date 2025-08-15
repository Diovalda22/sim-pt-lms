<?php

use yii\db\Migration;

/**
 * Class m221225_071302_batch
 */
class m221225_071302_batch extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fk-product-gudang_id', 'product');
        $this->dropForeignKey('fk-product-lokasi_id', 'product');
        $this->dropColumn('product','gudang_id');
        $this->dropColumn('product','lokasi_id');

        $this->createTable('batch',[
            'id'=>$this->primaryKey(),
            'product_id'=>$this->integer()->notNull(),
            'gudang_id'=>$this->integer()->notNull(),
            'lokasi_id'=>$this->integer()->null(),
            'date'=>$this->date()->notNull(),
            'no'=>$this->char(100)->unique(),
            'expired_date'=>$this->date()->null(),
            'qty'=>$this->decimal(16,2),
        ]);

        $this->addForeignKey(
            'fk-batch-product_id',
            'batch',
            'product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-batch-gudang_id',
            'batch',
            'gudang_id',
            'gudang',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-batch-lokasi_id',
            'batch',
            'lokasi_id',
            'lokasi',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_071302_batch cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_071302_batch cannot be reverted.\n";

        return false;
    }
    */
}
