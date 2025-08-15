<?php

use yii\db\Migration;

/**
 * Class m220312_061209_init_table
 */
class m220312_061209_init_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->createTable('user', [
            'id'            => $this->primaryKey(),
            'username'      => $this->char(200)->unique(),
            'password_hash' => $this->text(),
            'auth_key'      => $this->text(),
            'access_token'  => $this->text(),
            'role'          => $this->integer(),
        ]);

        $this->createTable('lokasi', [
            'id'   => $this->primaryKey(),
            'name' => $this->char(200),
        ]);
        $this->createTable('product_category', [
            'id'   => $this->primaryKey(),
            'name' => $this->char(200),
        ]);

        $this->createTable('product', [
            'id'                  => $this->primaryKey(),
            'sku'                 => $this->char(250),
            'name'                => $this->char(250),
            'description'         => $this->text(),
            'sale_price'          => $this->decimal(16, 2),
            'buy_price'           => $this->decimal(16, 2),
            'lokasi_id'           => $this->integer()->null(),
            'product_category_id' => $this->integer()->null(),
            'created_at'          => $this->dateTime(),
            'updated_at'          => $this->dateTime()
        ]);
        $this->addForeignKey(
            'fk-product-lokasi_id',
            'product',
            'lokasi_id',
            'lokasi',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-product-product_category_id',
            'product',
            'product_category_id',
            'product_category',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createTable('warehouse_transaction', [
            'id'         => $this->primaryKey(),
            'date_time'  => $this->dateTime(),
            'type'       => $this->integer(), // Debit / Credit
            'product_id' => $this->integer()->notNull(),
            'qty'        => $this->decimal(16, 2),
            'created_at' => $this->dateTime(),
            'updated_at' => $this->dateTime()
        ]);
        $this->addForeignKey(
            'fk-warehouse_transaction-product_id',
            'warehouse_transaction',
            'product_id',
            'product',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createTable('contact', [
            'id'          => $this->primaryKey(),
            'type'        => $this->integer(),
            'name'        => $this->char(200),
            'company'     => $this->char(200),
            'address'     => $this->text(),
            'city'        => $this->char(200),
            'province'    => $this->char(200),
            'postal_code' => $this->char(10),
            'phone'       => $this->char(20),
            'telp'        => $this->char(20),
            'whatsapp'    => $this->char(20),
            'email'       => $this->char(200),
            'created_at'  => $this->dateTime(),
            'updated_at'  => $this->dateTime()
        ]);

        $this->createTable('sales', [
            'id'             => $this->primaryKey(),
            'date'           => $this->date(),
            'contact_id'     => $this->integer()->null(),
            'total'          => $this->decimal(16, 2),
            'status'         => $this->integer(),
            'payment_status' => $this->integer(),
            'created_at'     => $this->dateTime(),
            'updated_at'     => $this->dateTime(),
            'created_by'     => $this->integer()->null(),
            'updated_by'     => $this->integer()->null()
        ]);
        $this->addForeignKey(
            'fk-sales-contact_id',
            'sales',
            'contact_id',
            'contact',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createTable('sales_items', [
            'id'=>$this->primaryKey(),
            'sales_id'=>$this->integer()->notNull(),
            'type'=>$this->integer()->null(), // Product atau Jasa
            'product_id'=>$this->integer()->null(),
            'text'=>$this->text(),
            'qty'=>$this->decimal(16,2),
            'buy_price'=>$this->decimal(16,2),
            'sales_price'=>$this->decimal(16,2),
            'total'=>$this->decimal(16,2)
        ]);
        $this->addForeignKey(
            'fk-sales_items-sales_id',
            'sales_items',
            'sales_id',
            'sales',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-sales_items-product_id',
            'sales_items',
            'product_id',
            'product',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createTable('sales_payment', [
            'id'=>$this->primaryKey(),
            'sales_id'=>$this->integer()->notNull(),
            'date_time'=>$this->dateTime(),
            'method'=>$this->integer(),
            'total'=>$this->decimal(16,2),
            'notes'=>$this->text(),
            'created_at'     => $this->dateTime(),
            'updated_at'     => $this->dateTime(),
            'created_by'     => $this->integer()->null(),
            'updated_by'     => $this->integer()->null()
        ]);
        $this->addForeignKey(
            'fk-sales_payment-sales_id',
            'sales_payment',
            'sales_id',
            'sales',
            'id',
            'CASCADE',
            'CASCADE'
        );




        $this->createTable('purchase_order', [
            'id'             => $this->primaryKey(),
            'date'           => $this->date(),
            'contact_id'     => $this->integer()->null(),
            'total'          => $this->decimal(16, 2),
            'status'         => $this->integer(),
            'payment_status' => $this->integer(),
            'created_at'     => $this->dateTime(),
            'updated_at'     => $this->dateTime(),
            'created_by'     => $this->integer()->null(),
            'updated_by'     => $this->integer()->null()
        ]);
        $this->addForeignKey(
            'fk-purchase_order-contact_id',
            'purchase_order',
            'contact_id',
            'contact',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->createTable('purchases_items', [
            'id'=>$this->primaryKey(),
            'purchases_id'=>$this->integer()->notNull(),
            'type'=>$this->integer()->null(), // Product atau Jasa
            'product_id'=>$this->integer()->null(),
            'text'=>$this->text(),
            'qty'=>$this->decimal(16,2),
            'buy_price'=>$this->decimal(16,2),
            'total'=>$this->decimal(16,2)
        ]);
        $this->addForeignKey(
            'fk-purchases_items-purchases_id',
            'purchases_items',
            'purchases_id',
            'purchase_order',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-purchases_items-product_id',
            'purchases_items',
            'product_id',
            'product',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createTable('purchases_payment', [
            'id'=>$this->primaryKey(),
            'purchases_id'=>$this->integer()->notNull(),
            'date_time'=>$this->dateTime(),
            'method'=>$this->integer(),
            'total'=>$this->decimal(16,2),
            'notes'=>$this->text(),
            'created_at'     => $this->dateTime(),
            'updated_at'     => $this->dateTime(),
            'created_by'     => $this->integer()->null(),
            'updated_by'     => $this->integer()->null()
        ]);
        $this->addForeignKey(
            'fk-purchases_payment-sales_id',
            'purchases_payment',
            'purchases_id',
            'purchase_order',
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
        echo "m220312_061209_init_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220312_061209_init_table cannot be reverted.\n";

        return false;
    }
    */
}
