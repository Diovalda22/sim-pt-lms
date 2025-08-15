<?php

use yii\db\Migration;

/**
 * Class m220724_005755_rename_field_product_harga_grosir
 */
class m220724_005755_rename_field_product_harga_grosir extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->renameColumn('product_harga_grosir', 'max_quanitty', 'max_quantity');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220724_005755_rename_field_product_harga_grosir cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220724_005755_rename_field_product_harga_grosir cannot be reverted.\n";

        return false;
    }
    */
}
