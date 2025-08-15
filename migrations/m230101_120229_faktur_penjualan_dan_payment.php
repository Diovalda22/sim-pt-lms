<?php

use yii\db\Migration;

/**
 * Class m230101_120229_faktur_penjualan_dan_payment
 */
class m230101_120229_faktur_penjualan_dan_payment extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->createTable('faktur_penjualan', [
            'id'=>$this->primaryKey(),
            'contact_id'=>$this->integer()->null(),
            'no'=>$this->char(100),
            'date'=>$this->date(),
            'due_date'=>$this->date(),
            'note'=>$this->text(),
            'sub_amount'=>$this->decimal(16,2),
            'tax_percent'=>$this->decimal(16,2),
            'tax_total'=>$this->decimal(16,2),
            'discount'=>$this->decimal(16,2),
            'amount'=>$this->decimal(16,2),
            'amount_paid'=>$this->decimal(16,2),
            'status_payment'=>$this->integer(),
            'ref'=>$this->text(),
            'file'=>$this->text(),
            'created_at'=>$this->dateTime(),
            'updated_at'=>$this->dateTime(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->addForeignKey(
            'fk-faktur_penjualan-contact_id',
            'faktur_penjualan',
            'contact_id',
            'contact',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->createTable('faktur_penjualan_item', [
            'id'=>$this->primaryKey(),
            'faktur_penjualan_id'=>$this->integer()->notNull(),
            'product_id'=>$this->integer()->null(),
            'gudang_id'=>$this->integer()->null(),
            'batch_id'=>$this->integer()->null(),
            'qty'=>$this->integer(),
            'price'=>$this->decimal(16,2),
            'amount'=>$this->decimal(16,2),
            'created_at'=>$this->dateTime(),
            'updated_at'=>$this->dateTime(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);
        $this->addForeignKey(
            'fk-faktur_penjualan_item-faktur_penjualan_id',
            'faktur_penjualan_item',
            'faktur_penjualan_id',
            'faktur_penjualan',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-faktur_penjualan_item-product_id',
            'faktur_penjualan_item',
            'product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-faktur_penjualan_item-gudang_id',
            'faktur_penjualan_item',
            'gudang_id',
            'gudang',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-faktur_penjualan_item-batch_id',
            'faktur_penjualan_item',
            'batch_id',
            'batch',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->createTable('faktur_penjualan_payment', [
            'id'=>$this->primaryKey(),
            'no'=>$this->char(30)->unique(),
            'faktur_penjualan_id'=>$this->integer()->notNull(),
            'contact_id'=>$this->integer()->notNull(),
            'date'=>$this->date(),
            'note'=>$this->text(),
            'method'=>$this->integer(),
            'amount'=>$this->decimal(16,2),
            'file'=>$this->text(),
            'created_at'=>$this->dateTime(),
            'updated_at'=>$this->dateTime(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->addForeignKey(
            'fk-faktur_penjualan_payment-faktur_penjualan_id',
            'faktur_penjualan_payment',
            'faktur_penjualan_id',
            'faktur_penjualan',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-faktur_penjualan_payment-contact_id',
            'faktur_penjualan_payment',
            'contact_id',
            'contact',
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
        echo "m230101_120229_faktur_penjualan_dan_payment cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_120229_faktur_penjualan_dan_payment cannot be reverted.\n";

        return false;
    }
    */
}
