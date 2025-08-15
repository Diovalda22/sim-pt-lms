<?php

use yii\db\Migration;

/**
 * Class m220807_032832_product_category_sku_prefix
 */
class m220807_032832_product_category_sku_prefix extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product_category','sku_prefix', $this->char(20));
        $this->addColumn('product_category','product_name', $this->char(200));
        $this->addColumn('product_category','description', $this->char(200));
        $this->addColumn('product_category','lokasi_id', $this->integer()->null());
        $this->addColumn('product_category','unit_id', $this->integer()->null());
        $this->addColumn('product_category','type', $this->integer()->null());

        $this->addForeignKey(
            'fk-prod-cat-lokasi_id',
            'product_category',
            'lokasi_id',
            'lokasi',
            'id',
            'SET NULL',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-prod-cat-unit_id',
            'product_category',
            'unit_id',
            'unit',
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
        echo "m220807_032832_product_category_sku_prefix cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220807_032832_product_category_sku_prefix cannot be reverted.\n";

        return false;
    }
    */
}
