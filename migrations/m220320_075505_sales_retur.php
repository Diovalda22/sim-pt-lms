<?php

use yii\db\Migration;

/**
 * Class m220320_075505_sales_retur
 */
class m220320_075505_sales_retur extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('sales_retur', [
            'id'=>$this->primaryKey(),
            'sales_id'=>$this->integer(),
            'date'=>$this->date(),
            'note'=>$this->text(),
            'created_at'=>$this->dateTime(),
            'updated_at'=>$this->dateTime(),
            'created_by'=>$this->integer()->null(),
            'updated_by'=>$this->integer()->null(),
        ]);

        $this->addForeignKey('fk-sales_retur-sales_id', 'sales_retur', 'sales_id', 'sales', 'id', "CASCADE", 'CASCADE');

        $this->createTable('sales_retur_product', [
            'id'=>$this->primaryKey(),
            'sales_retur_id'=>$this->integer(),
            'product_id'=>$this->integer(),
            'qty'=>$this->decimal(16,2),
            'type_retur'=>$this->integer(),
            'note'=>$this->text(),
        ]);

        $this->addForeignKey('fk-sales_retur_product-sales_retur_id', 'sales_retur_product', 'sales_retur_id', 'sales_retur', 'id', "CASCADE", 'CASCADE');
        $this->addForeignKey('fk-sales_retur_product-product_id', 'sales_retur_product', 'product_id', 'product', 'id', "CASCADE", 'CASCADE');

        $this->createTable('sales_retur_product_out', [
            'id'=>$this->primaryKey(),
            'sales_retur_product_id'=>$this->integer(),
            'product_id'=>$this->integer(),
            'qty'=>$this->decimal(16,2),
            'cash'=>$this->decimal(16,2),
            'note'=>$this->text(),
        ]);

        $this->addForeignKey('fk-sales_retur_product_out-sales_retur_product_id', 'sales_retur_product_out', 'sales_retur_product_id', 'sales_retur_product', 'id', "CASCADE", 'CASCADE');
        $this->addForeignKey('fk-sales_retur_product_out-product_id', 'sales_retur_product_out', 'product_id', 'product', 'id', "CASCADE", 'CASCADE');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220320_075505_sales_retur cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220320_075505_sales_retur cannot be reverted.\n";

        return false;
    }
    */
}
