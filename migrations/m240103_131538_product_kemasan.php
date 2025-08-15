<?php

use yii\db\Migration;

/**
 * Class m240103_131538_product_kemasan
 */
class m240103_131538_product_kemasan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('product', 'kemasan', $this->string(100)->null());
        $this->addColumn('product', 'isi_kemasan', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240103_131538_product_kemasan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240103_131538_product_kemasan cannot be reverted.\n";

        return false;
    }
    */
}
