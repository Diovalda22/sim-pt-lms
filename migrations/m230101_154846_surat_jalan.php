<?php

use yii\db\Migration;

/**
 * Class m230101_154846_surat_jalan
 */
class m230101_154846_surat_jalan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('surat_jalan', [
            'id'=>$this->primaryKey(),
            'no'=>$this->char(50)->unique(),
            'date'=>$this->date()->notNull(),
            'contact_id'=>$this->integer()->notNull(),
            'faktur_penjualan_id'=>$this->integer()->notNull(),
            'nama_pengirim'=>$this->char(100)->null(),
            'no_hp_pengirim'=>$this->char(100)->null(),
            'nama_penerima'=>$this->char(100)->null(),
            'no_hp_penerima'=>$this->char(100)->null(),
            'note'=>$this->text(),
            'status'=>$this->integer()->defaultValue(0),
            'created_at'=>$this->dateTime()->null(),
            'updated_at'=>$this->dateTime()->null(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);


        $this->addForeignKey(
            'fk-surat_jalan-contact_id',
            'surat_jalan',
            'contact_id',
            'contact',
            'id',
            'RESTRICT',
            'CASCADE',
        );

        $this->addForeignKey(
            'fk-surat_jalan-faktur_penjualan_id',
            'surat_jalan',
            'faktur_penjualan_id',
            'faktur_penjualan',
            'id',
            'RESTRICT',
            'CASCADE',
        );

        $this->createTable('surat_jalan_product', [
            'id'=>$this->primaryKey(),
            'surat_jalan_id'=>$this->integer()->notNull(),
            'product_id'=>$this->integer()->notNull(),
            'qty_faktur_penjualan'=>$this->integer(),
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
            'fk-surat_jalan_product-surat_jalan_id',
            'surat_jalan_product',
            'surat_jalan_id',
            'surat_jalan',
            'id',
            'CASCADE',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-surat_jalan_product-product_id',
            'surat_jalan_product',
            'product_id',
            'product',
            'id',
            'RESTRICT',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk-surat_jalan_product-warehouse_transaction_id',
            'surat_jalan_product',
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
        echo "m230101_154846_surat_jalan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230101_154846_surat_jalan cannot be reverted.\n";

        return false;
    }
    */
}
