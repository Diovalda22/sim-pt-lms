<?php

use yii\db\Migration;

/**
 * Class m221229_143028_faktur_pembelian
 */
class m221229_143028_faktur_pembelian extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('faktur_pembelian', [
            'id'=>$this->primaryKey(),
            'contact_id'=>$this->integer()->notNull(),
            'purchase_order_id'=>$this->integer()->null(),
            'no'=>$this->char(100),
            'date'=>$this->date(),
            'due_date'=>$this->date(),
            'note'=>$this->text(),
            'sub_amount'=>$this->decimal(16,2),
            'tax_percent'=>$this->decimal(16,2),
            'tax_total'=>$this->decimal(16,2),
            'discount'=>$this->decimal(16,2),
            'amount'=>$this->decimal(16,2),
            'ref'=>$this->text(),
            'file'=>$this->text(),
            'created_at'=>$this->dateTime(),
            'updated_at'=>$this->dateTime(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->addForeignKey(
            'fk-faktur_pembelian-contact_id',
            'faktur_pembelian',
            'contact_id',
            'contact',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-faktur_pembelian-purchase_order_id',
            'faktur_pembelian',
            'purchase_order_id',
            'purchase_order',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createTable('faktur_pembelian_payment', [
            'id'=>$this->primaryKey(),
            'no'=>$this->char(30)->unique(),
            'faktur_pembelian_id'=>$this->integer()->notNull(),
            'date'=>$this->date(),
            'note'=>$this->text(),
            'method'=>$this->integer(),
            'file'=>$this->text()
        ]);

        $this->addForeignKey(
            'fk-faktur_pembelian_payment-faktur_pembelian_id',
            'faktur_pembelian_payment',
            'faktur_pembelian_id',
            'faktur_pembelian',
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
        echo "m221229_143028_faktur_pembelian cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221229_143028_faktur_pembelian cannot be reverted.\n";

        return false;
    }
    */
}
