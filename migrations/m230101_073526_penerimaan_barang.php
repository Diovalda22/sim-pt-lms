<?php

use yii\db\Migration;

/**
 * Class m230101_073526_penerimaan_barang
 */
class m230101_073526_penerimaan_barang extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('penerimaan_barang', [
            'id'=>$this->primaryKey(),
            'no'=>$this->char(50)->unique(),
            'date'=>$this->date()->notNull(),
            'no_surat_jalan'=>$this->char(100)->notNull(),
            'contact_id'=>$this->integer()->notNull(),
            'purchase_order_id'=>$this->integer()->null(),
            'nama_pengirim'=>$this->char(100)->null(),
            'no_hp_pengirim'=>$this->char(100)->null(),
            'note'=>$this->text(),
            'file'=>$this->text(),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->addForeignKey(
            'fk-penerimaan_barang-contact_id',
            'penerimaan_barang',
            'contact_id',
            'contact',
            'id',
            'RESTRICT',
            'CASCADE',
        );

        $this->addForeignKey(
            'fk-penerimaan_barang-purchase_order_id',
            'penerimaan_barang',
            'purchase_order_id',
            'purchase_order',
            'id',
            'SET NULL',
            'CASCADE',
        );

        $this->createTable('penerimaan_barang_product', [
            'id'=>$this->primaryKey(),
            'penerimaan_barang_id'=>$this->integer()->notNull(),
            'product_id'=>$this->integer()->notNull(),
            'qty_purchase_order'=>$this->integer(),
            'qty_diterima'=>$this->integer(),
            'qty_sisa'=>$this->integer(),
            'note'=>$this->text(),
            'warehouse_transaction_id'=>$this->integer()->null(),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);
        $this->addForeignKey(
            'fk-penerimaan_barang_product-penerimaan_barang_id',
            'penerimaan_barang_product',
            'penerimaan_barang_id',
            'penerimaan_barang',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-penerimaan_barang_product-product_id',
            'penerimaan_barang_product',
            'product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-penerimaan_barang_product-warehouse_transaction_id',
            'penerimaan_barang_product',
            'warehouse_transaction_id',
            'warehouse_transaction',
            'id',
            'SET NULL',
            'CASCADE',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230101_073526_penerimaan_barang cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_073526_penerimaan_barang cannot be reverted.\n";

        return false;
    }
    */
}
