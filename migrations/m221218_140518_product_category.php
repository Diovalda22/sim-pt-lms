<?php

use yii\db\Migration;

/**
 * Class m221218_140518_product_category
 */
class m221218_140518_product_category extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

        $this->dropForeignKey('fk-prod-cat-lokasi_id', 'product_category');
        $this->dropForeignKey('fk-prod-cat-unit_id', 'product_category');

        $this->dropColumn('product_category', 'product_name');
        $this->dropColumn('product_category', 'lokasi_id');
        $this->dropColumn('product_category', 'sku_prefix');
        $this->dropColumn('product_category', 'unit_id');
        $this->dropColumn('product_category', 'type');
        $this->addColumn('product_category', 'code', $this->char(200)->unique());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221218_140518_product_category cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221218_140518_product_category cannot be reverted.\n";

        return false;
    }
    */
}
