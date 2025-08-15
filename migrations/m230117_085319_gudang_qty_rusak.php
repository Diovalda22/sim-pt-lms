<?php

use yii\db\Migration;

/**
 * Class m230117_085319_gudang_qty_rusak
 */
class m230117_085319_gudang_qty_rusak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('gudang','qty_rusak', $this->decimal(16,2)->defaultValue(0));

        $this->createTable('warehouse_transaction_rusak', [
            'id'=>$this->bigPrimaryKey(),
            'gudang_id'=>$this->integer()->notNull(),
            'product_id'=>$this->integer()->notNull(),
            'no'=>$this->char(50)->unique(),
            'date'=>$this->date()->notNull(),
            'type'=>$this->integer()->defaultValue(0),// 0 debit, 1 credit
            'qty'=>$this->decimal(16,2),
            'note'=>$this->text(),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->addForeignKey(
            'fk-warehouse_transaction_rusak-gudang_id',
            'warehouse_transaction_rusak',
            'gudang_id',
            'gudang',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-warehouse_transaction_rusak-product_id',
            'warehouse_transaction_rusak',
            'product_id',
            'product',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-warehouse_transaction_rusak-created_by',
            'warehouse_transaction_rusak',
            'created_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-warehouse_transaction_rusak-updated_by',
            'warehouse_transaction_rusak',
            'updated_by',
            'user',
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
        echo "m230117_085319_gudang_qty_rusak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_085319_gudang_qty_rusak cannot be reverted.\n";

        return false;
    }
    */
}
