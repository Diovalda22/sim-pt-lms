<?php

use yii\db\Migration;

/**
 * Class m230107_144615_stock_opname
 */
class m230107_144615_stock_opname extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('stock_opname', [
            'id'=>$this->primaryKey(),
            'no'=>$this->char(50)->unique()->notNull(),
            'gudang_id'=>$this->integer()->notNull(),
            'date'=>$this->date()->notNull(),
            'status'=>$this->integer()->defaultValue(0),
            'penanggung_jawab_nama'=>$this->char(200),
            'penanggung_jawab_no_hp'=>$this->char(20),
            'note'=>$this->text(),
        ]);

        $this->addForeignKey(
            'fk-stock_opname-gudang_id',
            'stock_opname',
            'gudang_id',
            'gudang',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->createTable('stock_opname_product', [
            'id'=>$this->primaryKey(),
            'product_id'=>$this->integer()->notNull(),
            'batch_id'=>$this->integer()->notNull(),
            'system_stock'=>$this->decimal(16,2),
            'actual_stock'=>$this->decimal(16,2),
            'diff'=>$this->decimal(16,2),
            'adjust_stock'=>$this->decimal(16,2),
        ]);


        $this->addForeignKey(
            'fk-stock_opname_product-product_id',
            'stock_opname_product',
            'product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-stock_opname_product-batch_id',
            'stock_opname_product',
            'batch_id',
            'batch',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->createTable('stock_opname_wh_transaction', [
            'id'=>$this->primaryKey(),
            'stock_opname_id'=>$this->integer()->notNull(),
            'stock_opname_product_id'=>$this->integer()->notNull(),
            'warehouse_transaction_id'=>$this->integer()->notNull(),
            'is_lost'=>$this->integer()->defaultValue(0),
            'is_damaged'=>$this->integer()->defaultValue(0)
        ]);

        $this->addForeignKey(
            'fk-stock_opname_wh_transaction-stock_opname_id',
            'stock_opname_wh_transaction',
            'stock_opname_id',
            'stock_opname',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-stock_opname_wh_transaction-stock_opname_product_id',
            'stock_opname_wh_transaction',
            'stock_opname_product_id',
            'stock_opname_product',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-stock_opname_wh_transaction-warehouse_transaction_id',
            'stock_opname_wh_transaction',
            'warehouse_transaction_id',
            'warehouse_transaction',
            'id',
            'CASCADE',
            'CASCADE'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230107_144615_stock_opname cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230107_144615_stock_opname cannot be reverted.\n";

        return false;
    }
    */
}
