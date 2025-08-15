<?php

use yii\db\Migration;

/**
 * Class m230115_080611_customer_retur
 */
class m230115_080611_customer_retur extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('customer_retur', [
            'id'=>$this->primaryKey(),
            'date'=>$this->date()->notNull(),
            'faktur_penjualan_id'=>$this->integer()->notNull(),
            'contact_id'=>$this->integer()->notNull(),
            'no'=>$this->char(50)->unique(),
            'retur_amount'=>$this->decimal(16,2),
            'ganti_amount_cash'=>$this->decimal(16,2),
            'ganti_amount_product'=>$this->decimal(16,2),
            'ganti_amount'=>$this->decimal(16,2),
            'jenis_pajak_id'=>$this->integer()->null(),
            'tax_percent'=>$this->decimal(16,2),
            'tax_total'=>$this->decimal(16,2),
            'amount'=>$this->decimal(16,2),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->createTable('customer_retur_item', [
            'id'=>$this->primaryKey(),
            'faktur_penjualan_item_id'=>$this->integer()->notNull(),
            'product_id'=>$this->integer()->notNull(),
            'qty_bagus'=>$this->decimal(16,2),
            'qty_rusak'=>$this->decimal(16,2),
            'catatan'=>$this->decimal(),
            'jenis_retur'=>$this->integer()->defaultValue(0), // 0 - ganti barang, 1 = ganti tunai
            'ganti_product_id'=>$this->integer()->null(),
            'ganti_qty'=>$this->decimal(16,2),
            'ganti_tunai'=>$this->decimal(16,2),
            'bagus_warehouse_transaction_id'=>$this->integer()->null(),
            'rusak_warehouse_transaction_id'=>$this->integer()->null(),
            'ganti_warehouse_transaction_id'=>$this->integer()->null(),
            'transaksi_kas_id'=>$this->integer()->null(),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230115_080611_customer_retur cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_080611_customer_retur cannot be reverted.\n";

        return false;
    }
    */
}
