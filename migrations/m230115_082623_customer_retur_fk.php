<?php

use yii\db\Migration;

/**
 * Class m230115_082623_customer_retur_fk
 */
class m230115_082623_customer_retur_fk extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'fk-customer_retur-faktur_penjualan_id',
            'customer_retur',
            'faktur_penjualan_id',
            'faktur_penjualan',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-customer_retur-contact_id',
            'customer_retur',
            'contact_id',
            'contact',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-customer_retur-jenis_pajak_id',
            'customer_retur',
            'jenis_pajak_id',
            'jenis_pajak',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur-created_by',
            'customer_retur',
            'created_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur-updated_by',
            'customer_retur',
            'updated_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->addColumn('customer_retur_item', 'customer_retur_id', $this->integer()->notNull());
        $this->addColumn('customer_retur', 'status', $this->integer()->notNull());

        $this->addForeignKey(
            'fk-customer_retur_item-customer_retur_id',
            'customer_retur_item',
            'customer_retur_id',
            'customer_retur',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-faktur_penjualan_item_id',
            'customer_retur_item',
            'faktur_penjualan_item_id',
            'faktur_penjualan_item',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-product_id',
            'customer_retur_item',
            'product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-ganti_product_id',
            'customer_retur_item',
            'ganti_product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-bagus_warehouse_transaction_id',
            'customer_retur_item',
            'bagus_warehouse_transaction_id',
            'warehouse_transaction',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-rusak_warehouse_transaction_id',
            'customer_retur_item',
            'rusak_warehouse_transaction_id',
            'warehouse_transaction',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-ganti_warehouse_transaction_id',
            'customer_retur_item',
            'ganti_warehouse_transaction_id',
            'warehouse_transaction',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-transaksi_kas_id',
            'customer_retur_item',
            'transaksi_kas_id',
            'transaksi_kas',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-created_by',
            'customer_retur_item',
            'created_by',
            'user',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-customer_retur_item-updated_by',
            'customer_retur_item',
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
        echo "m230115_082623_customer_retur_fk cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230115_082623_customer_retur_fk cannot be reverted.\n";

        return false;
    }
    */
}
