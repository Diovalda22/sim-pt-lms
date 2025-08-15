<?php

use yii\db\Migration;

/**
 * Class m230117_055801_supplier_retur
 */
class m230117_055801_supplier_retur extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('supplier_retur', [
            'id'=>$this->primaryKey(),
            'contact_id'=>$this->integer()->notNull(),
            'no'=>$this->char(50)->unique(),
            'date'=>$this->date()->notNull(),
            'note'=>$this->text(),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->addForeignKey(
            'fk-supplier_retur-contact_id',
            'supplier_retur',
            'contact_id',
            'contact',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-supplier_retur-updated_by',
            'supplier_retur',
            'updated_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-supplier_retur-created_by',
            'supplier_retur',
            'created_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );


        $this->createTable('supplier_retur_item', [
            'id'=>$this->primaryKey(),
            'supplier_retur_id'=>$this->integer()->notNull(),
            'product_id'=>$this->integer()->notNull(),
            'qty_bagus'=>$this->decimal(16,2),
            'qty_rusak'=>$this->decimal(16,2),
            'catatan'=>$this->text(),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);


        $this->addForeignKey(
            'fk-supplier_retur_item-supplier_retur_id',
            'supplier_retur_item',
            'supplier_retur_id',
            'supplier_retur',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-supplier_retur_item-product_id',
            'supplier_retur_item',
            'product_id',
            'product',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-supplier_retur_item-updated_by',
            'supplier_retur_item',
            'updated_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-supplier_retur_item-created_by',
            'supplier_retur_item',
            'created_by',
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
        echo "m230117_055801_supplier_retur cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230117_055801_supplier_retur cannot be reverted.\n";

        return false;
    }
    */
}
